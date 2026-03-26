<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    //
    use HasFactory; 
    protected $fillable = ["firstName", "lastName", "age", "school_id", "sector_id", "email", "numero_student", "created_at", "img_field"];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }
    public function modules()
    {
        return $this->belongsToMany(Module::class, 'student_modules')
                    ->using(Inscription::class)  
                    ->withPivot('note', 'date_inscription')
                    ->withTimestamps();
    }
}
