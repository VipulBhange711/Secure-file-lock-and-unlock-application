<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\UserProfile;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        $faker = FakerFactory::create();

        $adminRoleId = Role::query()->where('name', 'admin')->value('id');
        $analystRoleId = Role::query()->where('name', 'security_analyst')->value('id');
        $fileManagerRoleId = Role::query()->where('name', 'file_manager')->value('id');
        $userRoleId = Role::query()->where('name', 'user')->value('id');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@dsecure.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('Password@123'),
                'status' => 'active',
                'role_id' => $adminRoleId,
                'email_verified_at' => now(),
                'last_login_at' => now()->subDays(2),
            ]
        );

        $user = User::query()->updateOrCreate(
            ['email' => 'user@dsecure.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('Password@123'),
                'status' => 'active',
                'role_id' => $userRoleId,
                'email_verified_at' => now(),
                'last_login_at' => now()->subDays(1),
            ]
        );

        $seededUsers = collect([$admin, $user]);

        if ($analystRoleId) {
            $seededUsers->push(User::query()->updateOrCreate(
                ['email' => 'analyst@dsecure.test'],
                [
                    'name' => 'Security Analyst',
                    'password' => Hash::make('Password@123'),
                    'status' => 'active',
                    'role_id' => $analystRoleId,
                    'email_verified_at' => now(),
                    'last_login_at' => now()->subDays(3),
                ]
            ));
        }

        if ($fileManagerRoleId) {
            $seededUsers->push(User::query()->updateOrCreate(
                ['email' => 'filemanager@dsecure.test'],
                [
                    'name' => 'File Manager',
                    'password' => Hash::make('Password@123'),
                    'status' => 'active',
                    'role_id' => $fileManagerRoleId,
                    'email_verified_at' => now(),
                    'last_login_at' => now()->subDays(5),
                ]
            ));
        }

        User::factory()
            ->count(12)
            ->state(fn () => [
                'status' => 'active',
                'role_id' => $userRoleId,
                'last_login_at' => now()->subDays(random_int(0, 45)),
            ])
            ->create()
            ->each(fn (User $u) => $seededUsers->push($u));

        User::factory()
            ->count(3)
            ->state([
                'status' => 'restricted',
                'role_id' => $userRoleId,
                'last_login_at' => null,
            ])
            ->create()
            ->each(fn (User $u) => $seededUsers->push($u));

        foreach ($seededUsers as $u) {
            UserProfile::query()->updateOrCreate(
                ['user_id' => $u->id],
                [
                    'phone' => $faker->phoneNumber(),
                    'bio' => $faker->sentence(14),
                ]
            );
        }
    }
}
