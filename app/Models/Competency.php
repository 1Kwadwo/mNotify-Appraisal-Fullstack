<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Competency extends Model
{
    protected $fillable = [
        'appraisal_id',
        'name', // legacy field
        'competency_name', // new Excel format field
        'description',
        'assessment_of_performance', // self assessment text
        'self_assessment', // alias for assessment_of_performance
        'weightage', // percentage 0-100
        'rating', // 1-5 scale (self rating)
        'self_rating', // alias for rating
        'manager_rating', // manager's rating
        'ceo_rating', // 1-5 scale (CEO rating)
        'weight', // legacy field
        'score',
        'max_score',
    ];

    protected $casts = [
        'weightage' => 'decimal:2',
        'rating' => 'integer',
        'manager_rating' => 'integer',
        'ceo_rating' => 'integer',
        'weight' => 'decimal:2',
        'score' => 'decimal:2',
        'max_score' => 'decimal:2',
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
            'competency_name' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'assessment_of_performance' => 'required|string|max:1000',
            'weightage' => 'required|numeric|min:0|max:100',
            'rating' => 'required|integer|min:1|max:5',
        ];
    }

    // Calculate weighted score based on self rating
    public function getWeightedSelfScoreAttribute()
    {
        if (!$this->rating || !$this->weightage) {
            return 0;
        }
        return ($this->rating * $this->weightage) / 100;
    }

    // Calculate weighted score based on manager rating
    public function getWeightedManagerScoreAttribute()
    {
        if (!$this->manager_rating || !$this->weightage) {
            return 0;
        }
        return ($this->manager_rating * $this->weightage) / 100;
    }

    // Get the effective competency name (prefer new field over legacy)
    public function getEffectiveNameAttribute()
    {
        return $this->competency_name ?? $this->name ?? '';
    }

    // Get the final rating (manager rating if available, otherwise self rating)
    public function getFinalRatingAttribute()
    {
        return $this->manager_rating ?? $this->rating ?? 0;
    }
}
