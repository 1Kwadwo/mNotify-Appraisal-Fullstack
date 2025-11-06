<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\AppraisalTemplate;
use App\Models\KPI;
use App\Models\Competency;

class Appraisal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'template_id',
        'manager_id',
        'hr_id',
        'ceo_id',
        'period',
        'personal_rating',
        'kpi_score',
        'competency_score',
        'total_score',
        'status',
        'comments',
        'overall_comment',
        // Workflow control fields
        'is_editable_by_employee',
        'returned_to_employee_at',
        'return_reason',
        'returned_by_manager_id',
        // Manager review fields
        'manager_comments',
        'manager_overall_rating',
        'development_recommendations',
        'recommend_for_promotion',
        // HR review fields
        'hr_comments',
        'hr_overall_rating',
        'final_recommendation',
        'salary_increase_percentage',
        'promotion_recommendation',
        'performance_improvement_plan',
        'training_budget_approved',
        // CEO review fields
        'ceo_comments',
        'ceo_overall_rating',
        'performance_recommendation',
        'strategic_notes',
        'completed_at',
        'approved_by_ceo_at',
        'submitted_at',
    ];

    protected $casts = [
        'kpi_score' => 'decimal:2',
        'competency_score' => 'decimal:2',
        'total_score' => 'decimal:2',
        'personal_rating' => 'decimal:2',
        'completed_at' => 'datetime',
        'approved_by_ceo_at' => 'datetime',
        'submitted_at' => 'datetime',
        'returned_to_employee_at' => 'datetime',
        'promotion_recommendation' => 'boolean',
        'performance_improvement_plan' => 'boolean',
        'recommend_for_promotion' => 'boolean',
        'is_editable_by_employee' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function hr()
    {
        return $this->belongsTo(User::class, 'hr_id');
    }

    public function ceo()
    {
        return $this->belongsTo(User::class, 'ceo_id');
    }

    public function template()
    {
        return $this->belongsTo(AppraisalTemplate::class);
    }

    // KPI and Competency relationships
    public function kpis()
    {
        return $this->hasMany(KPI::class, 'appraisal_id');
    }

    public function competencies()
    {
        return $this->hasMany(Competency::class, 'appraisal_id');
    }

    public function trainingNeeds()
    {
        return $this->hasMany(TrainingNeed::class, 'appraisal_id');
    }

    public function managerialSkills()
    {
        return $this->hasMany(ManagerialSkill::class, 'appraisal_id');
    }

    public function returnedByManager()
    {
        return $this->belongsTo(User::class, 'returned_by_manager_id');
    }

    public function emailLogs()
    {
        return $this->hasMany(EmailLog::class);
    }

    // Helper methods for workflow status
    public function isEditableByEmployee()
    {
        return $this->is_editable_by_employee && 
               ($this->status === 'draft' || $this->status === 'returned');
    }

    public function hasBeenSubmitted()
    {
        return in_array($this->status, ['submitted', 'under_review', 'completed', 'returned']);
    }

    public function canBeReturned()
    {
        return in_array($this->status, ['submitted', 'under_review']);
    }
}