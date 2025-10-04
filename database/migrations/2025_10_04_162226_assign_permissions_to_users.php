<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Permission::create(['name' => 'create dishes']);
        Permission::create(['name' => 'delete dishes']);
        Permission::create(['name' => 'update dishes']);
        $role = Role::create([
            'name' => 'admin',
        ]);
        $role->givePermissionTo('create dishes', 'delete dishes', 'update dishes');
        if (User::find(1) == null) {
            User::create([
                'name' => 'admin',
                'email' => 'test@admin.com',
                'password' => Hash::make('password'),
            ]);
        }
        User::find(1)->assignRole('admin')->givePermissionTo('create dishes', 'delete dishes', 'update dishes');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
