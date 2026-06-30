<?php namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Service extends Model {
    use HasFactory;
    protected $fillable = ['clinic_id','category','name','description','price','duration_minutes','color','active'];
    protected $casts = ['active' => 'boolean', 'price' => 'decimal:2'];
    public function clinic() { return $this->belongsTo(Clinic::class); }
}
