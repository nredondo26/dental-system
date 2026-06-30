<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TreatmentPlan extends Model {
    use HasFactory, SoftDeletes;
    protected $fillable = ['clinic_id','patient_id','doctor_id','title','description','start_date','end_date','status','total'];
    protected $casts = ['start_date' => 'date', 'end_date' => 'date'];
    public function patient() { return $this->belongsTo(Patient::class); }
    public function doctor() { return $this->belongsTo(User::class, 'doctor_id'); }
    public function treatments() { return $this->hasMany(Treatment::class); }
}
