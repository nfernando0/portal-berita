<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Simulasi Data User
        $users = auth()->user();
        $bookmarks = Auth::user()->bookmarks()->with('categories')->latest('bookmarks.created_at')->paginate(10);
        $user = (object) [
            'name' => 'Budi Santoso',
            'email' => 'budi.s@email.com',
            'avatar' => 'https://i.pravatar.cc/150?u=budi',
            'join_date' => '20 Okt 2023',
            'is_premium' => false, // Status berlangganan
            'plan_name' => 'Akses Premium Bulanan',
            'next_billing' => '20 Nov 2025'
        ];

        // Simulasi Berita yang Disimpan (Bookmark)
        $news = News::with(['categories', 'user'])
            ->latest()
            ->where('is_breaking', false)
            ->filter(request(['search']))
            ->where('is_publish', true)
            ->first();

        // Simulasi Komentar Terakhir User
        $comments = Comment::with('news')->get();
        return view('profile.index', compact('user', 'comments', 'users', 'bookmarks', 'news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function bookmarks()
    {
        // Mengambil semua berita yang dibookmark user, diurutkan dari yang baru disimpan
        $bookmarks = Auth::user()->bookmarks()->with('categories')->latest('bookmarks.created_at')->paginate(10);

        return view('profile.bookmarks', compact('bookmarks'));
    }
}
