<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('id', 'asc')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $category = Category::create($request->all());

        ActivityLog::record(
            Auth::id(),
            'ADMIN_CREATE_CATEGORY',
            "Admin menambahkan kategori baru: {$category->category_name}"
        );

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$category->category_name} berhasil ditambahkan.");
    }

    public function edit(int $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name,' . $category->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $category->update($request->all());

        ActivityLog::record(
            Auth::id(),
            'ADMIN_UPDATE_CATEGORY',
            "Admin memperbarui kategori: {$category->category_name}"
        );

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$category->category_name} berhasil diperbarui.");
    }

    public function destroy(int $id)
    {
        $category = Category::findOrFail($id);
        $name = $category->category_name;

        $category->delete();

        ActivityLog::record(
            Auth::id(),
            'ADMIN_DELETE_CATEGORY',
            "Admin menghapus kategori: {$name}"
        );

        return redirect()->route('admin.categories.index')->with('success', "Kategori {$name} berhasil dihapus.");
    }
}
