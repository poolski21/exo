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
        Schema::create('payment_settings', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 100)->unique(); // 'wave', 'orange', 'usa'
            $table->text('api_key');
            $table->text('api_secret')->nullable();
            $table->string('merchant_id')->nullable();
            $table->boolean('is_active')->default(true);
            $table->json('metadata')->nullable(); // Pour stocker des données supplémentaires
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_settings');
    }
};
