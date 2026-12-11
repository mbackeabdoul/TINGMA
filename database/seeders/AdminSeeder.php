<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = DB::table('users')->insertGetId([
            'nom_complet' => 'Mbackee',
            'telephone' => '+221773604897',
            'role' => 'admin',
            'password' => Hash::make('0000'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('comptes')->insert([
            'user_id' => $adminId,
            'solde' => 500000000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}