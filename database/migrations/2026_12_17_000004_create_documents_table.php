<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('archive_number', 50)->unique();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->date('document_date');
            $table->enum('archive_type', ['public', 'confidential'])->default('public')->index();
            $table->enum('status', ['active', 'review_needed', 'expired', 'archived'])->default('active')->index();
            $table->date('review_due_at')->nullable()->index();
            $table->date('expires_at')->nullable()->index();
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('mime_type', 150);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('classification_id')->constrained('classifications')->restrictOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
