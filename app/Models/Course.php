<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $guarded = [];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('order');
    }
    public function ratings()
    {
        return $this->hasMany(Raiting::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function getRating()
    {

        if ($this->ratings()->where('status', 'одобрен')->count() == 0) {
            return 0;
        } else {
            return $this->ratings()->where('status', 'одобрен')->avg('rating');
        }
    }
    public function isRating()
    {

        $userId = auth()->id();

        // Проверка существующего отзыва
        if ($this->ratings()->where('user_id', $userId)->exists()) {
            return false;
        }

        // Проверка завершения всех уроков одним запросом
        $incompleteExists = $this->lessons()
            ->whereDoesntHave('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)
                    ->where('completed', true);
            })
            ->exists();

        return !$incompleteExists;
    }
    public function getLessonsCount()
    {
        return $this->lessons()->count();
    }

    public function getUsersCount()
    {
        $usersCount = Order::where('course_id', $this->id)->where('status', 'одобрен')->count();
        return $usersCount;
    }

    public function progressForUser($userId)
    {
        $totalLessons = $this->lessons->count();
        $completedLessons = $this->lessons()
            ->whereHas('users', function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('completed', true);
            })
            ->count();

        return $totalLessons ? round(($completedLessons / $totalLessons) * 100) : 0;
    }

}
