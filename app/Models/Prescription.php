<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Prescription extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['clinic_id','patient_id','doctor_id','appointment_id','prescribed_at','diagnosis','notes'];
    protected $casts = ['prescribed_at' => 'date'];
    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(User::class, 'doctor_id'); }
    public function items() { return $this->hasMany(PrescriptionItem::class); }
}

class PrescriptionItem extends Model {
    protected $table = 'prescription_items';
    protected $fillable = ['prescription_id','medication_id','medication','dosage','frequency','duration','instructions'];
    public function prescription() { return $this->belongsTo(Prescription::class); }
    public function medication() { return $this->belongsTo(Medication::class); }
}
