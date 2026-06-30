<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoiceResolution extends Model {
    use HasFactory;

    protected $fillable = [
        'clinic_id', 'prefix', 'start_number', 'end_number',
        'current_number', 'resolution_date', 'from_date', 'to_date',
        'technical_key', 'active',
    ];

    protected $casts = [
        'resolution_date' => 'date',
        'from_date' => 'date',
        'to_date' => 'date',
        'active' => 'boolean',
    ];

    public function clinic() { return $this->belongsTo(Clinic::class); }

    public function isAvailable(): bool
    {
        return $this->active
            && $this->current_number < $this->end_number
            && now()->between($this->from_date, $this->to_date);
    }

    public function nextNumber(): int
    {
        $this->increment('current_number');
        return $this->start_number + $this->current_number;
    }
}
