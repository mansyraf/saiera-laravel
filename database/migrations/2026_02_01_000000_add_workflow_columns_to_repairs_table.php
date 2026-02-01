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
            // Diagnosis workflow
            $table->json('diagnosis_questions')->nullable()->after('problem_description');
            $table->json('diagnosis_results')->nullable()->after('diagnosis_questions');
            $table->text('likely_issue')->nullable()->after('diagnosis_results');
            $table->integer('confidence_percentage')->nullable()->default(0)->after('likely_issue');
            // risk_level already exists from previous migration
            $table->enum('recommended_path', ['technician', 'diy'])->nullable()->after('risk_level');
            
            // Repair steps workflow
            $table->json('repair_steps')->nullable()->after('recommended_path');
            $table->integer('current_step')->nullable()->default(0)->after('repair_steps');
            
            // Repair summary
            $table->json('repair_summary')->nullable()->after('current_step');
            $table->text('repair_outcome')->nullable()->after('repair_summary');
            
            // Workflow stage tracking
            $table->enum('workflow_stage', ['diagnosis', 'diagnosis_result', 'repair_steps', 'summary', 'completed'])->nullable()->default('diagnosis')->after('repair_outcome');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('repairs', function (Blueprint $table) {
            $table->dropColumn([
                'diagnosis_questions',
                'diagnosis_results',
                'likely_issue',
                'confidence_percentage',
                'recommended_path',
                'repair_steps',
                'current_step',
                'repair_summary',
                'repair_outcome',
                'workflow_stage',
            ]);
        });
    }
};
