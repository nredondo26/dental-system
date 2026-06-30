<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClinicalRecordResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'has_allergies' => $this->has_allergies,
            'allergies_detail' => $this->allergies_detail,
            'under_medical_treatment' => $this->under_medical_treatment,
            'takes_medications' => $this->takes_medications,
            'medications_detail' => $this->medications_detail,
            'has_hypertension' => $this->has_hypertension,
            'has_diabetes' => $this->has_diabetes,
            'has_heart_disease' => $this->has_heart_disease,
            'has_coagulopathy' => $this->has_coagulopathy,
            'has_hepatitis' => $this->has_hepatitis,
            'has_hiv' => $this->has_hiv,
            'is_pregnant' => $this->is_pregnant,
            'is_smoker' => $this->is_smoker,
            'is_alcoholic' => $this->is_alcoholic,
            'other_conditions' => $this->other_conditions,
            'chief_complaint' => $this->chief_complaint,
            'extraoral_exam' => $this->extraoral_exam,
            'intraoral_exam' => $this->intraoral_exam,
            'odontogram' => $this->whenLoaded('odontogram', fn() => $this->odontogram->map(fn($o) => [
                'tooth_number' => $o->tooth_number,
                'condition' => $o->condition,
                'treatment' => $o->treatment,
                'surfaces' => $o->surfaces,
                'notes' => $o->notes,
            ])),
            'images' => $this->whenLoaded('images', fn() => $this->images->map(fn($img) => [
                'id' => $img->id,
                'type' => $img->type,
                'url' => asset('storage/' . $img->path),
                'description' => $img->description,
                'taken_at' => $img->taken_at?->format('Y-m-d'),
            ])),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
