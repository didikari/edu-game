<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'classroom_id',
        'user_id',
        'question_text',
        'question_type',
        'difficulty',
        'options',
        'answer',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    /**
     * Get the material that owns the question
     */
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    /**
     * Get the classroom that owns the question
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the user that created the question
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the games that contain this question
     */
    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_questions');
    }
}
