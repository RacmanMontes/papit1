<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jabs', function (Blueprint $table) {
            $table->dropColumn('is_full');
        });
    }

    public function down()
    {
        Schema::table('jabs', function (Blueprint $table) {
            $table->boolean('is_full')->default(false);
        });
    }
};