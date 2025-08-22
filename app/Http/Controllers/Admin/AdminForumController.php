<?

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumTopic;
use App\Models\ForumReply;
use App\Models\ForumCategory;
use Illuminate\Http\Request;

class AdminForumController extends Controller
{
    public function index()
    {
        $stats = [
            'total_topics' => ForumTopic::count(),
            'active_topics' => ForumTopic::where('status', 'aktif')->count(),
            'total_replies' => ForumReply::count(),
            'active_replies' => ForumReply::where('status', 'aktif')->count(),
            'pinned_topics' => ForumTopic::where('is_pinned', true)->count(),
            'locked_topics' => ForumTopic::where('is_locked', true)->count(),
        ];

        $recent_topics = ForumTopic::with(['user', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $topics = ForumTopic::with(['user', 'category'])->latest()->get();

        return view('admin.forum.index', compact('topics', 'stats', 'recent_topics'));
    }


    public function topics(Request $request)
    {
        $query = ForumTopic::with(['user', 'category']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->category) {
            $query->where('kategori_id', $request->category);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $topics = $query->latest()->paginate(20);
        $categories = ForumCategory::all();

        return view('admin.forum.topics', compact('topics', 'categories'));
    }

    public function showTopic(ForumTopic $topic)
    {
        $topic->load(['user', 'category', 'activeReplies.user']);
        return view('admin.forum.show-topic', compact('topic'));
    }

    public function updateTopic(Request $request, ForumTopic $topic)
    {
        $validated = $request->validate([
            'status' => 'required|in:aktif,archived,deleted',
            'is_pinned' => 'boolean',
            'is_locked' => 'boolean',
        ]);

        $topic->update($validated);

        return back()->with('success', 'Topik berhasil diperbarui!');
    }

    public function destroyTopic(ForumTopic $topic)
    {
        $topic->delete();
        return redirect()->route('admin.forum.topics')->with('success', 'Topik berhasil dihapus!');
    }

    public function replies(Request $request)
    {
        $query = ForumReply::with(['user', 'topic']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where('konten', 'like', '%' . $request->search . '%');
        }

        $replies = $query->latest()->paginate(20);

        return view('admin.forum.replies', compact('replies'));
    }

    public function updateReply(Request $request, ForumReply $reply)
    {
        $validated = $request->validate([
            'status' => 'required|in:aktif,deleted,moderated',
        ]);

        $reply->update($validated);

        return back()->with('success', 'Balasan berhasil diperbarui!');
    }

    public function destroyReply(ForumReply $reply)
    {
        $reply->delete();
        return back()->with('success', 'Balasan berhasil dihapus!');
    }
}
