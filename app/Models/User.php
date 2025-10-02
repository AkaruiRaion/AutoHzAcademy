<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fio',
        'email',
        'password',
        'image',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function hasCourse($id)
    {
        $order = $this->orders()->where('course_id', $id)->first();
        if (isset($order) && $order->status == 'одобрен') {
            return true;
        } else {
            return false;
        }
    }

    public function courses()
    {
        // Используем отношение через промежуточную таблицу
        return $this->belongsToMany(Course::class, 'orders')
            ->withPivot('status')
            ->wherePivot('status', 'одобрен')
            ->withTimestamps();
    }

    public function lessons()
    {
        return $this->belongsToMany(Lesson::class, 'lesson_user')
            ->withPivot('completed', 'completed_at')
            ->withTimestamps();
    }
    
    public function completedLessons()
    {
        return $this->belongsToMany(Lesson::class)
            ->withPivot('completed', 'completed_at')
            ->wherePivot('completed', true);
    }

    public function hasCompletedLesson($lessonId)
    {
        return $this->completedLessons()->where('lesson_id', $lessonId)->exists();
    }
}
