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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'vendor_phone')) {
                $table->string('vendor_phone')->nullable()->after('telephone');
            }
            if (!Schema::hasColumn('users', 'payment_account')) {
                $table->string('payment_account')->nullable()->after('vendor_phone');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'vendor_phone')) {
                $table->string('vendor_phone')->nullable()->after('image');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'vendor_phone')) {
                $table->dropColumn('vendor_phone');
            }
            if (Schema::hasColumn('users', 'payment_account')) {
                $table->dropColumn('payment_account');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'vendor_phone')) {
                $table->dropColumn('vendor_phone');
            }
        });
    }
};