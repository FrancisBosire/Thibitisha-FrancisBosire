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
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'value')) {
                $table->text('value')->after('type');
            }
            if (!Schema::hasColumn('contacts', 'is_primary')) {
                $table->boolean('is_primary')->default(false)->after('value');
            }
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'is_primary')) {
                $table->dropColumn('is_primary');
            }
            if (Schema::hasColumn('contacts', 'value')) {
                $table->dropColumn('value');
            }
        });
    }
};