<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ElectronicInvoice extends Model {
    use HasFactory;

    protected $fillable = [
        'invoice_id', 'clinic_id', 'cufe', 'uuid_dian', 'status',
        'xml_sent', 'xml_response', 'error_message', 'attempts', 'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'attempts' => 'integer',
    ];

    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function clinic() { return $this->belongsTo(Clinic::class); }
}
