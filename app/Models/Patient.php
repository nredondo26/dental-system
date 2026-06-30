<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id', 'code', 'first_name', 'last_name', 'email', 'phone',
        'phone_emergency', 'emergency_contact', 'birth_date', 'gender',
        'blood_type', 'address', 'city', 'state', 'zip_code', 'country',
        'occupation', 'insurance_company', 'insurance_number', 'notes', 'photo', 'active',
        'document_type', 'document_number', 'dv', 'regime',
    ];

    public static function generateCode(int $clinicId): string
    {
        $last = static::where('clinic_id', $clinicId)->max('code');
        $num = $last ? (int) substr($last, -5) + 1 : 1;
        return 'PAC-' . str_pad($num, 5, '0', STR_PAD_LEFT);
    }

    protected $casts = [
        'birth_date' => 'date',
        'active' => 'boolean',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getAgeAttribute(): ?int
    {
        return $this->birth_date?->age;
    }

    public function clinic()
    {
        return $this->belongsTo(Clinic::class);
    }

    public function clinicalRecord()
    {
        return $this->hasOne(ClinicalRecord::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function treatments()
    {
        return $this->hasMany(Treatment::class);
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class);
    }

    public function treatmentPlans()
    {
        return $this->hasMany(TreatmentPlan::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}
