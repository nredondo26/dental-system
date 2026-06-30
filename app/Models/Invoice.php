<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Invoice extends Model {
    use HasFactory, SoftDeletes;

    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_PARTIAL = 'partial';
    const STATUS_CANCELLED = 'cancelled';

    protected $fillable = ['clinic_id','patient_id','invoice_number','issue_date','due_date','subtotal','tax_rate','tax_amount','discount','total','paid_amount','status','notes','resolution_id','document_type'];
    protected $casts = ['issue_date' => 'date', 'due_date' => 'date'];

    public static function generateNumber(int $clinicId): string
    {
        $last = static::where('clinic_id', $clinicId)->max('invoice_number');
        $num = $last ? (int) substr($last, -6) + 1 : 1;
        return 'INV-' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    public function patient() { return $this->belongsTo(Patient::class); }
    public function items() { return $this->hasMany(InvoiceItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function resolution() { return $this->belongsTo(InvoiceResolution::class); }
    public function electronicInvoice() { return $this->hasOne(ElectronicInvoice::class); }

    public function getBalanceAttribute(): float {
        return $this->total - $this->paid_amount;
    }

    public function scopeForClinic($q, $clinicId) { return $q->where('clinic_id', $clinicId); }
}

class InvoiceItem extends Model {
    protected $table = 'invoice_items';
    protected $fillable = ['invoice_id','service_id','description','quantity','unit_price','discount','total','tax_percentage','tax_amount','total_with_tax'];
    public function invoice() { return $this->belongsTo(Invoice::class); }
    public function service() { return $this->belongsTo(Service::class); }
}
