<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with('admin')->orderByDesc('created_at')->paginate(10);
        return view('admin.announcements.index', compact('announcements'));
    }

    public function store(Request $request)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
        ]);

        $announcement = Announcement::create([
            'admin_id' => $admin->id,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        AuditLogService::log($admin->id, 'CREATE_ANNOUNCEMENT', 'ANNOUNCEMENT', "Membuat pengumuman: '{$announcement->title}'.");

        return back()->with('success', 'Pengumuman berhasil dibuat!');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'content' => 'required|string',
            'status' => 'required|in:draft,published,archived',
        ]);

        $publishedAt = $announcement->published_at;
        if ($validated['status'] === 'published' && !$publishedAt) {
            $publishedAt = now();
        }

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => $validated['status'],
            'published_at' => $publishedAt,
        ]);

        AuditLogService::log($admin->id, 'UPDATE_ANNOUNCEMENT', 'ANNOUNCEMENT', "Memperbarui pengumuman ID #{$announcement->id}.");

        return back()->with('success', 'Pengumuman berhasil diperbarui!');
    }

    public function destroy(Announcement $announcement)
    {
        $admin = Auth::user();
        $title = $announcement->title;
        $announcement->delete();

        AuditLogService::log($admin->id, 'DELETE_ANNOUNCEMENT', 'ANNOUNCEMENT', "Menghapus pengumuman: '{$title}'.");

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
