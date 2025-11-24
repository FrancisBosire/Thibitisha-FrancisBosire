<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only add the column if it doesn't already exist
        if (!Schema::hasColumn('statuses', 'description')) {
            Schema::table('statuses', function (Blueprint $table) {
                $table->text('description')->nullable()->after('slug');
            });
        }
    }

    public function down(): void
    {
        // Only drop the column if it exists
        if (Schema::hasColumn('statuses', 'description')) {
            Schema::table('statuses', function (Blueprint $table) {
                $table->dropColumn('description');
            });
        }
    }
};
