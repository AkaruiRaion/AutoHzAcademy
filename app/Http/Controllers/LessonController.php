<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\LessonImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Mews\Purifier\Facades\Purifier;

class LessonController extends Controller
{
    public function index($id)
    {
        $course = Course::findOrFail($id);
        $lessons = Lesson::where('course_id', $id)->orderBy('order')->get();
        return view('pages.lessons.index', compact('lessons', 'course'));
    }

    public function create($id)
    {
        $course = Course::findOrFail($id);
        return view('pages.lessons.create', compact('course'));
    }

    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'required|string|min:3',
            'content' => 'required',
            'image*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ], [
            'name.required' => 'Название темы обязательно',
            'description.required' => 'Описание темы обязательно',
            'content.required' => 'Содержимое темы обязательно',
            'image.image' => 'Изображениея должны быть изображением',
            'image.mimes' => 'Изображения должны быть jpeg, png, jpg, gif или svg',
            'image.max' => 'Размер изображения не должен превышать 2048 КБ'
        ]);

        $data['course_id'] = $id;

        // Очистка HTML
        Purifier::clean($data['content']);

        $lesson = Lesson::create($data);
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $url = $image->store('lessons', 'public');
                LessonImage::create([
                    'url' => $url,
                    'lesson_id' => $lesson->id,
                ]);
            }
        }

        return redirect()->route('lessons.index', $id)->with('success', 'Урок успешно добавлен!');
    }

    public function edit(string $id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('pages.lessons.edit', compact('lesson'));
    }

    public function update(Request $request, $id)
    {
        $lesson = Lesson::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|min:3',
            'description' => 'required|string|min:3',
            'content' => 'required',
            'image*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ], [
            'name.required' => 'Название темы обязательно',
            'description.required' => 'Описание темы обязательно',
            'content.required' => 'Содержимое темы обязательно',
            'image.image' => 'Изображениея должны быть изображением',
            'image.mimes' => 'Изображения должны быть jpeg, png, jpg, gif или svg',
            'image.max' => 'Размер изображения не должен превышать 2048 КБ'
        ]);

        // Очистка HTML
        Purifier::clean($data['content']);

        if ($request->hasFile('image')) {
            if ($lesson->images) {
                foreach ($lesson->images as $image) {
                    Storage::disk('public')->delete($image->url);
                    $image->delete();
                }
            }
            foreach ($request->file('image') as $image) {
                $url = $image->store('products', 'public');
                LessonImage::create([
                    'url' => $url,
                    'brone_id' => $lesson->id,
                ]);
            }
        }

        $lesson->update($data);

        return redirect()->route('lessons.index', $lesson->course_id)->with('success', 'Урок обновлен!');
    }

    public function delete(string $id)
    {
        $lesson = Lesson::findOrFail($id);
        return view('pages.lessons.delete', compact('lesson'));
    }

    public function destroy(string $id)
    {
        $lesson = Lesson::findOrFail($id);
        if ($lesson->images) {
            foreach ($lesson->images as $image) {
                Storage::disk('public')->delete($image->url);
                $image->delete();
            }
        }
        $lesson->delete();
        return redirect()->route('lessons.index', $lesson->course_id)->with('success', 'Урок удален!');
    }

    public function moveUp(Lesson $lesson)
    {
        DB::transaction(function () use ($lesson) {
            $previousLesson = Lesson::where('course_id', $lesson->course_id)
                ->where('order', $lesson->order - 1)
                ->first();

            if ($previousLesson) {
                $lesson->decrement('order');
                $previousLesson->increment('order');
            }
        });

        return redirect()->back()->with('success', 'Порядковый номер урока повышен!');
    }

    public function moveDown(Lesson $lesson)
    {
        DB::transaction(function () use ($lesson) {
            $nextLesson = Lesson::where('course_id', $lesson->course_id)
                ->where('order', $lesson->order + 1)
                ->first();

            if ($nextLesson) {
                $lesson->increment('order');
                $nextLesson->decrement('order');
            }
        });

        return redirect()->back()->with('success', 'Порядковый номер урока понижен!');
    }

    public function complete(Lesson $lesson)
    {
        $user = auth()->user();

        // Отмечаем урок как завершенный
        $user->lessons()->syncWithoutDetaching([
            $lesson->id => [
                'completed' => true,
                'completed_at' => now()
            ]
        ]);

        return redirect()->back()
            ->with('success', 'Урок отмечен как завершенный!')
            ->withFragment('#lesson-' . $lesson->id);
    }
}
