<?php

namespace App\Enums;

enum ClassAssignmentStatus: string
{
    case Selected = 'selected';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Selected => 'Dipilih',
            self::Cancelled => 'Dibatalkan',
        };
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
