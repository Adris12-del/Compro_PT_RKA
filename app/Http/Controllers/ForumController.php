<?
namespace App\Http\Controllers;

use App\Models\ForumTopic;
use App\Models\ForumCategory;
use App\Models\ForumReply;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index(Request $request)
    {
        $categories = ForumCategory::active()->orderBy('urutan')->get();

        $query = ForumTopic::active()->with(['user', 'category', 'lastReplyUser']);

        if ($request->category) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('id', $request->category);
            });
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                    ->orWhere('konten', 'like', '%' . $request->search . '%');
            });
        }

        $topics = $query->orderBy('is_pinned', 'desc')
            ->orderBy('last_activity', 'desc')
            ->paginate(15);

        return view('admin.forum.index', compact('topics', 'categories'));
    }

    public function show($slug)
    {
        $topic = ForumTopic::active()
            ->with(['user', 'category', 'activeReplies.user', 'activeReplies.activeReplies.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Check if locked for non-moderators
        if ($topic->is_locked && Auth::check()) {
            $user = Auth::user();
            // Simple check: role_id 1 (admin) or 2 (moderator) can access locked topics
            if (!in_array($user->role_id, [1, 2])) {
                return view('forum.show', compact('topic'))->with('warning', 'Topik ini telah dikunci.');
            }
        }

        // Increment views
        $topic->incrementViews();

        return view('forum.show', compact('topic'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk membuat topik baru.');
        }

        $categories = ForumCategory::active()->orderBy('urutan')->get();
        return view('forum.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori_id' => 'nullable|exists:forum_categories,id',
            'konten' => 'required|string',
        ]);

        $validated['slug'] = $this->generateSlug($validated['judul']);
        $validated['user_id'] = Auth::id();

        $topic = ForumTopic::create($validated);

        return redirect()->route('forum.show', $topic->slug)->with('success', 'Topik berhasil dibuat!');
    }

    public function storeReply(Request $request, ForumTopic $topic)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login untuk membalas topik.');
        }

        // Check if topic is locked
        if ($topic->is_locked) {
            $user = Auth::user();
            // Only admin (role_id = 1) or moderator (role_id = 2) can reply to locked topics
            if (!in_array($user->role_id, [1, 2])) {
                return back()->with('error', 'Topik ini telah dikunci.');
            }
        }

        $validated = $request->validate([
            'konten' => 'required|string',
            'parent_id' => 'nullable|exists:forum_replies,id',
        ]);

        $validated['topic_id'] = $topic->id;
        $validated['user_id'] = Auth::id();

        ForumReply::create($validated);

        return back()->with('success', 'Balasan berhasil dikirim!');
    }

    private function generateSlug($title)
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (ForumTopic::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
