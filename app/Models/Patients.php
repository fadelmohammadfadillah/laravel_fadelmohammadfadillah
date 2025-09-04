<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patients extends Model
{
    use HasFactory;

    protected $table = 'patients';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'name', 'address', 'phone', 'hospital_id', 'created_at', 'updated_at'];

    public function hospitals()
    {
        return $this->belongsTo(Hospitals::class, 'hospital_id');
    }
}
