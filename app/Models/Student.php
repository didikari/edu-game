<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'school_name',
        'classroom_id',
    ];

    /**
     * Get the classroom that the student belongs to
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the results for this student
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}
