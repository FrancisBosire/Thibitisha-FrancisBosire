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
        Schema::table('practitioners', function (Blueprint $table) {
            if (!Schema::hasColumn('practitioners', 'full_name')) {
                $table->string('full_name', 255)->after('registration_number');
            }
            if (!Schema::hasColumn('practitioners', 'status_id')) {
                $table->unsignedBigInteger('status_id')->nullable()->after('full_name');
            }
            if (!Schema::hasColumn('practitioners', 'speciality_id')) {
                $table->unsignedBigInteger('speciality_id')->nullable()->after('status_id');
            }
            if (!Schema::hasColumn('practitioners', 'sub_speciality_id')) {
                $table->unsignedBigInteger('sub_speciality_id')->nullable()->after('speciality_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('practitioners', function (Blueprint $table) {
            $table->dropColumn(['full_name', 'status_id', 'speciality_id', 'sub_speciality_id']);
        });
    }
};
