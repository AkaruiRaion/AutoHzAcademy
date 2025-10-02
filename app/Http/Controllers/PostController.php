<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mews\Purifier\Facades\Purifier;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::paginate(6);
        return view('pages.posts.index', compact('posts'));
    }

    public function showPosts(Request $request)
    {
        $query = Post::query();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->input('search') . '%');
        }
        $posts = $query->paginate(5)->appends(['search' => $request->input('search')]);
        return view('pages.posts.posts', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('pages.posts.show', compact('post'));
    }

    public function create()
    {
        return view('pages.posts.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'subtitle' => 'required|max:255',
            'publish_date' => 'required|date',
            'image' => 'required|image|max:2048',
            'content' => 'required'
        ]);

        // Очистка HTML
        Purifier::clean($data['content']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        Post::create($data);

        return redirect()->route('admin.posts')->with('success', 'Новость создана!');
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('pages.posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $data = $request->validate([
            'title' => 'required|max:255',
            'subtitle' => 'required|max:255',
            'publish_date' => 'required|date',
            'image' => 'image|max:2048',
            'content' => 'required'
        ]);

        // Очистка HTML
        Purifier::clean($data['content']);

        if ($request->hasFile('image')) {
            if ($post->image) {
                Storage::disk('public')->delete($post->image);
            }
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post->update($data);

        return redirect()->route('admin.posts')->with('success', 'Новость обновлена!');
    }

    public function delete($id)
    {
        $post = Post::findOrFail($id);
        return view('pages.posts.delete', compact('post'));
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        $post->delete();

        return redirect()->route('admin.posts')->with('success', 'Новость удалена!');
    }

}
