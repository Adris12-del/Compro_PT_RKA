<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function list(Request $request)
    {
        $query = BlogPost::query();

        switch ($request->get('sort')) {
            case 'terlama':
                $query->orderBy('published_at', 'asc');
                break;
            case 'populer':
                $query->withCount('comments')->orderBy('comments_count', 'desc');
                break;
            default:
                $query->orderBy('published_at', 'desc');
        }

        $posts = $query->paginate(6);
        return view('sections.blog-list', compact('posts'));
    }

    public function index()
    {
        $posts = BlogPost::latest('published_at')->paginate(5);
        return view('sections.blog-index', compact('posts')); // ✅ ubah ke view user
    }

    public function show($slug)
    {
        $post = BlogPost::with(['author', 'comments.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Ambil artikel lain untuk sidebar "Berita Lainnya"
        $relatedPosts = BlogPost::where('id', '!=', $post->id)
            ->latest()
            ->take(4)
            ->get();

        return view('sections.blog-show', compact('post', 'relatedPosts'));
    }


    public function storeComment(Request $request, BlogPost $post)
    {
        $request->validate([
            'comment' => 'required|string|max:1000',
        ]);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'isi' => $request->comment,
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
