<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'goal_template_id',
        'user_id',
        'status',
        'hr_status',
        'submitted_at',
        'hr_comments',
        'hr_reviewed_at',
        'hr_reviewed_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'hr_reviewed_at' => 'datetime',
    ];

    public function goalTemplate()
    {
        return $this->belongsTo(GoalTemplate::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function goalItems()
    {
        return $this->hasMany(GoalItem::class);
    }

    public function hrReviewer()
    {
        return $this->belongsTo(User::class, 'hr_reviewed_by');
    }

    public function getTotalWeightageAttribute()
    {
        return $this->goalItems->sum('weightage');
    }

    public function isComplete()
    {
        return $this->goalItems->count() > 0 && $this->totalWeightage == 100;
    }
}