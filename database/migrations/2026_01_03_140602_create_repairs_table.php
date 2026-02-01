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
        Schema::create('repairs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('device_type')->default('laptop');
            $table->string('brand');
            $table->text('problem_description');

            // Filled by AI later
            $table->text('suspected_components')->nullable();
            $table->text('ai_summary')->nullable();

            $table->enum('status', [
                'active',
                'paused',
                'abandoned',
                'completed'
            ])->default('active');

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repairs');
    }
};
