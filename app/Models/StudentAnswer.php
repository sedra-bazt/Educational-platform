<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentAnswer extends Model
{
    use HasFactory;
     protected $fillable = [
      'answer_text',
      'is_correct',
      'score',
      'question_id',
      'student_id',

    ];

    public function question(){
        return $this->belongsTo(Question::class);
    }

     public function student(){
        return $this->belongsTo(User::class,'student_id');
    }
}
