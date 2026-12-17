<?php

namespace Tests\Unit;

use App\Domain\Archives\ArchiveFile;
use App\Domain\Archives\ArchiveReport;
use App\Domain\Archives\ConfidentialArchive;
use App\Domain\Archives\PublicArchive;
use App\Interfaces\ArchivableInterface;
use App\Models\Document;
use App\Models\User;
use ReflectionClass;
use Tests\TestCase;

class ArchiveOopDomainTest extends TestCase
{
    public function test_archive_file_is_abstract_and_confidential_archive_is_final(): void
    {
        $archiveFileReflection = new ReflectionClass(ArchiveFile::class);
        $confidentialReflection = new ReflectionClass(ConfidentialArchive::class);

        $this->assertTrue($archiveFileReflection->isAbstract());
        $this->assertTrue($archiveFileReflection->implementsInterface(ArchivableInterface::class));
        $this->assertTrue($confidentialReflection->isFinal());
    }

    public function test_polymorphism_between_public_and_confidential_archive(): void
    {
        $owner = User::factory()->make(['id' => 10, 'role' => User::ROLE_USER, 'is_active' => true]);
        $stranger = User::factory()->make(['id' => 20, 'role' => User::ROLE_USER, 'is_active' => true]);
        $admin = User::factory()->make(['id' => 1, 'role' => User::ROLE_ADMIN, 'is_active' => true]);

        $publicDoc = new Document([
            'archive_number' => 'ARS-PUB-2026-0001',
            'archive_type' => Document::TYPE_PUBLIC,
            'status' => Document::STATUS_ACTIVE,
            'uploaded_by' => 10,
        ]);

        $secretDoc = new Document([
            'archive_number' => 'ARS-RHS-2026-0002',
            'archive_type' => Document::TYPE_CONFIDENTIAL,
            'status' => Document::STATUS_ACTIVE,
            'uploaded_by' => 10,
        ]);

        $publicArchive = new PublicArchive($publicDoc, $owner);
        $confidentialArchive = new ConfidentialArchive($secretDoc, $owner);

        $this->assertSame('Public', $publicArchive->getAccessLevel());
        $this->assertSame('Restricted', $confidentialArchive->getAccessLevel());
        $this->assertSame('local', $publicArchive->getStorageDisk());
        $this->assertSame('local', $confidentialArchive->getStorageDisk());

        $this->assertTrue($publicArchive->canBeAccessedBy($stranger));
        $this->assertFalse($confidentialArchive->canBeAccessedBy($stranger));
        $this->assertTrue($confidentialArchive->canBeAccessedBy($owner));
        $this->assertTrue($confidentialArchive->canBeAccessedBy($admin));
    }

    public function test_static_archive_code_generator_and_report_object(): void
    {
        $pubCode = ArchiveFile::generateArchiveCode(Document::TYPE_PUBLIC, 12, 'SK');
        $rhsCode = ArchiveFile::generateArchiveCode(Document::TYPE_CONFIDENTIAL, 7, 'KEU');

        $this->assertStringStartsWith('ARS-PUB-SK-', $pubCode);
        $this->assertStringEndsWith('-0012', $pubCode);
        $this->assertStringStartsWith('ARS-RHS-KEU-', $rhsCode);
        $this->assertStringEndsWith('-0007', $rhsCode);

        $docs = collect([
            new Document(['archive_type' => Document::TYPE_PUBLIC]),
            new Document(['archive_type' => Document::TYPE_CONFIDENTIAL]),
        ]);

        $report = new ArchiveReport($docs, 'Uji Laporan');
        $this->assertSame(2, $report->getTotalCount());
        $this->assertSame(1, $report->getPublicCount());
        $this->assertSame(1, $report->getConfidentialCount());
    }
}
