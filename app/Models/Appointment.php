<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointment extends Model {
    use HasFactory, SoftDeletes;

    const STATUS_SCHEDULED = 'scheduled';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_IN_PROGRESS = 'in_progress';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_NO_SHOW = 'no_show';

    protected $fillable = ['clinic_id','patient_id','doctor_id','start_at','end_at','title','notes','status','reason','color'];
    protected $casts = ['start_at' => 'datetime', 'end_at' => 'datetime'];
    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(User::class, 'doctor_id'); }
    public function clinic() { return $this->belongsTo(Clinic::class); }
    public function treatments() { return $this->hasMany(Treatment::class); }
}
