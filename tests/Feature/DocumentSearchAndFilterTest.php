<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentSearchAndFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_documents_index_supports_search_filters_and_pagination(): void
    {
        $admin = User::factory()->admin()->create();
        $catSk = Category::factory()->create(['name' => 'Surat Keputusan', 'code' => 'SK']);
        $catKeu = Category::factory()->create(['name' => 'Keuangan', 'code' => 'KEU']);
        $clsA = Classification::factory()->create(['code' => 'KLS-101']);
        $clsB = Classification::factory()->create(['code' => 'KLS-102']);

        $target = Document::factory()->create([
            'archive_number' => 'ARS-PUB-SK-2026-7777',
            'title' => 'Keputusan Direktur Utama 2026',
            'archive_type' => Document::TYPE_PUBLIC,
            'document_date' => '2026-05-10',
            'category_id' => $catSk->id,
            'classification_id' => $clsA->id,
            'uploaded_by' => $admin->id,
        ]);

        $other = Document::factory()->create([
            'archive_number' => 'ARS-RHS-KEU-2026-8888',
            'title' => 'Anggaran Rahasia 2025',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'document_date' => '2025-01-15',
            'category_id' => $catKeu->id,
            'classification_id' => $clsB->id,
            'uploaded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('documents.index', ['search' => '7777']))
            ->assertOk()
            ->assertSee($target->title)
            ->assertDontSee($other->title);

        $this->actingAs($admin)
            ->get(route('documents.index', [
                'category_id' => $catKeu->id,
                'classification_id' => $clsB->id,
                'archive_type' => Document::TYPE_CONFIDENTIAL,
                'date_from' => '2025-01-01',
                'date_to' => '2025-12-31',
            ]))
            ->assertOk()
            ->assertSee($other->title)
            ->assertDontSee($target->title);

        Document::factory()->count(12)->create([
            'category_id' => $catSk->id,
            'classification_id' => $clsA->id,
            'uploaded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('documents.index', ['page' => 2]))
            ->assertOk();
    }
}
