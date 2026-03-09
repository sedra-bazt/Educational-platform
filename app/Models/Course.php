<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'descreption',
        'price',
        'level',
        'status',
        'category_id',
        'instructor_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
    public function enrollments()
    {

    return $this->belongsToMany(User::class, 'enrollments', 'course_id', 'student_id');
    }
    public function modules()
    {
        return $this->hasMany(Module::class);
    }
    public function assignments()
    {
        return $this->hasMany(Assignment::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function reviewStudent()
    {
        return $this->belongsToMany(User::class,'reviews','course_id','student_id')
                ->withPivot('rating', 'comment')
                ->withTimestamps();
    }

}
