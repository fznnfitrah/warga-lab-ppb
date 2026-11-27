<?php

namespace App\Exceptions;

use RuntimeException;

class ClassSelectionException extends RuntimeException
{
    public static function ineligible(): self
    {
        return new self('Pemilihan kelas hanya untuk peserta yang lolos administrasi, diterima, dan sudah mengonfirmasi bersedia.');
    }

    public static function wrongPeriod(): self
    {
        return new self('Kelas tidak berasal dari periode pendaftaran yang sama.');
    }

    public static function alreadySelected(): self
    {
        return new self('Anda sudah memilih kelas ini.');
    }

    public static function quotaFull(): self
    {
        return new self('Kuota asisten untuk kelas ini sudah penuh.');
    }

    public static function scheduleConflict(string $course, string $code, string $day): self
    {
        return new self("Jadwal bentrok dengan kelas {$course} ({$code}) pada hari {$day}.");
    }
}
