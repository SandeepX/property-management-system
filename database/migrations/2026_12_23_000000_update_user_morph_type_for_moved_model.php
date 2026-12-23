<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->updateModelType('App\\User', 'App\\Models\\User');
    }

    public function down(): void
    {
        $this->updateModelType('App\\Models\\User', 'App\\User');
    }

    protected function updateModelType(string $from, string $to): void
    {
        if (Schema::hasTable('model_has_roles')) {
            $duplicates = DB::table('model_has_roles as old')
                ->join('model_has_roles as new', function ($join) use ($from, $to) {
                    $join->on('old.model_id', '=', 'new.model_id')
                        ->on('old.role_id', '=', 'new.role_id')
                        ->where('new.model_type', '=', $to);
                })
                ->where('old.model_type', $from)
                ->get(['old.model_id', 'old.role_id']);

            foreach ($duplicates as $duplicate) {
                DB::table('model_has_roles')
                    ->where('model_id', $duplicate->model_id)
                    ->where('role_id', $duplicate->role_id)
                    ->where('model_type', $from)
                    ->delete();
            }

            DB::table('model_has_roles')
                ->where('model_type', $from)
                ->update(['model_type' => $to]);
        }

        if (Schema::hasTable('model_has_permissions')) {
            $duplicates = DB::table('model_has_permissions as old')
                ->join('model_has_permissions as new', function ($join) use ($from, $to) {
                    $join->on('old.model_id', '=', 'new.model_id')
                        ->on('old.permission_id', '=', 'new.permission_id')
                        ->where('new.model_type', '=', $to);
                })
                ->where('old.model_type', $from)
                ->get(['old.model_id', 'old.permission_id']);

            foreach ($duplicates as $duplicate) {
                DB::table('model_has_permissions')
                    ->where('model_id', $duplicate->model_id)
                    ->where('permission_id', $duplicate->permission_id)
                    ->where('model_type', $from)
                    ->delete();
            }

            DB::table('model_has_permissions')
                ->where('model_type', $from)
                ->update(['model_type' => $to]);
        }

        if (Schema::hasTable('notifications')) {
            DB::table('notifications')
                ->where('notifiable_type', $from)
                ->update(['notifiable_type' => $to]);
        }
    }
};
