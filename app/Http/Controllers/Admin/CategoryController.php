<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\ForumCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // Blog Categories
    public function index(Request $request)
    {
        if ($request->type === 'forum') {
            $categories = ForumCategory::orderBy('urutan')->paginate(15);
            return view('admin.categories.index', compact('categories'));
        }

        $categories = BlogCategory::orderBy('urutan')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(Request $request)
    {
        $type = $request->type ?? 'blog';
        return view('admin.categories.create', compact('type'));
    }

    public function store(Request $request)
    {
        $type = $request->input('type', 'blog');

        if ($type === 'forum') {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'deskripsi' => 'nullable|string',
                'icon' => 'nullable|string|max:50',
                'warna' => 'nullable|string|max:7',
                'urutan' => 'nullable|integer',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            ForumCategory::create($validated);
            return redirect()->route('admin.forum-categories.index')->with('success', 'Kategori forum berhasil dibuat!');
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:blog_categories',
            'slug' => 'nullable|string|max:100|unique:blog_categories',
            'deskripsi' => 'nullable|string',
            'warna' => 'nullable|string|max:7',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama']);
        }

        BlogCategory::create($validated);
        return redirect()->route('admin.blog-categories.index')->with('success', 'Kategori blog berhasil dibuat!');
    }

    public function edit($id, Request $request)
    {
        $type = $request->type ?? 'blog';

        if ($type === 'forum') {
            $category = ForumCategory::findOrFail($id);
            return view('admin.categories.edit', compact('category', 'type'));
        }

        $category = BlogCategory::findOrFail($id);
        return view('admin.categories.edit', compact('category', 'type'));
    }

    public function update(Request $request, $id)
    {
        $type = $request->input('type', 'blog');

        if ($type === 'forum') {
            $category = ForumCategory::findOrFail($id);

            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'deskripsi' => 'nullable|string',
                'icon' => 'nullable|string|max:50',
                'warna' => 'nullable|string|max:7',
                'urutan' => 'nullable|integer',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            $category->update($validated);
            return redirect()->route('admin.forum-categories.index')->with('success', 'Kategori forum berhasil diperbarui!');
        }

        $category = BlogCategory::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100|unique:blog_categories,nama,' . $id,
            'slug' => 'nullable|string|max:100|unique:blog_categories,slug,' . $id,
            'deskripsi' => 'nullable|string',
            'warna' => 'nullable|string|max:7',
            'urutan' => 'nullable|integer',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama']);
        }

        $category->update($validated);
        return redirect()->route('admin.blog-categories.index')->with('success', 'Kategori blog berhasil diperbarui!');
    }

    public function destroy($id, Request $request)
    {
        $type = $request->type ?? 'blog';

        if ($type === 'forum') {
            $category = ForumCategory::findOrFail($id);
            $category->delete();
            return redirect()->route('admin.forum-categories.index')->with('success', 'Kategori forum berhasil dihapus!');
        }

        $category = BlogCategory::findOrFail($id);
        $category->delete();
        return redirect()->route('admin.blog-categories.index')->with('success', 'Kategori blog berhasil dihapus!');
    }
}
