<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'game_type',
        'classroom_id',
        'user_id',
        'status',
        'time_limit',
        'max_participants',
    ];

    /**
     * Get the classroom that owns the game
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the user that created the game
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the questions for this game
     */
    public function questions()
    {
        return $this->belongsToMany(Question::class, 'game_questions');
    }

    /**
     * Get the results for this game
     */
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the display name for game type
     */
    public function getGameTypeDisplayNameAttribute()
    {
        return match($this->game_type) {
            'flash_card' => 'Flash Card',
            'memory_match' => 'Memory Match',
            'word_scramble' => 'Word Scramble',
            'quiz_race' => 'Quiz Race',
            default => ucfirst(str_replace('_', ' ', $this->game_type))
        };
    }

    /**
     * Get the icon for game type
     */
    public function getGameTypeIconAttribute()
    {
        return match($this->game_type) {
            'flash_card' => 'fas fa-bolt',
            'memory_match' => 'fas fa-puzzle-piece',
            'word_scramble' => 'fas fa-random',
            'quiz_race' => 'fas fa-trophy',
            default => 'fas fa-gamepad'
        };
    }

    /**
     * Get the color class for game type
     */
    public function getGameTypeColorAttribute()
    {
        return match($this->game_type) {
            'flash_card' => 'bg-yellow-100 text-yellow-600',
            'memory_match' => 'bg-blue-100 text-blue-600',
            'word_scramble' => 'bg-green-100 text-green-600',
            'quiz_race' => 'bg-red-100 text-red-600',
            default => 'bg-gray-100 text-gray-600'
        };
    }
}
