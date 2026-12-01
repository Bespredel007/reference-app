<?php

namespace Database\Seeders;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class FitnessRbacSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'viewSubscriptionsAdmin',
            'createSubscription',
            'editSubscription',
            'editOwnSubscription',
            'deleteSubscription',
            'manageSpecialists',
            'manageTraining',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $trainerRole = Role::firstOrCreate(['name' => 'trainer', 'guard_name' => 'web']);
        $clientRole = Role::firstOrCreate(['name' => 'client', 'guard_name' => 'web']);

        $adminRole->givePermissionTo($permissions);
        $trainerRole->givePermissionTo([
            'viewSubscriptionsAdmin',
            'createSubscription',
            'editOwnSubscription',
            'manageTraining',
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'club.admin@example.test'],
            ['name' => 'Адміністратор Клубу', 'password' => Hash::make('Lab9-Temporary!')]
        );
        $admin->syncRoles(['admin']);

        $trainer = User::firstOrCreate(
            ['email' => 'trainer@example.test'],
            ['name' => 'Ігор Тренер', 'password' => Hash::make('Lab9-Temporary!')]
        );
        $trainer->syncRoles(['trainer']);

        $client = User::firstOrCreate(
            ['email' => 'client@example.test'],
            ['name' => 'Марія Клієнт', 'password' => Hash::make('Lab9-Temporary!')]
        );
        $client->syncRoles(['client']);

        $firstSub = Subscription::first();
        if ($firstSub) {
            $firstSub->update(['user_id' => $trainer->id]);
        }
    }
}
