<?php

namespace Tests\Feature;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_core_archive_tables_exist(): void
    {
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('categories'));
        $this->assertTrue(Schema::hasTable('classifications'));
        $this->assertTrue(Schema::hasTable('documents'));
        $this->assertTrue(Schema::hasTable('archive_histories'));
    }

    public function test_eloquent_relationships_work_properly(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $document = Document::factory()->create([
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $user->id,
            'updated_by' => $admin->id,
        ]);

        $history = ArchiveHistory::create([
            'document_id' => $document->id,
            'user_id' => $admin->id,
            'archive_number' => $document->archive_number,
            'document_title' => $document->title,
            'action' => ArchiveHistory::ACTION_CREATED,
            'description' => 'Dokumen berhasil dibuat untuk uji relasi.',
        ]);

        $this->assertTrue($document->category->is($category));
        $this->assertTrue($document->classification->is($classification));
        $this->assertTrue($document->uploader->is($user));
        $this->assertTrue($document->updater->is($admin));
        $this->assertTrue($category->documents->contains($document));
        $this->assertTrue($classification->documents->contains($document));
        $this->assertTrue($user->uploadedDocuments->contains($document));
        $this->assertTrue($admin->updatedDocuments->contains($document));
        $this->assertTrue($document->histories->contains($history));
        $this->assertTrue($history->document->is($document));
        $this->assertTrue($history->user->is($admin));
        $this->assertTrue($admin->archiveHistories->contains($history));
    }

    public function test_database_seeder_creates_demo_accounts_with_hashed_passwords(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@arsipdigital.test')->first();
        $user = User::where('email', 'user@arsipdigital.test')->first();

        $this->assertNotNull($admin);
        $this->assertNotNull($user);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue($user->isUser());
        $this->assertNotSame('password', $admin->password);
        $this->assertTrue(Hash::check('password', $admin->password));
        $this->assertTrue(Hash::check('password', $user->password));
        $this->assertGreaterThanOrEqual(5, Category::count());
        $this->assertGreaterThanOrEqual(5, Classification::count());
        $this->assertGreaterThanOrEqual(8, Document::count());
        $this->assertGreaterThanOrEqual(8, ArchiveHistory::count());
    }
}
