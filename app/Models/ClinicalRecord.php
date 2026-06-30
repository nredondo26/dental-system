<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClinicalRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'clinic_id',
        'has_allergies', 'allergies_detail', 'under_medical_treatment',
        'medical_treatment_detail', 'takes_medications', 'medications_detail',
        'has_hypertension', 'has_diabetes', 'has_heart_disease', 'has_coagulopathy',
        'has_hepatitis', 'has_hiv', 'is_pregnant', 'is_smoker', 'is_alcoholic',
        'other_conditions', 'dental_history', 'had_dental_surgery', 'had_orthodontics',
        'grinds_teeth', 'chief_complaint', 'extraoral_exam', 'intraoral_exam',
        'gum_condition', 'tongue_condition',
    ];

    protected $casts = [
        'has_allergies' => 'boolean', 'under_medical_treatment' => 'boolean',
        'takes_medications' => 'boolean', 'has_hypertension' => 'boolean',
        'has_diabetes' => 'boolean', 'has_heart_disease' => 'boolean',
        'has_coagulopathy' => 'boolean', 'has_hepatitis' => 'boolean',
        'has_hiv' => 'boolean', 'is_pregnant' => 'boolean',
        'is_smoker' => 'boolean', 'is_alcoholic' => 'boolean',
        'had_dental_surgery' => 'boolean', 'had_orthodontics' => 'boolean',
        'grinds_teeth' => 'boolean',
    ];

    public function patient() { return $this->belongsTo(Patient::class); }
    public function odontogram() { return $this->hasMany(Odontogram::class); }
    public function images() { return $this->hasMany(ClinicalRecordImage::class); }
}
