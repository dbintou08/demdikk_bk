<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'       => 'Administrateur',
            'matricule'  => 'ADMIN001',
            'email'      => 'admin@demdikk.sn',
            'password'   => bcrypt('Admin@2025'),
            'role'       => 'admin',
            'is_active'  => true,
            'agency_id'  => null,
        ]);
    }
}