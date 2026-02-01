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
        Schema::table('repairs', function (Blueprint $table) {
            // For active repairs: track last activity timestamp
            $table->timestamp('last_activity')->nullable()->after('completed_at');
            
            // For tracking current step index (repair_steps workflow)
            // Note: current_step already exists, this allows for more granular tracking if needed
            $table->integer('current_step_index')->nullable()->default(0)->after('last_activity');
            
            // Store diagnosis summary for completed/abandoned repairs
            $table->json('diagnosis_summary')->nullable()->after('current_step_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->dropColumn([
                'last_activity',
                'current_step_index',
                'diagnosis_summary',
            ]);
        });
    }
};
