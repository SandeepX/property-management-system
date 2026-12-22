<?php

namespace App\Enums;

/**
 * Publication state for blog posts, newsletters and similar content.
 */
enum PublishStatus: int
{
    case Draft = 0;
    case Published = 1;

    public function label(): string
    {
        return match ($this) {
            self::Published => 'Published',
            self::Draft => 'Draft',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Published => 'success',
            self::Draft => 'secondary',
        };
    }

    public function toBool(): bool
    {
        return $this === self::Published;
    }

    public static function fromBool(bool $value): self
    {
        return $value ? self::Published : self::Draft;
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
            self::Published->value => self::Published->label(),
            self::Draft->value => self::Draft->label(),
        ];
    }
}
