<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $guarded =[];

    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }
     public function patient()
    {
        return $this->belongsTo(Patient::class,'patient_id');
    }
}
