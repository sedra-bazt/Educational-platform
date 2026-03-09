<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    use HasFactory;
     protected $fillable = [
      'total_score',
      'quiz_id',
      'student_id',
      'graded_by'

    ];

    public function quiz(){
        return $this->belongsTo(Quiz::class);

    }

    public function student(){
        return $this->belongsTo(User::class,'student_id');

    }
    public function teacher() {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
