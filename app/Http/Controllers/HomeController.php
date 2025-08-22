<?

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\ForumTopic;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get latest published blog posts
        $latestPosts = BlogPost::published()
            ->with(['author', 'category'])
            ->latest('published_at')
            ->take(3)
            ->get();

        // Get latest forum topics
        $latestTopics = ForumTopic::active()
            ->with(['user', 'category'])
            ->latest('last_activity')
            ->take(5)
            ->get();

        return view('index', compact('latestPosts', 'latestTopics'));
    }
}
