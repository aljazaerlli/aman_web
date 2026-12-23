<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'patient_id',
        'expert_id',
        'booking_id',
        'payment_id',
        'amount',
        'payment_date',
        'payment_status',
    ];

    // Define relationships if needed
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function expert()
    {
        return $this->belongsTo(Expert::class);
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
  
}
