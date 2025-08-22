<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumCategory;
use Illuminate\Http\Request;

class ForumCategoryController extends Controller
{
    public function index()
    {
        $categories = ForumCategory::latest()->paginate(15);
        return view('admin.forum-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.forum-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:forum_categories,slug',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        ForumCategory::create($validated);

        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil dibuat!');
    }

    public function edit(ForumCategory $forumCategory)
    {
        return view('admin.forum-categories.edit', compact('forumCategory'));
    }

    public function update(Request $request, ForumCategory $forumCategory)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:forum_categories,slug,' . $forumCategory->id,
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $forumCategory->update($validated);

        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil diperbarui!');
    }

    public function destroy(ForumCategory $forumCategory)
    {
        $forumCategory->delete();
        return redirect()->route('admin.forum-categories.index')
            ->with('success', 'Kategori forum berhasil dihapus!');
    }
}
