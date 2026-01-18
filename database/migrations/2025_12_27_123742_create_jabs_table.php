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
    Schema::create('jabs', function (Blueprint $table) {
        $table->id();

        // Who posted the job (farmer/laborer)
        $table->foreignId('user_id')
            ->constrained()
            ->cascadeOnDelete();

        // Job info
        $table->string('title');
        $table->text('description');

        // Job details
        $table->string('job_type'); // planting, harvesting, etc.
        $table->date('start_date');
        $table->integer('duration_days');
        $table->decimal('wage', 8, 2);
        $table->string('location');

        // Moderation + lifecycle
        $table->enum('status', [
            'pending',
            'approved',
            'rejected',
            'in_progress',
            'completed'
        ])->default('pending');

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jabs');
    }
};
