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
        Schema::table('booking__seats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('booking_id')->after('id')->constrained('bookings')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('booking__seats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('booking_id');
            $table->foreignId('user_id')->after('id')->constrained('users')->cascadeOnDelete();
        });
    }
};
