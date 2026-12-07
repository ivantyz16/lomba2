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

    $table->foreignId('desa_id')
        ->nullable()
        ->constrained('desa')
        ->restrictOnDelete();

    $table->foreignId('dusun_id')
        ->nullable()
        ->constrained('dusun')
        ->nullOnDelete();

    $table->foreignId('bank_sampah_id')
        ->nullable()
        ->constrained('bank_sampah')
        ->restrictOnDelete();

    $table->string('rw', 10)->nullable();
    $table->string('rt', 10)->nullable();

    $table->string('name', 150);
    $table->string('username', 50)->unique();
    $table->string('email', 150)->unique();
    $table->string('phone', 20)->nullable();
    $table->text('address')->nullable();
    $table->string('password');

    $table->string('role', 30);
    $table->string('status', 30)->default('aktif');

    $table->timestamp('email_verified_at')->nullable();
    $table->rememberToken();
    $table->timestamps();

    $table->index(['desa_id', 'role']);
    $table->index(['bank_sampah_id', 'role']);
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
