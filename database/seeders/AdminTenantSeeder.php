<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminTenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@admin.com',
            'password' =>  Hash::make('123456'),
        ]);

        $tenant = Tenant::create([
            'name' => 'Tenant One',
            'subdomain' => 'tenant1.localhost',
            'email' => 'raj@gmail.com',
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Tenant User',
            'email' => 'user@tenant.com',
            'password' => Hash::make('12345678'),
            'tenant_id' => $tenant->id,
        ]);
    }
}
