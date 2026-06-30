<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Treatment extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['clinic_id','patient_id','doctor_id','appointment_id','treatment_plan_id','service_id','name','description','tooth_number','surface','price','discount','performed_at','status','notes'];
    protected $casts = ['performed_at' => 'date', 'price' => 'decimal:2', 'discount' => 'decimal:2'];
    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(User::class, 'doctor_id'); }
    public function service() { return $this->belongsTo(Service::class); }

    public function getTotalAttribute(): float {
        return $this->price - $this->discount;
    }
}
