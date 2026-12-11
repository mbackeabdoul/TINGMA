<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('client','distributeur','admin') NOT NULL DEFAULT 'client'");
        DB::statement("ALTER TABLE transactions MODIFY type ENUM('depot','transfert','approvisionnement') NOT NULL");

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cree_par')->nullable()->after('quartier')->constrained('users');
        });
    }
};