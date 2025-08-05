<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceDay extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'date', 'total_hours'];

    public function sessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
