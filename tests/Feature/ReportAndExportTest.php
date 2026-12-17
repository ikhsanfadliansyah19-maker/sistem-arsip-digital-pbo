<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_admin_reports(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($user)->get(route('reports.print'))->assertForbidden();
        $this->actingAs($user)->get(route('reports.pdf'))->assertForbidden();
        $this->actingAs($user)->get(route('reports.csv'))->assertForbidden();
    }

    public function test_admin_can_filter_print_and_export_pdf_and_csv_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Keuangan']);
        $classification = Classification::factory()->create(['code' => 'KLS-010', 'name' => 'Audit']);

        $publicDoc = Document::factory()->create([
            'title' => 'Laporan Publik 2026',
            'archive_type' => Document::TYPE_PUBLIC,
            'document_date' => '2026-06-15',
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $admin->id,
        ]);

        $secretDoc = Document::factory()->create([
            'title' => 'Laporan Rahasia 2026',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'document_date' => '2026-07-20',
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->get(route('reports.index', ['archive_type' => 'confidential']))
            ->assertOk()
            ->assertSee($secretDoc->title)
            ->assertDontSee($publicDoc->title);

        $this->actingAs($admin)
            ->get(route('reports.print', ['date_from' => '2026-07-01', 'date_to' => '2026-07-31']))
            ->assertOk()
            ->assertSee($secretDoc->title)
            ->assertDontSee($publicDoc->title);

        $pdfResponse = $this->actingAs($admin)->get(route('reports.pdf'));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $csvResponse = $this->actingAs($admin)->get(route('reports.csv'));
        $csvResponse->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvResponse->headers->get('content-type'));
    }
}
