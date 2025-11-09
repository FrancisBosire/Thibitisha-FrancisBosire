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
        Schema::table('qualifications', function (Blueprint $table) {
            if (!Schema::hasColumn('qualifications', 'practitioner_id')) {
                $table->unsignedBigInteger('practitioner_id')->nullable();
            }
            if (!Schema::hasColumn('qualifications', 'degree_id')) {
                $table->unsignedBigInteger('degree_id')->nullable();
            }
            if (!Schema::hasColumn('qualifications', 'institution_id')) {
                $table->unsignedBigInteger('institution_id')->nullable();
            }
            if (!Schema::hasColumn('qualifications', 'specialization')) {
                $table->string('specialization')->nullable();
            }
            if (!Schema::hasColumn('qualifications', 'year_awarded')) {
                $table->integer('year_awarded')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('qualifications', function (Blueprint $table) {
            $table->dropColumn([
                'practitioner_id',
                'degree_id',
                'institution_id',
                'specialization',
                'year_awarded',
            ]);
        });
    }
};