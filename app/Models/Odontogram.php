<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Odontogram extends Model
{
    protected $table = 'odontogram';

    protected $fillable = [
        'clinical_record_id', 'tooth_number', 'surfaces', 'condition', 'treatment', 'notes',
    ];

    protected $casts = [
        'surfaces' => 'array',
    ];

    public function clinicalRecord()
    {
        return $this->belongsTo(ClinicalRecord::class);
    }
}
