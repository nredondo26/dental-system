<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Medication extends Model {
    use SoftDeletes;
    protected $fillable = ['clinic_id','name','generic_name','presentation','category','unit','unit_cost','notes','active'];
    protected $casts = ['active' => 'boolean', 'unit_cost' => 'decimal:2'];
    public function clinic() { return $this->belongsTo(Clinic::class); }
}
