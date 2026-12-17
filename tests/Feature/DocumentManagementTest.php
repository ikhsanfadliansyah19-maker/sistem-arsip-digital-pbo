<?php

namespace Tests\Feature;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_update_download_and_delete_own_document(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $category = Category::factory()->create(['code' => 'SK']);
        $classificationA = Classification::factory()->create(['name' => 'Umum', 'retention_years' => 3]);
        $classificationB = Classification::factory()->create(['name' => 'Terbatas', 'retention_years' => 7]);

        $file = UploadedFile::fake()->create('sk-pengangkatan.pdf', 120, 'application/pdf');

        $response = $this->actingAs($user)->post('/documents', [
            'title' => 'SK Tim Arsip Digital',
            'description' => 'Surat keputusan pembentukan tim.',
            'document_date' => now()->toDateString(),
            'category_id' => $category->id,
            'classification_id' => $classificationA->id,
            'archive_type' => Document::TYPE_PUBLIC,
            'file' => $file,
        ]);

        $document = Document::first();
        $this->assertNotNull($document);
        $this->assertStringStartsWith('ARS-PUB-SK-', $document->archive_number);
        Storage::disk('local')->assertExists($document->file_path);

        $response->assertRedirect(route('documents.show', $document->id));

        $this->actingAs($user)
            ->get(route('documents.download', $document->id))
            ->assertOk();

        $this->assertDatabaseHas('archive_histories', [
            'document_id' => $document->id,
            'action' => ArchiveHistory::ACTION_DOWNLOADED,
        ]);

        $this->actingAs($user)->put(route('documents.update', $document->id), [
            'title' => 'SK Tim Arsip Digital Revisi',
            'description' => 'Revisi final',
            'document_date' => now()->toDateString(),
            'category_id' => $category->id,
            'classification_id' => $classificationB->id,
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'status' => Document::STATUS_ACTIVE,
        ])->assertRedirect(route('documents.show', $document->id));

        $document->refresh();
        $this->assertSame('SK Tim Arsip Digital Revisi', $document->title);
        $this->assertSame(Document::TYPE_CONFIDENTIAL, $document->archive_type);
        $this->assertStringStartsWith('archives/confidential/', $document->file_path);
        Storage::disk('local')->assertExists($document->file_path);

        $this->actingAs($user)
            ->delete(route('documents.destroy', $document->id))
            ->assertRedirect(route('documents.index'));

        $this->assertSoftDeleted('documents', ['id' => $document->id]);
    }

    public function test_invalid_file_extension_triggers_custom_exception_error(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $badFile = UploadedFile::fake()->create('malware.exe', 50);

        $this->actingAs($user)
            ->post('/documents', [
                'title' => 'File Berbahaya',
                'document_date' => now()->toDateString(),
                'category_id' => $category->id,
                'classification_id' => $classification->id,
                'archive_type' => Document::TYPE_PUBLIC,
                'file' => $badFile,
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('documents', 0);
    }

    public function test_unauthorized_user_cannot_access_or_download_other_users_confidential_document(): void
    {
        Storage::fake('local');

        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        Storage::disk('local')->put('archives/confidential/rahasia.pdf', '%PDF-1.4 sample');

        $secret = Document::factory()->create([
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'file_path' => 'archives/confidential/rahasia.pdf',
            'original_filename' => 'rahasia.pdf',
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $this->actingAs($intruder)->get(route('documents.show', $secret->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('documents.download', $secret->id))->assertForbidden();
        $this->actingAs($intruder)->get(route('documents.edit', $secret->id))->assertForbidden();
        $this->actingAs($intruder)->delete(route('documents.destroy', $secret->id))->assertForbidden();

        $this->actingAs($admin)->get(route('documents.show', $secret->id))->assertOk();
        $this->actingAs($admin)->get(route('documents.download', $secret->id))->assertOk();

        $this->actingAs($admin)->get(route('documents.show', 99999))->assertNotFound();
    }
}
