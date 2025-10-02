<?php

namespace App\Http\Controllers;

use App\Models\Topic;
use Illuminate\Http\Request;

class TopicController extends Controller
{
    public function index(Request $request)
    {
        $topics = Topic::paginate(5);
        return view('pages.topics.topics', compact('topics'));
    }

    public function create()
    {
        return view('pages.topics.create');

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
        ]);

        Topic::create($data);

        return redirect()->route('topics.index');
    }

    public function edit(string $id)
    {
        $topic = Topic::findOrFail($id);
        return view('pages.topics.edit', compact('topic'));
    }

    public function update(Request $request, string $id)
    {
        $topic = Topic::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|min:3',
        ]);

        $topic->update($data);

        return redirect()->route('topics.index');
    }

    public function delete(string $id)
    {
        $topic = Topic::findOrFail($id);
        return view('pages.topics.delete', compact('topic'));
    }

    public function destroy(string $id)
    {
        $category = Topic::findOrFail($id);
        $category->delete();
        return redirect()->route('topics.index');
    }
}
