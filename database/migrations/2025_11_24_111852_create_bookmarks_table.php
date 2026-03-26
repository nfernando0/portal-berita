<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke User
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Foreign Key ke News (sesuaikan nama tabel berita Anda, misal: 'news' atau 'articles')
            $table->foreignId('news_id')->constrained('news')->onDelete('cascade');
            $table->timestamps();

            // Mencegah duplikasi (user tidak bisa bookmark berita yang sama 2 kali)
            $table->unique(['user_id', 'news_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
