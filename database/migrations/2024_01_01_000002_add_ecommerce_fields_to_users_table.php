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
            // Add ecommerce-specific fields
            $table->string('first_name')->after('id');
            $table->string('last_name')->after('first_name');
            $table->integer('age')->nullable()->after('last_name');
            $table->text('address')->nullable()->after('age');
            $table->string('phone_number')->nullable()->after('address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['first_name', 'last_name', 'age', 'address', 'phone_number']);
        });
    }
};
