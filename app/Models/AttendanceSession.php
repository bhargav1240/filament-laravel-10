<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    use HasFactory;

    protected $fillable = ['attendance_day_id', 'check_in_time', 'check_out_time', 'duration'];

    public function day()
    {
        return $this->belongsTo(AttendanceDay::class, 'attendance_day_id');
    }
}
