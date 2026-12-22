<?php

namespace Database\Seeders\Concerns;

use App\Models\User;
use Database\Seeders\DemoLocationSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

trait SeedsRoleAccounts
{
    use SeedsDemoData;

    /**
     * Ensure the demo locations required by the role account seeders exist.
     */
    protected function ensureDemoLocations(): void
    {
        $provincesPresent = DB::table('provinces')
            ->whereIn('province_name', ['Bagmati Province', 'Gandaki Province', 'Lumbini Province', 'Koshi Province'])
            ->count() === 4;

        $districtsPresent = DB::table('districts')
            ->whereIn('district_name', ['Kathmandu', 'Lalitpur', 'Bhaktapur', 'Kaski', 'Rupandehi', 'Morang'])
            ->count() === 6;

        $municipalsPresent = DB::table('municipals')
            ->whereIn('municipal_name', [
                'Kathmandu Metropolitan City',
                'Kirtipur Municipality',
                'Lalitpur Metropolitan City',
                'Bhaktapur Municipality',
                'Pokhara Metropolitan City',
                'Butwal Sub-Metropolitan City',
                'Biratnagar Metropolitan City',
            ])
            ->count() === 7;

        if (! $provincesPresent || ! $districtsPresent || ! $municipalsPresent) {
            $this->call(DemoLocationSeeder::class);
        }
    }

    /**
     * Seed an active, email-verified login account and assign its canonical role.
     * Existing accounts keep administrator-edited details, including passwords.
     */
    protected function seedRoleAccount(string $roleName, array $account): void
    {
        $legacyImage = $account['legacy_user_image'] ?? null;
        unset($account['legacy_user_image']);

        $userId = DB::table('users')->where('email', $account['email'])->value('id');

        if ($userId === null) {
            $userId = DB::table('users')->insertGetId($this->withTimestamps(array_merge($account, [
                'email_verified_at' => now(),
                'password' => Hash::make(DemoUserSeeder::DEMO_PASSWORD),
                'status' => 1,
                'facebook' => 'https://www.facebook.com/incognito',
                'twitter' => 'https://twitter.com/incognito',
                'linkedin' => 'https://www.linkedin.com/company/incognito',
                'instagram' => 'https://www.instagram.com/incognito',
            ])));
        } elseif ($legacyImage !== null) {
            DB::table('users')
                ->where('id', $userId)
                ->where('user_image', $legacyImage)
                ->update(['user_image' => $account['user_image']]);
        }

        if (! Role::query()->where('name', $roleName)->where('guard_name', 'web')->exists()) {
            $this->call(RoleSeeder::class);
        }

        $user = User::findOrFail($userId);
        $role = Role::findOrCreate($roleName, 'web');

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }
    }
}
