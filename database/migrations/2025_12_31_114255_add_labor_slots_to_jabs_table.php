<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jabs', function (Blueprint $table) {
            $table->integer('labor_needed')->default(1)->after('duration_days');
            $table->boolean('is_full')->default(false)->after('labor_needed');
        });
    }

    public function down(): void
    {
        Schema::table('jabs', function (Blueprint $table) {
            $table->dropColumn(['labor_needed', 'is_full']);
        });
    }
};