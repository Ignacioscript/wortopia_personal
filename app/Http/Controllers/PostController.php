<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::all();
        return view('posts.index')->with('posts', $posts);
    }

    public function show(Post $post): View
    {
        return view('posts.show')->with('post', $post);
    }

    public function create()
    {
        return view('posts.create');
    }
}
