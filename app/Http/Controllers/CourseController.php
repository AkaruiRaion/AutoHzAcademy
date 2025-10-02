<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Raiting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{

    public function index(Request $request)
    {
        $categories = Category::all();
        $query = Course::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }
        $courses = $query->orderBy('created_at', 'desc')->paginate(12)->appends(['search' => $request->input('search'), 'category_id' => $request->input('category_id')]);

        return view('pages.courses.catalog', compact('courses', 'categories'));
    }

    public function mine(Request $request)
    {
        $categories = Category::all();

        // Используем отношение с возможностью фильтрации
        $query = auth()->user()->courses()->with('category');

        // Фильтрация
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        // Пагинация
        $courses = $query->paginate(12)
            ->appends($request->only(['search', 'category_id']));

        return view('pages.courses.mine', compact('courses', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('pages.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'about1' => 'required|string',
            'about2' => 'required|string',
            'about3' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|integer',
        ], [
            'name.required' => 'Поле обязательно для заполнения',
            'about1.required' => 'Поле обязательно для заполнения',
            'about2.required' => 'Поле обязательно для заполнения',
            'about3.required' => 'Поле обязательно для заполнения',
            'category_id.required' => 'Поле обязательно для заполнения',
            'image.required' => 'Поле обязательно для заполнения',
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Неверный формат изображения',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }

        $data['user_id'] = auth()->id();

        Course::create($data);

        return redirect()->route('admin')->with('success', 'Курс успешно создан!');
    }

    public function show($id)
    {
        $course = Course::find($id);
        $ratings = $course->ratings()->where('status', 'одобрен')->get();
        return view('pages.courses.courseInfo', compact('course', 'ratings'));
    }

    public function edit($id)
    {
        $course = Course::find($id);
        $categories = Category::all();
        return view('pages.courses.edit', compact('course', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::find($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'about1' => 'required',
            'about2' => 'required',
            'about3' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'category_id' => 'required|integer',
        ], [
            'name.required' => 'Поле обязательно для заполнения',
            'about1.required' => 'Поле обязательно для заполнения',
            'about2.required' => 'Поле обязательно для заполнения',
            'about3.required' => 'Поле обязательно для заполнения',
            'category_id.required' => 'Поле "Категория" обязательно для заполнения',
            'image.image' => 'Файл должен должно быть изображением',
            'image.mimes' => 'Неверный формат изображения',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
        ]);

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $course->update($data);

        return redirect()->route('admin');
    }

    public function delete($id)
    {
        $course = Course::find($id);
        return view('pages.courses.delete', compact('course'));
    }

    public function destroy($id)
    {
        $course = Course::find($id);
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        $course->delete();

        return redirect()->route('admin');
    }

    public function learn($id)
    {
        $course = Course::find($id);
        $progress = $course->progressForUser(auth()->id());
        return view('pages.courses.learn', compact('course', 'progress'));
    }


}
