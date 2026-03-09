<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject; // << مهم جداً
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // =========================
    // دوال JWTSubject المطلوبة
    // =========================
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // علاقات
    public function courses()
    {
        return $this->hasMany(Course::class, 'instructor_id');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'user_id');
    }
    public function viewedLessons()
{
    return $this->belongsToMany(Lesson::class, 'student_lessons')
                ->withPivot('is_viewed')
                ->withTimestamps();
}
public function submissions()
{
    return $this->hasMany(Submission::class, 'student_id');
}
public function questions(){
    return $this->belongsToMany(Question::class,'student_answers','question_id','student_id')
            ->withPivot('answer_text', 'is_correct', 'score')
            ->withTimestamps();
}
}
