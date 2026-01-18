<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // In the migration file
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('is_verified')->default(false);
        $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->string('verification_type')->nullable(); // 'basic', 'advanced', 'premium'
        $table->text('verification_documents')->nullable(); // JSON field for document paths
        $table->timestamp('verified_at')->nullable();
        $table->string('verification_rejection_reason')->nullable();
        $table->string('government_id_type')->nullable(); // 'passport', 'driver_license', 'national_id'
        $table->string('government_id_number')->nullable();
        $table->string('government_id_front')->nullable();
        $table->string('government_id_back')->nullable();
        $table->string('selfie_with_id')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
