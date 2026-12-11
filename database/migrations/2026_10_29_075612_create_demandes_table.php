<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demandeur_id')->constrained('users');
            $table->unsignedBigInteger('montant');
            $table->enum('statut', ['en_attente', 'acceptee'])->default('en_attente');
            $table->timestamps();
        });
    }
};