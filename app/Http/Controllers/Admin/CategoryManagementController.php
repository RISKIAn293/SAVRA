<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryManagementController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('user_id')->orderBy('type')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $cat = Category::create([
            'user_id' => null, // Global default category
            'name' => $validated['name'],
            'type' => $validated['type'],
            'icon' => $validated['icon'] ?? 'bi-tag',
            'color' => $validated['color'] ?? '#20B8A8',
        ]);

        AuditLogService::log($admin->id, 'ADMIN_CREATE_CATEGORY', 'CATEGORY', "Admin membuat kategori default '{$cat->name}' ({$cat->type}).");

        return back()->with('success', "Kategori default '{$cat->name}' berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $category->update($validated);

        AuditLogService::log($admin->id, 'ADMIN_UPDATE_CATEGORY', 'CATEGORY', "Admin memperbarui kategori default '{$category->name}'.");

        return back()->with('success', "Kategori '{$category->name}' berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        $admin = Auth::user();

        if ($category->transactions()->count() > 0) {
            return back()->with('error', "Kategori default '{$category->name}' tidak dapat dihapus karena digunakan pada transaksi aktif.");
        }

        if ($category->budgets()->count() > 0) {
            return back()->with('error', "Kategori default '{$category->name}' tidak dapat dihapus karena digunakan pada alokasi anggaran aktif.");
        }

        $name = $category->name;
        $category->delete();

        AuditLogService::log($admin->id, 'ADMIN_DELETE_CATEGORY', 'CATEGORY', "Admin menghapus kategori default '{$name}'.");

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }
}
