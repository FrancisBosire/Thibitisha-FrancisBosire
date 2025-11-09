<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('sub_specialities', function (Blueprint $table) {
        $table->unsignedBigInteger('speciality_id')->after('id'); // or wherever you want
        $table->foreign('speciality_id')->references('id')->on('specialities')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('sub_specialities', function (Blueprint $table) {
        $table->dropForeign(['speciality_id']);
        $table->dropColumn('speciality_id');
    });
}

};
