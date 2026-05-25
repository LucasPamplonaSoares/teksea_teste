<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdmBlogController extends Controller
{
    public function index()
    {
        $posts = Blog::latest()->get();
        return view('backend.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('backend.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'cover_image'  => 'nullable|image|mimes:jpg,jpeg,png',
            'published_at' => 'nullable|date',
        ]);

        $imagePath = $request->hasFile('cover_image')
            ? $request->file('cover_image')->store('blog', 'public')
            : null;

        Blog::create([
            'title'        => $request->title,
            'slug'         => Str::slug($request->title),
            'content'      => $request->content,
            'cover_image'  => $imagePath,
            'published_at' => $request->published_at,
            'user_id'      => auth()->id(),
        ]);

        return redirect()->route('blog.index')->with('success', 'Post criado com sucesso!');
    }

    public function edit(Blog $blog)
    {
        return view('backend.blog.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'cover_image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($blog->cover_image) {
                Storage::delete($blog->cover_image);
            }
            $blog->cover_image = $request->file('cover_image')->store('blog');
        }

        $blog->update([
            'title'        => $request->title,
            'slug'         => Str::slug($request->title),
            'content'      => $request->content,
            'published_at' => $request->published_at,
        ]);

        return redirect()->route('blog.index')->with('success', 'Post atualizado com sucesso!');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->cover_image) {
            Storage::delete($blog->cover_image);
        }
        $blog->delete();

        return redirect()->route('blog.index')->with('success', 'Post deletado com sucesso!');
    }
}
