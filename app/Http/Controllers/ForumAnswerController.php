<?php

namespace App\Http\Controllers;

use App\Models\ForumAnswer;
use App\Models\ForumQuestion;
use Illuminate\Http\Request;
use Mews\Purifier\Facades\Purifier;

class ForumAnswerController extends Controller
{
    public function create($id)
    {
        $question = ForumQuestion::findOrFail($id);
        return view('pages.forum.answers.create', compact('question'));
    }

    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'content' => 'required|string',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ], [
            'content.required' => 'Поле обязательно для заполнения',
            'image.image' => 'Файл должен быть изображением',
            'image.mimes' => 'Файл должен быть jpeg, png, jpg, gif или svg',
            'image.max' => 'Файл не должен превышать 2048 КБ'
        ]);

        $data['forum_question_id'] = $id;

        $data['user_id'] = auth()->user()->id;

        // Очистка HTML
        Purifier::clean($data['content']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('forum', 'public');
        }

        ForumAnswer::create($data);


        return redirect()->route('forum.show', $id)->with('success', 'Ответ добавлен!');
    }

    public function edit(string $id)
    {
        $category = ForumAnswer::findOrFail($id);
        return view('pages.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = ForumAnswer::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|min:3',
        ]);

        $category->update($data);

        return redirect()->route('categories.index');
    }

    public function delete(string $id)
    {
        $category = ForumAnswer::findOrFail($id);
        return view('pages.categories.delete', compact('category'));
    }

    public function destroy(string $id)
    {
        $answer = ForumAnswer::findOrFail($id);
        $answer->delete();
        return redirect()->route('');
    }
}
