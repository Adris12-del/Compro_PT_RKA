<?
namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN INI

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published()->with(['author', 'category']);

        // Filter by category
        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Search functionality
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('excerpt', 'like', '%' . $request->search . '%')
                    ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $posts = $query->latest('published_at')->paginate(12);

        // Ambil kategori aktif
        $categories = BlogCategory::active()->orderBy('urutan')->get();

        // Ambil artikel unggulan (featured)
        $featuredPosts = BlogPost::published()
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return view('blog.index', compact('posts', 'categories', 'featuredPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::published()
            ->with(['author', 'category', 'approvedComments.user', 'approvedComments.approvedReplies.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $post->incrementViews();

        $relatedPosts = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->where('kategori_id', $post->kategori_id)
            ->take(4)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    public function storeComment(Request $request, BlogPost $post)
    {
        // CARA YANG BENAR UNTUK CEK AUTH
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk mengomentari artikel.');
        }

        $validated = $request->validate([
            'konten' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:blog_comments,id',
        ]);

        $validated['post_id'] = $post->id;
        $validated['user_id'] = Auth::id(); // CARA YANG BENAR
        $validated['status'] = 'pending'; // Default pending for moderation

        BlogComment::create($validated);

        return back()->with('success', 'Komentar berhasil dikirim! Menunggu persetujuan admin.');
    }
}