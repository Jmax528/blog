<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Route;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
//        $posts = Post::query()
//            ->select('id', 'title', 'intro', 'published_at', 'updated_at', 'media',)
//            ->where('user_id', auth()->id())
//            ->where('published_at', '<=', now())
//            ->paginate(2);
//        $posts = Post::query()->paginate(1);
        $posts = Post::all();
        return view('admin.blogs.index', [
            'posts' => $posts,
//            'posts' => Post::with('user')->get(),
            ]);
    }
    public function home()
    {
        $posts = Post::query()->paginate(3);
        return view('index', [
            'posts' => $posts,
        ]);
    }

    public function test()
    {
        $posts = Post::all();
        return view('test', [
            'posts' => $posts
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $post = new Post();
        return view('admin.blogs.create', [
            'post' => $post
        ]);
    }




    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'intro' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'body' => 'required',
            'media' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'user_id' => 'required|exists:users,id',
        ]);


        $validated['user_id'] = auth()->id();


        if ($request->hasFile('media')) {
            $request->validate([
                'media' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            ]);
            $validated['media'] = $request->file('media')->store('media', 'public');
        }

        Post::create($validated);


        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Post created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $blog)
    {
        return view('admin.blogs.edit', [
            'post' => $blog
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $blog)
    {
        $validated = $request->validate([
            'title' => 'required|min:3|max:255',
            'intro' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'body' => 'required',
            'media' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
        ]);


//        upload a media file
        if ($request->hasFile('media')) {
            $request->validate([
                'media' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            ]);
            $media = $blog->media;
            if ($media) {
                Storage::disk("public")->delete($media);
            }
            $validated['media'] = $request->file('media')->store('media', 'public');
        }

        $blog->update($validated);


        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Post updated successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $blog)
    {
        $blog->delete();
        return redirect()
            ->route('admin.blogs.index')
            ->with('success', 'Post deleted successfully');
    }


}
