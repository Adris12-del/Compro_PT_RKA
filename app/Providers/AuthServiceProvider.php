<?php

namespace App\Providers;

use App\Models\User;
use App\Models\BlogPost;
use App\Models\BlogComment;
use App\Models\ForumTopic;
use App\Models\ForumReply;
use App\Models\Poll;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // ========================================
        // ROLE-BASED GATES
        // ========================================

        // Admin gate - full system access
        Gate::define('admin', function (User $user) {
            return $user->isAdmin();
        });

        // Moderator gate - content moderation access
        Gate::define('moderate', function (User $user) {
            return $user->canModerate();
        });

        // ========================================
        // CONTENT MANAGEMENT GATES
        // ========================================

        // Blog management
        Gate::define('manage-blogs', function (User $user) {
            return $user->canModerate();
        });

        // Forum management
        Gate::define('manage-forums', function (User $user) {
            return $user->canModerate();
        });

        // Poll management
        Gate::define('manage-polls', function (User $user) {
            return $user->canModerate();
        });
    }
}