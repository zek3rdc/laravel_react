<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class AssignSuperAdminSeeder extends Seeder
{
    public function run()
    {
        if ($user = User::where('email', 'zek3rdc@gmail.com')->first()) {
            $superAdminRole = Role::where('name', 'super-admin')->first();
            if ($superAdminRole) {
                $user->assignRole($superAdminRole);
            }
        }
    }
}
