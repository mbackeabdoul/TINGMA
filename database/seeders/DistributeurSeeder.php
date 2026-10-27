<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DistributeurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $KhoudossId = DB::table('users')->insertGetId([
    'nom_complet' => 'Abdoul Khoudoss Mbacke',
    'telephone' => '+221770000001',
    'role' => 'distributeur',
    'password' => Hash::make('1234'),
    'nom_point_de_vente' => 'Madina Shoop',
    'quartier' => 'Khar Yalla',
    'created_at' => now(),
    'updated_at' => now(),
]);

DB::table('comptes')->insert([
    'user_id' => $KhoudossId,
    'solde' => 5000000,
    'created_at' => now(),
    'updated_at' => now(),
]);
    }
}
