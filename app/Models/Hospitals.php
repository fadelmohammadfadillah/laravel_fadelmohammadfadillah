<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospitals extends Model
{
    use HasFactory;

    protected $table = 'hospitals';
    protected $primaryKey = 'id';
    protected $fillable = ['id', 'name', 'address', 'phone', 'email'];

    public function patient()
    {
        return $this->hasMany(Patients::class, 'id');
    }
}
