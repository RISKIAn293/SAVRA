<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $systemCategories = Category::whereNull('user_id')->orderBy('type')->orderBy('name')->get();
        $personalCategories = Category::where('user_id', $user->id)->orderBy('type')->orderBy('name')->get();

        return view('user.categories.index', compact('systemCategories', 'personalCategories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $category = Category::create([
            'user_id' => $user->id,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'icon' => $validated['icon'] ?? 'bi-tag',
            'color' => $validated['color'] ?? '#20B8A8',
        ]);

        AuditLogService::log($user->id, 'CREATE_CATEGORY', 'CATEGORY', "Menambahkan kategori pribadi '{$category->name}' ({$category->type}).");

        return back()->with('success', "Kategori pribadi '{$category->name}' berhasil dibuat!");
    }

    public function update(Request $request, Category $category)
    {
        $user = Auth::user();

        if ($category->user_id !== $user->id) {
            return back()->with('error', 'Kategori sistem default hanya dapat diubah oleh Administrator.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:income,expense',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
        ]);

        $category->update($validated);

        AuditLogService::log($user->id, 'UPDATE_CATEGORY', 'CATEGORY', "Memperbarui kategori pribadi '{$category->name}'.");

        return back()->with('success', "Kategori '{$category->name}' berhasil diperbarui!");
    }

    public function destroy(Category $category)
    {
        $user = Auth::user();

        if ($category->user_id !== $user->id) {
            return back()->with('error', 'Kategori sistem default tidak dapat dihapus oleh pengguna.');
        }

        // Check if category has transactions or active budgets
        if ($category->transactions()->count() > 0) {
            return back()->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena masih memiliki riwayat transaksi.");
        }

        if ($category->budgets()->count() > 0) {
            return back()->with('error', "Kategori '{$category->name}' tidak dapat dihapus karena sedang digunakan dalam penetapan anggaran.");
        }

        $name = $category->name;
        $category->delete();

        AuditLogService::log($user->id, 'DELETE_CATEGORY', 'CATEGORY', "Menghapus kategori pribadi '{$name}'.");

        return back()->with('success', "Kategori '{$name}' berhasil dihapus.");
    }
}
