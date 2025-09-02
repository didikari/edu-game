<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'content_type',
        'content_url',
        'subject',
        'classroom_id',
        'user_id',
    ];

    /**
     * Get the classroom that owns the material
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the user that created the material
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the questions for this material
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
