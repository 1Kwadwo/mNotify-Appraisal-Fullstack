<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GoalItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_goal_id',
        'title',
        'description',
        'success_criteria',
        'priority',
        'target_date',
        'category',
        'weightage',
        'achievement_status',
        'achievement_percentage',
        'achievement_comments',
        'self_rating',
        'achievement_evidence',
    ];

    protected $casts = [
        'target_date' => 'date',
        'weightage' => 'decimal:2',
    ];

    public function employeeGoal()
    {
        return $this->belongsTo(EmployeeGoal::class);
    }
}