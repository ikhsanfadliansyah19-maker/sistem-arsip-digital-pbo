<?php

namespace Tests\Feature;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAndConfidentialArchiveTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_archive_lists_only_public_documents_for_any_user(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $publicDoc = Document::factory()->create([
            'title' => 'SOP Publik Perusahaan',
            'archive_type' => Document::TYPE_PUBLIC,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $secretDoc = Document::factory()->create([
            'title' => 'Dokumen Rahasia Gaji',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $this->actingAs($viewer)
            ->get(route('archives.public'))
            ->assertOk()
            ->assertSee($publicDoc->title)
            ->assertDontSee($secretDoc->title);
    }

    public function test_confidential_archive_restricts_visibility_to_owner_and_admin(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $ownerSecret = Document::factory()->create([
            'title' => 'Kontrak Rahasia Owner',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $otherSecret = Document::factory()->create([
            'title' => 'Kontrak Rahasia Pihak Lain',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $otherUser->id,
        ]);

        $this->actingAs($owner)
            ->get(route('archives.confidential'))
            ->assertOk()
            ->assertSee($ownerSecret->title)
            ->assertDontSee($otherSecret->title);

        $this->actingAs($admin)
            ->get(route('archives.confidential'))
            ->assertOk()
            ->assertSee($ownerSecret->title)
            ->assertSee($otherSecret->title);
    }

    public function test_archive_and_restore_actions_use_archivable_interface_and_enforce_permissions(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $doc = Document::factory()->create([
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'status' => Document::STATUS_ACTIVE,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $this->actingAs($stranger)
            ->post(route('documents.archive', $doc->id))
            ->assertForbidden();

        $this->actingAs($owner)
            ->post(route('documents.archive', $doc->id))
            ->assertRedirect();

        $this->assertDatabaseHas('documents', [
            'id' => $doc->id,
            'status' => Document::STATUS_ARCHIVED,
        ]);
        $this->assertDatabaseHas('archive_histories', [
            'document_id' => $doc->id,
            'action' => ArchiveHistory::ACTION_ARCHIVED,
        ]);

        $this->actingAs($owner)
            ->post(route('documents.restore', $doc->id))
            ->assertRedirect();

        $this->assertDatabaseHas('documents', [
            'id' => $doc->id,
            'status' => Document::STATUS_ACTIVE,
        ]);
        $this->assertDatabaseHas('archive_histories', [
            'document_id' => $doc->id,
            'action' => ArchiveHistory::ACTION_RESTORED,
        ]);
    }
}
