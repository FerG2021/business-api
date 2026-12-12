<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InitialTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenant = Tenant::create([
            'name' => 'Arka Digital',
            'slug' => 'arka',
            'is_active' => true,
            'settings' => ['modules' => ['dashboard']],
        ]);

        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin Arka',
            'username' => 'admin.arka',
            'email' => 'contacto.arkadigital@gmail.com',
            'password' => Hash::make('12345678'),
        ]);
    }
}
