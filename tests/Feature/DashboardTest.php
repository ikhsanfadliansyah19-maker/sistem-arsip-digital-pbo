<?php

namespace Tests\Feature;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_sees_database_statistics_and_all_recent_documents(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $category = Category::factory()->create(['name' => 'Keputusan']);
        $classification = Classification::factory()->create();

        $publicDoc = Document::factory()->create([
            'title' => 'Dokumen Publik Uji',
            'archive_type' => Document::TYPE_PUBLIC,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $user->id,
        ]);

        $secretDoc = Document::factory()->create([
            'title' => 'Dokumen Rahasia Pimpinan',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $admin->id,
        ]);

        ArchiveHistory::create([
            'document_id' => $secretDoc->id,
            'user_id' => $admin->id,
            'archive_number' => $secretDoc->archive_number,
            'document_title' => $secretDoc->title,
            'action' => ArchiveHistory::ACTION_CREATED,
            'description' => 'Unggah dokumen rahasia.',
        ]);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($publicDoc->title)
            ->assertSee($secretDoc->title)
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total_documents'] === 2
                    && $stats['public_documents'] === 1
                    && $stats['confidential_documents'] === 1
                    && $stats['total_categories'] === 1
                    && $stats['total_classifications'] === 1
                    && $stats['total_users'] === 2;
            });
    }

    public function test_regular_user_does_not_see_other_users_confidential_documents_on_dashboard(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $publicDoc = Document::factory()->create([
            'title' => 'Arsip Publik Terbuka',
            'archive_type' => Document::TYPE_PUBLIC,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $otherSecret = Document::factory()->create([
            'title' => 'Rahasia Milik Orang Lain',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        ArchiveHistory::create([
            'document_id' => $otherSecret->id,
            'user_id' => $owner->id,
            'archive_number' => $otherSecret->archive_number,
            'document_title' => $otherSecret->title,
            'action' => ArchiveHistory::ACTION_CREATED,
            'description' => 'Aktivitas rahasia milik owner.',
        ]);

        $this->actingAs($otherUser)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($publicDoc->title)
            ->assertDontSee($otherSecret->title);
    }
}
