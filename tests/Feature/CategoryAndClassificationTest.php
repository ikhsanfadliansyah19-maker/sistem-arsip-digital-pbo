<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAndClassificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_categories_and_regular_user_is_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get('/categories')->assertForbidden();

        $this->actingAs($admin)
            ->post('/categories', [
                'name' => 'Peraturan Direksi',
                'code' => 'PD',
                'description' => 'Peraturan resmi direksi',
                'color' => '#1e3a8a',
            ])
            ->assertRedirect('/categories');

        $category = Category::where('code', 'PD')->first();
        $this->assertNotNull($category);

        $this->actingAs($admin)
            ->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('Peraturan Direksi');

        $this->actingAs($admin)
            ->put(route('categories.update', $category), [
                'name' => 'Peraturan Direksi Baru',
                'code' => 'PDB',
                'description' => 'Diperbarui',
                'color' => '#0284c7',
            ])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'code' => 'PDB']);

        $this->actingAs($admin)
            ->delete(route('categories.destroy', $category))
            ->assertRedirect('/categories');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_create_classification_with_auto_code_and_cannot_delete_if_used(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->post('/classifications', [
                'code' => '',
                'name' => 'Dokumen Rahasia Proyek',
                'description' => 'Klasifikasi otomatis',
                'retention_years' => 8,
                'default_access' => 'confidential',
            ])
            ->assertRedirect('/classifications');

        $classification = Classification::where('name', 'Dokumen Rahasia Proyek')->first();
        $this->assertNotNull($classification);
        $this->assertStringStartsWith('KLS-', $classification->code);

        Document::factory()->create([
            'category_id' => $category->id,
            'classification_id' => $classification->id,
            'uploaded_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('classifications.destroy', $classification))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('classifications', ['id' => $classification->id]);
    }
}
