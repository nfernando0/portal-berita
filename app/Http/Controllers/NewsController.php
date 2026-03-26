<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\NewsRequest;
use App\Models\Category;
use App\Models\News;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('news.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(NewsRequest $request)
    {
        // dd($request->all());
        $validated = $request->validated();

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $count = 1;
        while (News::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count; // Ubah jadi judul-berita-1
            $count++;
        }
        $imagePath = null;

        // 2. Cek apakah ada file gambar yang diupload
        if ($request->hasFile('img')) {
            // Simpan file ke folder 'storage/app/public/news-images'
            // Fungsi store() akan mengembalikan path file, misal: "news-images/namafileunik.jpg"
            $imagePath = $request->file('img')->store('news-images', 'public');
        }

        $news = News::create([
            'title' => $request->title,
            'body' => $request->body,
            'img'     => $imagePath,
            'slug' => $slug,
            'user_id' => auth()->user()->id,
            'views' => 0
        ]);

        if ($request->topics) {
            // 1. Pecah string berdasarkan koma (Explode)
            $tags = explode(',', $request->topics);
            $topicIds = [];

            foreach ($tags as $tagName) {
                $cleanName = trim($tagName); // Hapus spasi di awal/akhir

                if (empty($cleanName)) continue; // Skip jika kosong

                // 2. Cek database: Ambil ID jika ada, Buat baru jika belum ada
                $topic = Topic::firstOrCreate(
                    ['slug' => Str::slug($cleanName)], // Cek berdasarkan slug unik
                    ['name' => ucwords($cleanName)]    // Jika baru, gunakan nama ini
                );

                // 3. Tambahkan hitungan penggunaan (Opsional, untuk trending)
                $topic->increment('usage_count');

                $topicIds[] = $topic->id;
            }

            // 4. Hubungkan Berita dengan Topik (Attach)
            $news->topics()->sync($topicIds);
        }


        if ($request->has('categories')) {
            $news->categories()->attach($request->categories);
        }

        return response()->json([
            'status' => 'success',
            'redirect' => route('home'),
            'message' => 'Berita berhasil disimpan dengan kategori.',
            'data' => $news
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(News $news)
    {
        // 1. Buat Key Unik untuk Session (misal: 'viewed_news_15')
        $sessionKey = 'viewed_news_' . $news->id;

        // 2. Cek apakah user sudah melihat berita ini di sesi ini?
        if (!Session::has($sessionKey)) {
            // Jika belum, tambah views
            $news->increment('views');

            // Simpan penanda di session agar tidak dihitung lagi saat refresh
            Session::put($sessionKey, true);
        }

        // 3. Load relasi (User & Categories) agar siap ditampilkan
        // (Opsional, tapi disarankan agar query efisien)
        $news->load(['user', 'categories']);

        $popularNews = News::orderBy('views', 'desc')->take(5)->get();

        return view('news.show', compact('news', 'popularNews'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        //
    }

    public function toggleBookmark($id)
    {
        $news = News::findOrFail($id);
        $user = auth()->user();

        // Fungsi toggle mengembalikan array ['attached' => [], 'detached' => []]
        $result = $user->bookmarks()->toggle($news->id);

        // Cek apakah hasil akhirnya tersimpan (attached) atau terhapus (detached)
        $isBookmarked = count($result['attached']) > 0;

        // Jika request dari AJAX (JavaScript), kirim JSON
        if (request()->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'bookmarked' => $isBookmarked,
                'message' => $isBookmarked ? 'Berita disimpan' : 'Bookmark dihapus'
            ]);
        }

        // Jika bukan AJAX, reload halaman seperti biasa
        return back()->with('success', $isBookmarked ? 'Berita disimpan' : 'Bookmark dihapus');
    }
}
