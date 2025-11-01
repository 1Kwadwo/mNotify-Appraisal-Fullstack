<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use App\Models\Appraisal;

class KPI extends Model
{
    protected $table = 'k_p_i_s';

    protected $fillable = [
        'appraisal_id',
        'name',
        'description',
        'objective',
        'key_results',
        'assessment_of_performance',
        'weight', // percentage 0-100 (legacy)
        'weightage', // percentage 0-100 (new Excel format)
        'rating', // 1-5 scale (self rating)
        'manager_rating', // 1-5 scale (manager rating)
        'ceo_rating', // 1-5 scale (CEO rating)
        'score',
        'max_score',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'weightage' => 'decimal:2',
        'score' => 'decimal:2',
        'max_score' => 'decimal:2',
        'rating' => 'integer',
        'manager_rating' => 'integer',
        'ceo_rating' => 'integer',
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
            'objective' => 'required|string|max:500',
            'key_results' => 'required|string|max:1000',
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

    // Get the effective weightage (prefer new weightage over legacy weight)
    public function getEffectiveWeightageAttribute()
    {
        return $this->weightage ?? $this->weight ?? 0;
    }

    // Get the final rating (manager rating if available, otherwise self rating)
    public function getFinalRatingAttribute()
    {
        return $this->manager_rating ?? $this->rating ?? 0;
    }
}
