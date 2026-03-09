<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;
     protected $fillable = [
        'question_text',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'score',
        'quiz_id'
    ];

    public function quiz(){
        return $this->belongsTo(Quiz::class);
    }
     public function students(){
        return $this->belongsToMany(User::class,'student_answers','question_id','student_id')
                ->withPivot('answer_text', 'is_correct', 'score')
                ->withTimestamps();
    }

    public function getquestionbyquiz($id){
        $quiz=Quiz::find($id);
        if (!$quiz) {
            return response()->json(['message' => 'quiz not found'], 404);
        }
        return response()->json($quiz->questions);
    }

}
