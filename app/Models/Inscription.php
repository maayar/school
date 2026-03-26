<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $table = 'student_modules';

    public function getMentionAttribute()
    {
        if ($this->note >= 16) return 'Excellent';
        if ($this->note >= 14) return 'Very Good';
        if ($this->note >= 12) return 'Good';
        if ($this->note >= 10) return 'Pass';
        return 'Fail';
    }
}
