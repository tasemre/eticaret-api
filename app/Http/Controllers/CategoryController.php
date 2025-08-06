<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tüm kategorileri listeler.
     */
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'success' => true,
            'message' => 'Kategoriler listelendi',
            'data' => $categories,
            'errors' => []
        ]);
    }

    /**
     * Yeni kategori oluşturur.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2',
            'description' => 'nullable|string',
        ]);

        $category = category::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori oluşturuldu',
            'data' => $category,
            'errors' => []
        ], 201);
    }

    /**
     * Belirli bir kategoriyi gösterir.
     */
    public function show(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori bulunamadı',
                'data' => null,
                'errors' => ['Kategori ID mevcut değil.']
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kategori bulundu',
            'data' => $category,
            'errors' => []
        ]);
    }

    /**
     * Belirli bir kategoriyi günceller.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori bulunamadı',
                'data' => null,
                'errors' => ['Kategori ID mevcut değil.']
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|min:2',
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kategori güncellendi',
            'data' => $category,
            'errors' => []
        ]);
    }

    /**
     * Belirli bir kategoriyi siler.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori bulunamadı',
                'data' => null,
                'errors' => ['Kategori ID mevcut değil.']
            ], 404);
        }

        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori silindi',
            'data' => null,
            'errors' => []
        ]);
    }
}