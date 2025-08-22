<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('poll_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poll_id')->constrained('polls')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->json('selected_options'); // simpan index pilihan user
            $table->timestamps();

            $table->unique(['poll_id', 'user_id']); // user cuma bisa vote sekali
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poll_votes');
    }
};
