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
        Schema::table('movies', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('title');
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->string('room_code')->nullable()->unique()->after('slug');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('schedule_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('movies', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });

        Schema::table('rooms', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['room_code']);
            $table->dropColumn(['slug', 'room_code']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
