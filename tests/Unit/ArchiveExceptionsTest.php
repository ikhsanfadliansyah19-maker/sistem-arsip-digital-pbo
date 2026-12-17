<?php

namespace Tests\Unit;

use App\Domain\Archives\ArchiveManager;
use App\Exceptions\ArchiveNotFoundException;
use App\Exceptions\InvalidArchiveFileException;
use App\Exceptions\UnauthorizedArchiveAccessException;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ArchiveExceptionsTest extends TestCase
{
    public function test_custom_exceptions_have_expected_http_codes_and_messages(): void
    {
        $notFound = new ArchiveNotFoundException;
        $unauthorized = new UnauthorizedArchiveAccessException;
        $invalidFile = new InvalidArchiveFileException;

        $this->assertSame(404, $notFound->getCode());
        $this->assertSame(403, $unauthorized->getCode());
        $this->assertSame(422, $invalidFile->getCode());
        $this->assertNotEmpty($notFound->getMessage());
        $this->assertNotEmpty($unauthorized->getMessage());
        $this->assertNotEmpty($invalidFile->getMessage());
    }

    public function test_archive_manager_throws_unauthorized_exception_for_other_users_secret_doc(): void
    {
        $manager = new ArchiveManager;
        $intruder = User::factory()->make(['id' => 99, 'role' => User::ROLE_USER, 'is_active' => true]);

        $secretDoc = new Document([
            'title' => 'Rahasia Keuangan',
            'archive_number' => 'ARS-RHS-2026-0099',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'status' => Document::STATUS_ACTIVE,
            'uploaded_by' => 1,
        ]);

        $this->expectException(UnauthorizedArchiveAccessException::class);
        $manager->assertCanAccess($secretDoc, $intruder);
    }

    public function test_archive_manager_throws_invalid_file_exception_for_disallowed_extension(): void
    {
        $manager = new ArchiveManager;
        $badFile = UploadedFile::fake()->create('script.php', 10);

        $this->expectException(InvalidArchiveFileException::class);
        $manager->validateUploadedFile($badFile);
    }
}
