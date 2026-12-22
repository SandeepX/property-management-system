<?php

namespace App\Enums;

/**
 * Types of property manager change requests.
 */
enum ManagerRequestType: string
{
    case CreateManager = 'create_manager';
    case UpdateManager = 'update_manager';
    case DeleteManager = 'delete_manager';

    public function label(): string
    {
        return match ($this) {
            self::CreateManager => 'Assign Manager',
            self::UpdateManager => 'Update Manager',
            self::DeleteManager => 'Remove Manager',
        };
    }

    public function message(): string
    {
        return match ($this) {
            self::CreateManager => 'has requested a manager',
            self::UpdateManager => 'has requested to update a manager',
            self::DeleteManager => 'has requested to remove a manager',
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
