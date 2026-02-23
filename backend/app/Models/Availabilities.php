<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Availabilities extends Model
{
    use HasFactory;

    protected $fillable = ['professional_id', 'day_of_week', 'start_time', 'end_time'];

    
}
