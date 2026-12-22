<?php

namespace App\Enums;

/**
 * Promotion / featuring lifecycle of a property listing.
 */
enum PropertyFeaturedStatus: string
{
    case Featured = 'featured';
    case Pending = 'pending';
    case Unfeatured = 'unfeatured';

    public function label(): string
    {
        return match ($this) {
            self::Featured => 'Featured',
            self::Pending => 'Pending Feature Request',
            self::Unfeatured => 'Unfeatured',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Featured => 'success',
            self::Pending => 'warning',
            self::Unfeatured => 'secondary',
        };
    }

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $case) => $case->value, self::cases());
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
