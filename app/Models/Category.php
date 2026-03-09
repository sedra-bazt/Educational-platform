<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'categorys';

    protected $fillable = [
        'name'
    ];

    public $timestamps = false;

    protected static function booted()
    {
        static::creating(function ($m) {
            $m->created_at = now()->toDateString();   // YYYY-MM-DD
            $m->updated_at = now()->toDateString();
        });

        static::updating(function ($m) {
            $m->updated_at = now()->toDateString();
        });
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
