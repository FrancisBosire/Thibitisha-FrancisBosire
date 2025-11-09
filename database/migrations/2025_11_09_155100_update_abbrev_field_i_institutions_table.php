<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            if (!Schema::hasColumn('institutions', 'abbrev')) {
                $table->string('abbrev', 15)->nullable();
            } else {
                // Only drop unique if it exists
                $table->dropUnique(['abbrev']);
                $table->string('abbrev')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            if (Schema::hasColumn('institutions', 'abbrev')) {
                $table->string('abbrev', 15)->change();
                $table->unique('abbrev');
            }
        });
    }
};
