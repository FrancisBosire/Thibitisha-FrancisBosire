<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verification_logs', function (Blueprint $table) {

            if (!Schema::hasColumn('verification_logs', 'practitioner_id')) {
                $table->foreignId('practitioner_id')
                      ->nullable()
                      ->constrained()
                      ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('verification_logs', 'ip_address')) {
                $table->string('ip_address')->nullable();
            }

            if (!Schema::hasColumn('verification_logs', 'user_agent')) {
                $table->text('user_agent')->nullable();
            }

            if (!Schema::hasColumn('verification_logs', 'is_valid')) {
                $table->boolean('is_valid')->default(false);
            }

            if (!Schema::hasColumn('verification_logs', 'verified_at')) {
                $table->timestamp('verified_at')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('verification_logs', function (Blueprint $table) {
            if (Schema::hasColumn('verification_logs', 'practitioner_id')) {
                $table->dropForeign(['practitioner_id']);
                $table->dropColumn('practitioner_id');
            }
            if (Schema::hasColumn('verification_logs', 'ip_address')) {
                $table->dropColumn('ip_address');
            }
            if (Schema::hasColumn('verification_logs', 'user_agent')) {
                $table->dropColumn('user_agent');
            }
            if (Schema::hasColumn('verification_logs', 'is_valid')) {
                $table->dropColumn('is_valid');
            }
            if (Schema::hasColumn('verification_logs', 'verified_at')) {
                $table->dropColumn('verified_at');
            }
        });
    }
};
