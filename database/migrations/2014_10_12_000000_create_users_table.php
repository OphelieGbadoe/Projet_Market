<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('photo');
            $table->string('name');
            $table->string('firstname');
            $table->string('gender');
            $table->string('email')->unique();
            $table->integer('phone')->unique();
            $table->string('address');
            $table->string('password');
            $table->enum('role', ['admin', 'vendeur', 'gestionnaire'])->default('vendeur');
            $table->enum('statut', ['actif', 'inactif'])->default('inactif');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
