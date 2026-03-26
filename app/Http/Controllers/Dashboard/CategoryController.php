<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\CategoryRequest;
use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Dashboard.content.Category.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Dashboard.content.Category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CategoryRequest $request)
    {
        $validated = $request->validated();

        $cat = Category::create([
            'name' => $request->name,
            'desc' => $request->desc,
        ]);

        return response()->json([
            'status' => 'success',
            'redirect' => route('category.index'),
            'message' => 'Berita berhasil disimpan dengan kategori.',
            'data' => $cat
        ]);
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
        // 1. Cari data berdasarkan ID
    $category = Category::find($id);

    // Jika data tidak ada (misal sudah dihapus orang lain)
    if (!$category) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak ditemukan.'
        ], 404);
    }

    try {
        // 2. Lakukan penghapusan
        $category->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Kategori berhasil dihapus!'
        ]);

    } catch (\Illuminate\Database\QueryException $e) {
        // 3. Handle Error Foreign Key (Integrity Constraint Violation)
        // Error 23000 muncul jika kategori ini masih dipakai di tabel 'category_news'
        if ($e->getCode() == "23000") {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus! Kategori ini sedang digunakan oleh Berita. Hapus beritanya dulu.'
            ], 400);
        }

        // Error lain
        return response()->json([
            'status' => 'error',
            'message' => 'Terjadi kesalahan pada server.'
        ], 500);
    }
    }

    public function dataCategory()
    {
        $categories = Category::select('id', 'name', 'desc')->latest()->get();

        return response()->json([
            'data' => $categories
        ]);
    }
}
