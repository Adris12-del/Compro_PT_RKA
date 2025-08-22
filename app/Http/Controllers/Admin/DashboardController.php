<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\BlogPost;
use App\Models\ForumTopic;
use App\Models\BlogComment;
use App\Models\ForumReply;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_blog_posts' => BlogPost::count(),
            'published_posts' => BlogPost::where('status', 'published')->count(),
            'total_forum_topics' => ForumTopic::where('status', 'aktif')->count(),
            'total_comments' => BlogComment::count(),
            'total_replies' => ForumReply::where('status', 'aktif')->count(),
            'pending_comments' => BlogComment::where('status', 'pending')->count(),
        ];

        $recent_users = User::latest()->take(5)->get();
        $recent_posts = BlogPost::with('author')->latest()->take(5)->get();
        $recent_topics = ForumTopic::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_users', 'recent_posts', 'recent_topics'));
    }
}

