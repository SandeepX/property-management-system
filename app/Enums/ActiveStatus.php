<?php

namespace App\Enums;

/**
 * Generic active / enabled flag backed by a boolean database column.
 */
enum ActiveStatus: int
{
    case Inactive = 0;
    case Active = 1;

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Inactive => 'Inactive',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active => 'success',
            self::Inactive => 'danger',
        };
    }

    public function toBool(): bool
    {
        return $this === self::Active;
    }

    public static function fromBool(bool $value): self
    {
        return $value ? self::Active : self::Inactive;
    }

    /**
     * @return array<int, int>
     */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    /**
     * @return array<int, string>
     */
    public static function options(): array
    {
        return [
            self::Active->value => self::Active->label(),
            self::Inactive->value => self::Inactive->label(),
        ];
    }
}
