<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appointments extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id',
        'client_id',
        'professional_id',
        'date',
        'start_time',
        'end_time',
        'status'
    ];
}
