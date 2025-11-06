<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TrainingNeed extends Model
{
    use HasFactory;

    protected $fillable = [
        'appraisal_id',
        // Excel format fields
        'skill_area',
        'current_level',
        'target_level',
        'priority',
        'deadline',
        'certificate_path',
        // Legacy fields
        'weaknesses_identified',
        'intervention_strategies',
    ];

    protected $casts = [
        'deadline' => 'date',
        'priority' => 'string',
    ];

    public function appraisal()
    {
        return $this->belongsTo(Appraisal::class);
    }

    // Validation rules for Excel format
    public static function validationRules()
    {
        return [
            'skill_area' => 'required|string|max:255',
            'current_level' => 'required|string|max:100',
            'target_level' => 'required|string|max:100',
            'priority' => 'required|in:High,Medium,Low',
            'deadline' => 'nullable|date|after:today',
        ];
    }

    // Priority levels with colors for display
    public static function priorityLevels()
    {
        return [
            'High' => ['color' => 'red', 'text' => 'High Priority'],
            'Medium' => ['color' => 'yellow', 'text' => 'Medium Priority'],
            'Low' => ['color' => 'green', 'text' => 'Low Priority'],
        ];
    }

    // Get priority display information
    public function getPriorityDisplayAttribute()
    {
        $levels = self::priorityLevels();
        return $levels[$this->priority] ?? ['color' => 'gray', 'text' => 'Unknown'];
    }

    // Accessor to ensure backward compatibility when loading data
    public function getSkillAreaAttribute($value)
    {
        return $value ?? $this->weaknesses_identified;
    }

    // Get effective skill area (prefer new field over legacy)
    public function getEffectiveSkillAreaAttribute()
    {
        return $this->skill_area ?? $this->weaknesses_identified ?? '';
    }

    // Check if this is a high priority training need
    public function getIsHighPriorityAttribute()
    {
        return $this->priority === 'High';
    }
}