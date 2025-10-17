<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );

        $adminRole->syncPermissions(Permission::pluck('id'));

        $name  = env('ADMIN_NAME', 'Administrator');
        $email = env('ADMIN_EMAIL', 'admin@cianjur.go.id');
        $pass  = env('ADMIN_PASSWORD', 'password');

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($pass),
                'no_telp'   => '085965656',
            ]
        );

        if (property_exists($admin, 'guard_name')) {
            $admin->guard_name = 'web';
            $admin->save();
        }

        if (! $admin->hasRole($adminRole->name)) {
            $admin->assignRole($adminRole);
        }
    }
}
