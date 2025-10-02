<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected static function booted()
    {
        static::creating(function ($lesson) {
            // Автоматически устанавливаем порядок как следующий за последним уроком курса
            $lastOrder = static::where('course_id', $lesson->course_id)
                ->max('order');
            $lesson->order = $lastOrder + 1;
            $lesson->course->touch();
        });

        static::deleted(function ($deletedLesson) {
            // Перенумеруем уроки после удаления
            Lesson::where('course_id', $deletedLesson->course_id)
                ->where('order', '>', $deletedLesson->order)
                ->decrement('order');
        });

        static::saved(function ($lesson) {
            $lesson->course->touch();
        });

        static::deleted(function ($lesson) {
            $lesson->course->touch();
        });

    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function images()
    {
        return $this->hasMany(LessonImage::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('completed', 'completed_at');
    }

}
