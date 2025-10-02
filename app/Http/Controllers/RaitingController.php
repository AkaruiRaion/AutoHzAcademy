<?php

namespace App\Http\Controllers;

use App\Models\Raiting;
use Illuminate\Http\Request;

class RaitingController extends Controller
{
    public function index(Request $request)
    {
        $ratings = Raiting::orderBy('created_at', 'desc')->paginate(5);
        return view('pages.admin.ratings', compact('ratings'));
    }

    public function create($id)
    {
        $course_id = intval($id);
        return view('pages.courses.raiting', compact('course_id'));
    }

    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'rating' => 'required|integer|between:1,5',
            'comment' => 'required|string|max:1000'
        ], [
            'rating.required' => 'Поставьте оценку',
            'rating.integer' => 'Оценка должна быть целым числом от 1 до 5',
            'rating.between' => 'Оценка должна быть от 1 до 5',
            'comment.required' => 'Напишите комментарий',
            'comment.max' => 'Комментарий должен быть не более 1000 символов'
        ]);

        $data['course_id'] = $id;
        $data['user_id'] = auth()->id();

        Raiting::create($data);

        return redirect()->route('profile')->with('success', 'Отзыв сохранен и отправлен на проверку!');
    }

    public function up($id)
    {
        $raiting = Raiting::find($id);
        $raiting->status = 'одобрен';
        $raiting->save();
        return redirect()->route('admin.ratings')->with('success', 'Отзыв опубликован!');
    }

    public function down($id)
    {
        $raiting = Raiting::find($id);
        $raiting->status = 'отклонен';
        $raiting->save();
        return redirect()->route('admin.ratings')->with('success', 'Отзыв отклонен');
    }
}
