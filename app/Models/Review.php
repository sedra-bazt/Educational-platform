<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
      'comment',
      'rating',
      'course_id',
      'student_id'


    ];
    use HasFactory;

    public function course(){
        return $this->belongsTo(Course::class);
    }
     public function Student(){
        return $this->belongsTo(User::class);
    }
}
