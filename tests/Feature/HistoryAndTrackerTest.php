<?php

namespace Tests\Feature;

use App\Models\ArchiveHistory;
use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoryAndTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_histories_page_isolates_other_users_confidential_logs(): void
    {
        $owner = User::factory()->create();
        $viewer = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create();

        $publicDoc = Document::factory()->create([
            'title' => 'Dokumen Publik Audit',
            'archive_type' => Document::TYPE_PUBLIC,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $secretDoc = Document::factory()->create([
            'title' => 'Dokumen Rahasia Direksi',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        ArchiveHistory::create([
            'document_id' => $publicDoc->id,
            'user_id' => $owner->id,
            'archive_number' => $publicDoc->archive_number,
            'document_title' => $publicDoc->title,
            'action' => ArchiveHistory::ACTION_CREATED,
            'description' => 'Unggah publik.',
        ]);

        ArchiveHistory::create([
            'document_id' => $secretDoc->id,
            'user_id' => $owner->id,
            'archive_number' => $secretDoc->archive_number,
            'document_title' => $secretDoc->title,
            'action' => ArchiveHistory::ACTION_CREATED,
            'description' => 'Unggah rahasia.',
        ]);

        $this->actingAs($viewer)
            ->get(route('histories.index'))
            ->assertOk()
            ->assertSee($publicDoc->title)
            ->assertDontSee($secretDoc->title);

        $this->actingAs($admin)
            ->get(route('histories.index'))
            ->assertOk()
            ->assertSee($publicDoc->title)
            ->assertSee($secretDoc->title);
    }

    public function test_smart_archive_tracker_can_mark_document_as_reviewed(): void
    {
        $owner = User::factory()->create();
        $stranger = User::factory()->create();
        $category = Category::factory()->create();
        $classification = Classification::factory()->create(['retention_years' => 5]);

        $doc = Document::factory()->create([
            'title' => 'Laporan Retensi Hampir Habis',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'status' => Document::STATUS_REVIEW_NEEDED,
            'review_due_at' => now()->addDays(5)->toDateString(),
            'expires_at' => now()->addYears(2)->toDateString(),
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $owner->id,
        ]);

        $this->actingAs($stranger)
            ->post(route('tracker.review', $doc->id))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('tracker.index'))
            ->assertOk()
            ->assertSee($doc->title);

        $this->actingAs($owner)
            ->post(route('tracker.review', $doc->id))
            ->assertRedirect(route('tracker.index', ['document_id' => $doc->id]));

        $doc->refresh();
        $this->assertSame(Document::STATUS_ACTIVE, $doc->status);
        $this->assertSame($owner->id, $doc->updated_by);
        $this->assertDatabaseHas('archive_histories', [
            'document_id' => $doc->id,
            'action' => ArchiveHistory::ACTION_UPDATED,
        ]);
    }
}
