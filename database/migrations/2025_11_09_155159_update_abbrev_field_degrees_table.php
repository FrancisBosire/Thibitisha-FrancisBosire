<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('degrees', function (Blueprint $table) {
            // Only add the column if it doesn't exist
            if (!Schema::hasColumn('degrees', 'abbrev')) {
                $table->string('abbrev', 15)->unique()->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('degrees', function (Blueprint $table) {
            if (Schema::hasColumn('degrees', 'abbrev')) {
                $table->dropColumn('abbrev');
            }
        });
    }
};
