<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'game_id',
        'score',
        'time_spent',
        'completed_at',
        'answers',
    ];

    protected $casts = [
        'answers' => 'array',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the student that owns the result
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the game that owns the result
     */
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
