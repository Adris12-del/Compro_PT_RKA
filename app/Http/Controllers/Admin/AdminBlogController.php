<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class AdminBlogController extends Controller
{

    public function index(Request $request)
    {
        $query = BlogPost::with('author');

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('isi', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        if ($request->filled('sort')) {
            if ($request->sort === 'latest') {
                $query->orderBy('created_at', 'desc');
            } elseif ($request->sort === 'oldest') {
                $query->orderBy('created_at', 'asc');
            } elseif ($request->sort === 'popular') {
                $query->orderBy('views_count', 'desc');
            }
        } else {
            $query->orderBy('created_at', 'desc'); // default: terbaru
        }

        $posts = $query->paginate(10);

        return view('admin.blog.index', compact('posts'));
    }

    public function create()
    {
        return view('admin.blog.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        BlogPost::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'excerpt' => Str::limit(strip_tags($request->isi), 150),
            'isi' => $request->isi,
            'thumbnail' => $thumbnailPath,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil dibuat!');
    }

    public function show($id)
    {
        $post = BlogPost::with(['author', 'comments'])->findOrFail($id);
        return view('admin.blog.show', compact('post'));
    }

    public function edit($id)
    {
        $post = BlogPost::findOrFail($id);
        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, BlogPost $blog)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['judul', 'isi']);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $blog->update($data);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Artikel berhasil dihapus!');
    }
}
