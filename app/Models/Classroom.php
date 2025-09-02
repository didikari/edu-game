<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'level',
        'school_name',
    ];

    /**
     * Get the materials for this classroom
     */
    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    /**
     * Get the questions for this classroom
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Get the games for this classroom
     */
    public function games()
    {
        return $this->hasMany(Game::class);
    }

    /**
     * Get the students in this classroom
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
