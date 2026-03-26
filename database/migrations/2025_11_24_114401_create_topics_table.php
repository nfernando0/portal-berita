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
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: "Pemilu 2024"
            $table->string('slug')->unique(); // Contoh: "pemilu-2024"
            $table->integer('usage_count')->default(0); // Opsional: Untuk hitung berapa berita yang pakai topik ini (Fitur Trending)
            $table->timestamps();
        });

        Schema::create('news_topic', function (Blueprint $table) {
            // Asumsi nama tabel berita Anda adalah 'news'.
            // Jika nama tabelnya 'articles', ganti constrained('news') jadi constrained('articles')

            $table->foreignId('news_id')->constrained('news')->onDelete('cascade');
            $table->foreignId('topic_id')->constrained('topics')->onDelete('cascade');

            // Mencegah duplikasi (Satu berita tidak boleh punya topik yang sama 2x)
            $table->primary(['news_id', 'topic_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news_topic');
        Schema::dropIfExists('topics');
    }
};
