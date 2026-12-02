<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where(function ($query) {
            $query->whereNull('user_id')
                ->orWhere('user_id', Auth::id());
        })
        ->orderBy('is_global', 'desc')
        ->orderBy('name')
        ->get();

        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
            ],
            'type' => [
                'required',
                Rule::in(['income', 'expense']),
            ],
        ]);

        $exists = Category::where('user_id', Auth::id())
            ->where('name', $validated['name'])
            ->where('type', $validated['type'])
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => 'Kategori dengan nama dan jenis tersebut sudah ada.'])
                ->withInput();
        }

        Category::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_global' => false,
        ]);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroy(Category $category)
    {
        abort_unless(
            $category->user_id === Auth::id() && !$category->is_global,
            403
        );

        if ($category->transactions()->exists()) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh transaksi.'
            );
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
