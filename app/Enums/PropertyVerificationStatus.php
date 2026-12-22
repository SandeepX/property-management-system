<?php

namespace App\Enums;

/**
 * Verification lifecycle of a property listing.
 */
enum PropertyVerificationStatus: string
{
    case Verified = 'verified';
    case Pending = 'pending';
    case Unverified = 'unverified';

    public function label(): string
    {
        return match ($this) {
            self::Verified => 'Verified',
            self::Pending => 'Pending Verification',
            self::Unverified => 'Unverified',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Verified => 'success',
            self::Pending => 'warning',
            self::Unverified => 'danger',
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
