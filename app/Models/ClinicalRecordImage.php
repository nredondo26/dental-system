<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicalRecordImage extends Model
{
    protected $table = 'clinical_images';

    protected $fillable = [
        'clinical_record_id', 'type', 'path', 'description', 'taken_at',
    ];

    protected $casts = [
        'taken_at' => 'datetime',
    ];

    public function clinicalRecord()
    {
        return $this->belongsTo(ClinicalRecord::class);
    }
}
