<?php

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;
use RuntimeException;

trait SeedsDemoData
{
    /**
     * Insert a row when no existing row matches the lookup and return its id.
     */
    protected function firstOrCreateId(string $table, array $lookup, array $values = []): int
    {
        $existing = DB::table($table)->where($lookup)->value('id');

        if ($existing !== null) {
            return (int) $existing;
        }

        return (int) DB::table($table)->insertGetId($this->withTimestamps(array_merge($lookup, $values)));
    }

    /**
     * Insert a row only when it is not already present.
     */
    protected function insertIfMissing(string $table, array $lookup, array $values = []): void
    {
        if (DB::table($table)->where($lookup)->exists()) {
            return;
        }

        DB::table($table)->insert($this->withTimestamps(array_merge($lookup, $values)));
    }

    /**
     * Insert multiple rows while silently ignoring unique/primary key conflicts.
     */
    protected function insertOrIgnoreWithTimestamps(string $table, array $rows): void
    {
        if ($rows === []) {
            return;
        }

        $rows = array_map(fn (array $row) => $this->withTimestamps($row), $rows);

        DB::table($table)->insertOrIgnore($rows);
    }

    /**
     * Resolve the id of an existing row or fail loudly.
     */
    protected function requireId(string $table, array $lookup): int
    {
        $id = DB::table($table)->where($lookup)->value('id');

        if ($id === null) {
            throw new RuntimeException('Missing '.$table.' row for '.json_encode($lookup));
        }

        return (int) $id;
    }

    /**
     * Fill blank columns (or replace known baseline placeholders) without
     * overwriting values an administrator has already customised.
     */
    protected function fillMissingFields(string $table, int $id, array $values, array $replaceWhen = []): void
    {
        $row = DB::table($table)->where('id', $id)->first();

        if (! $row) {
            return;
        }

        $updates = [];

        foreach ($values as $column => $value) {
            $current = $row->{$column} ?? null;
            $isBlank = $current === null || $current === '';
            $isPlaceholder = array_key_exists($column, $replaceWhen) && $current === $replaceWhen[$column];

            if ($isBlank || $isPlaceholder) {
                $updates[$column] = $value;
            }
        }

        if ($updates !== []) {
            $updates['updated_at'] = now();

            DB::table($table)->where('id', $id)->update($updates);
        }
    }

    protected function withTimestamps(array $row): array
    {
        $now = now();

        $row['created_at'] ??= $now;
        $row['updated_at'] ??= $now;

        return $row;
    }
}
