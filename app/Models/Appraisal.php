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
        'promotion_recommendation' => 'boolean',
        'performance_improvement_plan' => 'boolean',
        'recommend_for_promotion' => 'boolean',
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
}