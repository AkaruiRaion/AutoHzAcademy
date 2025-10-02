<?php

namespace App\Http\Controllers;

use App\Models\ForumQuestion;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mews\Purifier\Facades\Purifier;

class ForumQuestionController extends Controller
{
    public function index(Request $request)
    {
        $topics = Topic::all();
        $query = ForumQuestion::query();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }
        if ($request->filled('topic_id')) {
            $query->where('topic_id', $request->input('topic_id'));
        }
        $questions = $query->orderBy('created_at', 'desc')->paginate(10)->appends(['search' => $request->input('search'), 'topic_id' => $request->input('topic_id')]);
        return view('pages.forum.forum', compact('questions', 'topics'));
    }

    public function create()
    {
        $topics = Topic::all();
        return view('pages.forum.create', compact('topics'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'image' => 'image|max:2048',
            'content' => 'required',
            'topic_id' => 'required|exists:topics,id'
        ], [
            'title.required' => 'Поле обязательно для заполнения',
            'content.required' => 'Поле обязательно для заполнения',
            'image.image' => 'Поле должно быть изображением',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
            'topic_id.required' => 'Поле обязательно для заполнения',
            'topic_id.exists' => 'Такой темы не существует'
        ]);

        // Очистка HTML
        Purifier::clean($data['content']);

        $data['user_id'] = auth()->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('forum', 'public');
        }

        ForumQuestion::create($data);

        return redirect()->route('forum.index')->with('success', 'Обсуждение создано!');

    }

    public function show($id)
    {
        $question = ForumQuestion::findOrFail($id);
        $answers = $question->answers()->paginate(5);
        return view('pages.forum.show', compact('question', 'answers'));
    }

    public function edit($id)
    {
        $question = ForumQuestion::findOrFail($id);
        $topics = Topic::all();
        return view('pages.forum.edit', compact('question', 'topics'));
    }

    public function update(Request $request, $id)
    {
        $question = ForumQuestion::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|max:255',
            'image' => 'image|max:2048',
            'content' => 'required'
        ], [
            'title.required' => 'Поле обязательно для заполнения',
            'image.image' => 'Поле должно быть изображением',
            'content.required' => 'Поле обязательно для заполнения',
            'image.max' => 'Размер изображения не должен превышать 2 МБ',
        ]);

        // Очистка HTML
        Purifier::clean($data['content']);

        if ($request->hasFile('image')) {
            if ($question->image) {
                Storage::disk('public')->delete($question->image);
            }
            $data['image'] = $request->file('image')->store('forum', 'public');
        }

        $question = ForumQuestion::findOrFail($id);
        $question->update($data);

        return redirect()->route('forum.index')->with('success', 'Обсуждение обновлено');
    }



}
