<?php

namespace App\Enums;

enum UserManagerStatus: string
{
    case Yes = 'yes';
    case Pending = 'pending';
    case No = 'no';

    public function label(): string
    {
        return match ($this) {
            self::Yes => 'Manager',
            self::Pending => 'Pending Request',
            self::No => 'No',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Yes => 'success',
            self::Pending => 'warning',
            self::No => 'secondary',
        };
    }

    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
