<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManagerialSkill extends Model
{
    use HasFactory;

    protected $fillable = [
        'appraisal_id',
        'skill', // skill name (Excel format)
        'competency', // legacy field
        'description', // skill description
        'self_assessment', // self assessment text
        'assessment_of_performance', // legacy field
        'weightage', // percentage 0-100
        'weight', // legacy weight field
        'self_rating', // 1-5 scale (self rating)
        'rating', // legacy self rating field
        'manager_rating', // manager's rating
    ];

    protected $casts = [
        'weightage' => 'decimal:2',
        'weight' => 'decimal:2',
        'self_rating' => 'integer',
        'rating' => 'integer',
        'manager_rating' => 'integer',
    ];

    // Custom mutators to handle empty strings
    public function setWeightageAttribute($value)
    {
        $this->attributes['weightage'] = ($value === '' || $value === null) ? null : $value;
    }

    public function setWeightAttribute($value)
    {
        $this->attributes['weight'] = ($value === '' || $value === null) ? null : $value;
    }

    public function setSelfRatingAttribute($value)
    {
        $this->attributes['self_rating'] = ($value === '' || $value === null) ? null : $value;
    }

    public function setRatingAttribute($value)
    {
        $this->attributes['rating'] = ($value === '' || $value === null) ? null : $value;
    }

    public function appraisal()
    {
        return $this->belongsTo(Appraisal::class);
    }

    // Validation rules for Excel format
    public static function validationRules()
    {
        return [
            'skill' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'self_assessment' => 'required|string|max:1000',
            'weightage' => 'required|numeric|min:0|max:100',
            'self_rating' => 'required|integer|min:1|max:5',
        ];
    }

    // Calculate weighted score based on self rating
    public function getWeightedSelfScoreAttribute()
    {
        $rating = $this->self_rating ?? $this->rating ?? 0;
        if (!$rating || !$this->weightage) {
            return 0;
        }
        return ($rating * $this->weightage) / 100;
    }

    // Calculate weighted score based on manager rating
    public function getWeightedManagerScoreAttribute()
    {
        if (!$this->manager_rating || !$this->weightage) {
            return 0;
        }
        return ($this->manager_rating * $this->weightage) / 100;
    }

    // Get the effective skill name (prefer new field over legacy)
    public function getEffectiveSkillAttribute()
    {
        return $this->skill ?? $this->competency ?? '';
    }

    // Get the effective self assessment (prefer new field over legacy)
    public function getEffectiveAssessmentAttribute()
    {
        return $this->self_assessment ?? $this->assessment_of_performance ?? '';
    }

    // Get the final rating (manager rating if available, otherwise self rating)
    public function getFinalRatingAttribute()
    {
        return $this->manager_rating ?? $this->self_rating ?? $this->rating ?? 0;
    }
}