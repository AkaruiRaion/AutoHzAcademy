<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::paginate(5);
        return view('pages.categories.categories', compact('categories'));
    }

    public function create()
    {
        return view('pages.categories.create');

    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3',
        ]);

        Category::create($data);

        return redirect()->route('categories.index');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('pages.categories.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|min:3',
        ]);

        $category->update($data);

        return redirect()->route('categories.index');
    }

    public function delete(string $id)
    {
        $category = Category::findOrFail($id);
        return view('pages.categories.delete', compact('category'));
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->route('categories.index');
    }
}
