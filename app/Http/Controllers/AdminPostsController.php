<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Post;

class AdminPostsController extends Controller
{
    public function index()
    {
       $posts = Post::orderBy('created_at', 'DESC')->get();
       return view('admin.posts.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.posts.create');
    }

    public function store(Request $request)
    {
        Post::create([
            'title'      => $request->input('title'),
            'content'    => $request->input('content'),
            'is_feature' => $request->input('is_feature', 0),     
        ]);

        return redirect()->route('admin.posts.index');
    }

    public function edit($id)
    {
        $post = Post::find($id);
        return view('admin.posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::find($id);

        $post->title      = $request->input('title');
        $post->content    = $request->input('content');
        $post->is_feature = $request->input('is_feature', 0);

        $post->save();

        return redirect()->route('admin.posts.index');
    }

    public function destroy($id)
    {
        //
    }
}
