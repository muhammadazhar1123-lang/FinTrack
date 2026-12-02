<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GlobalCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_global', true)
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['income', 'expense'])],
        ]);

        $exists = Category::where('is_global', true)
            ->where('name', $validated['name'])
            ->where('type', $validated['type'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors([
                    'name' => 'Kategori global dengan nama dan jenis tersebut sudah ada.',
                ])
                ->withInput();
        }

        Category::create([
            'user_id' => null,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_global' => true,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori global berhasil ditambahkan.');
    }

    public function destroy(Category $category)
    {
        abort_unless($category->is_global && $category->user_id === null, 403);

        if ($category->transactions()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh transaksi.'
            );
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori global berhasil dihapus.');
    }
}
