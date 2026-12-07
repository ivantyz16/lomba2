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
        Schema::create('gateway_webhooks', function (Blueprint $table) {
             $table->id();

            $table->string('gateway', 50);
            $table->string('event_id', 150);

            $table->string('referensi_tipe', 50);
            $table->unsignedBigInteger('referensi_id');

            $table->string('event_type', 100);
            $table->json('payload')->nullable();

            $table->string('status', 30)->default('pending');
            $table->dateTime('processed_at')->nullable();

            $table->timestamps();

            $table->unique(['gateway', 'event_id']);
            $table->index(['referensi_tipe', 'referensi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gateway_webhooks');
    }
};
