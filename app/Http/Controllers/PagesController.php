<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Post;
use Illuminate\Http\Request;

class PagesController extends Controller
{

    public function home()
    {
        $courses = Course::orderBy('created_at', 'desc')->limit(8)->get();
        $posts = Post::orderBy('publish_date', 'desc')->limit(3)->get();
        return view('pages.home', compact('courses', 'posts'));
    }

}
