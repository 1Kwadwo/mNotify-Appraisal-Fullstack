<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AppraisalTemplate extends Model
{
    use HasFactory;

    // Columns that can be mass-assigned
    protected $fillable = [
        'name',
        'period',
        'kpi_weight',
        'competency_weight',
        'is_active',
    ];

    // Casts for proper data types
    protected $casts = [
        'kpi_weight' => 'decimal:2',
        'competency_weight' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Optional: define relationship to appraisals
    public function appraisals()
    {
        return $this->hasMany(Appraisal::class, 'template_id');
    }
}