<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['title', 'code', 'credits', 'description'];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_modules')
                    ->withPivot('note', 'date_inscription')
                    ->withTimestamps();
    }
}
