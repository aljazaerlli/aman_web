<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Expert;

class Appointment extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function expert(){
        return $this->belongsTo(Expert::class,'expert_id','id'); // change it to be applied to expert table instead of admin 
    }
    public function times(){
    	return $this->hasMany(Time::class);
    }
}
