<?php
// database/migrations/2024_01_01_000001_create_forum_categories_table.php
namespace Database\Migrations;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateForumCategoriesTable extends Migration
{
    public function up()
    {
        Schema::create('forum_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'urutan']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('forum_categories');
    }
}

// database/migrations/2024_01_01_000002_create_forum_topics_table.php

class CreateForumTopicsTable extends Migration
{
    public function up()
    {
        Schema::create('forum_topics', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('deskripsi');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('forum_categories')->onDelete('cascade');

            // Status flags
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_locked')->default(false);
            $table->boolean('is_active')->default(true);

            // Activity tracking
            $table->timestamp('last_activity')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['category_id', 'is_active']);
            $table->index(['is_pinned', 'last_activity']);
            $table->index('slug');
        });
    }

    public function down()
    {
        Schema::dropIfExists('forum_topics');
    }
}

// database/migrations/2024_01_01_000003_add_role_to_users_table.php

class AddRoleToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['user', 'moderator', 'admin'])->default('user');
            }
            if (!Schema::hasColumn('users', 'nama_lengkap')) {
                $table->string('nama_lengkap')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nama_lengkap']);
        });
    }
}

// database/seeders/ForumSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ForumCategory;
use App\Models\User;

class ForumSeeder extends Seeder
{
    public function run()
    {
        // Create forum categories
        $categories = [
            [
                'nama' => 'Diskusi Umum',
                'deskripsi' => 'Topik diskusi umum dan berbagai hal',
                'urutan' => 1
            ],
            [
                'nama' => 'Teknologi',
                'deskripsi' => 'Diskusi seputar teknologi dan programming',
                'urutan' => 2
            ],
            [
                'nama' => 'Bisnis',
                'deskripsi' => 'Diskusi tentang bisnis dan kewirausahaan',
                'urutan' => 3
            ],
            [
                'nama' => 'Lifestyle',
                'deskripsi' => 'Berbagi tips dan pengalaman hidup',
                'urutan' => 4
            ],
            [
                'nama' => 'Tanya Jawab',
                'deskripsi' => 'Tempat bertanya dan berbagi solusi',
                'urutan' => 5
            ]
        ];

        foreach ($categories as $category) {
            ForumCategory::create($category);
        }

        // Create sample moderator user
        User::create([
            'name' => 'Moderator',
            'nama_lengkap' => 'Forum Moderator',
            'email' => 'moderator@example.com',
            'password' => bcrypt('password'),
            'role' => 'moderator',
            'email_verified_at' => now(),
        ]);
    }
}