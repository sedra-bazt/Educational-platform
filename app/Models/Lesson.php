<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'content_type',
        'content',
        'module_id',
        'order'
    ];
    public function studentsViewed()
    {
        return $this->belongsToMany(User::class, 'student_lessons', 'lesson_id', 'student_id')
                    ->withPivot('is_viewed')
                    ->withTimestamps();
    }

     public function module()
    {
        return $this->belongsTo(Module::class);
    }


}
