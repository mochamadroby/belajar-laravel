<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::all();
        return view('pages.category.index', compact('categories'));
    }

    public function create()
    {
        return view('pages.category.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'description'   => 'nullable|string',
        ]);

        CategoryProduct::create($validated);
        return redirect('/category')->with('message', 'Kategori Berhasil Ditambahkan');
    }

    public function show(string $id)
    {
        $category = CategoryProduct::findOrFail($id);
        return view('pages.category.show', compact('category'));
    }

    public function edit(string $id)
    {
        $category = CategoryProduct::findOrFail($id);
        return view('pages.category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'category_name' => 'required|string|max:255',
            'description'   => 'nullable|string',
        ]);

        CategoryProduct::findOrFail($id)->update($validated);
        return redirect('/category')->with('message', 'Kategori Berhasil Diperbarui');
    }

    public function destroy(string $id)
    {
        CategoryProduct::findOrFail($id)->delete();
        return redirect('/category')->with('message', 'Kategori Berhasil Dihapus');
    }
}