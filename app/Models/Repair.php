<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Repair extends Model
{
    use HasFactory;

    protected $table = 'repairs';

    protected $fillable = [
        'user_id',
        'device_type',
        'brand',
        'model',
        'problem_description',
        'suspected_components',
        'ai_summary',
        'risk_level',
        'status',
        'started_at',
        'completed_at',
        'last_activity',
        'current_step_index',
        // Diagnosis workflow
        'diagnosis_questions',
        'diagnosis_results',
        'diagnosis_summary',
        'likely_issue',
        'confidence_percentage',
        'recommended_path',
        // Repair steps workflow
        'repair_steps',
        'current_step',
        // Repair summary
        'repair_summary',
        'repair_outcome',
        // Workflow stage
        'workflow_stage',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'completed_at' => 'datetime',
        'last_activity' => 'datetime',
        'diagnosis_questions' => 'json',
        'diagnosis_results' => 'json',
        'diagnosis_summary' => 'json',
        'repair_steps' => 'json',
        'repair_summary' => 'json',
    ];

    /* =====================
     | Relationships
     ===================== */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function messages()
    {
        return $this->hasMany(RepairMessage::class)->orderBy('created_at');
    }

    public function images()
    {
        return $this->hasMany(RepairImage::class);
    }

        /* =====================
     | Helpers (optional but clean)
     ===================== */

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isPaused()
    {
        return $this->status === 'paused';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    public function isAbandoned()
    {
        return $this->status === 'abandoned';
    }

    public function canResume()
    {
        if ($this->status !== 'paused') {
            return false;
        }

        // Can resume from diagnosis if not finished
        if ($this->workflow_stage === 'diagnosis') {
            return true;
        }

        // Can resume from last repair step if already started
        if ($this->workflow_stage === 'repair_steps' && $this->current_step_index > 0) {
            return true;
        }

        return false;
    }

    public function updateLastActivity()
    {
        $this->update(['last_activity' => now()]);
    }
}