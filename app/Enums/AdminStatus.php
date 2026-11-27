<?php

namespace App\Enums;

enum AdminStatus: string
{
    case Pending = 'pending';
    case Passed = 'passed';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu Verifikasi',
            self::Passed => 'Lolos Administrasi',
            self::Failed => 'Tidak Lolos Administrasi',
        };
    }

    public function isPassed(): bool
    {
        return $this === self::Passed;
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status) => [$status->value => $status->label()])
            ->all();
    }
}
