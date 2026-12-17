<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Classification;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement([Document::TYPE_PUBLIC, Document::TYPE_CONFIDENTIAL]);
        $prefix = $type === Document::TYPE_PUBLIC ? 'PUB' : 'RHS';

        return [
            'archive_number' => 'ARS-'.$prefix.'-'.now()->format('Y').'-'.fake()->unique()->numerify('####'),
            'title' => ucfirst(fake()->sentence(4)),
            'description' => fake()->paragraph(),
            'document_date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'archive_type' => $type,
            'status' => Document::STATUS_ACTIVE,
            'review_due_at' => now()->addMonths(6)->format('Y-m-d'),
            'expires_at' => now()->addYears(5)->format('Y-m-d'),
            'file_path' => 'archives/'.$type.'/sample-'.fake()->uuid().'.pdf',
            'original_filename' => 'dokumen-arsip.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(20480, 512000),
            'category_id' => Category::factory(),
            'classification_id' => Classification::factory(),
            'uploaded_by' => User::factory(),
            'updated_by' => null,
        ];
    }
}
