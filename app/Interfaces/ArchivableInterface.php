<?php

namespace App\Interfaces;

interface ArchivableInterface
{
    /**
     * Mengarsipkan dokumen dan mengembalikan ringkasan status arsip.
     *
     * @return array<string, mixed>
     */
    public function archive(): array;

    /**
     * Mengembalikan status dokumen dari arsip ke status aktif.
     *
     * @return array<string, mixed>
     */
    public function restore(): array;

    /**
     * Mengambil kode/nomor arsip unik dokumen.
     */
    public function getArchiveCode(): string;

    /**
     * Mengambil level akses dokumen (Polymorphism contract).
     */
    public function getAccessLevel(): string;
}
