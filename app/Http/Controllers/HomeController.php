<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comments;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth')->except('index');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $posts = Post::all();
        $comments = Comments::latest()->take(5)->get();
        return view('index')->with(['posts' => $posts, 'comments' => $comments]);
    }

    public function home()
    {
        return view('home')->with('posts', Post::all());
    }
}
