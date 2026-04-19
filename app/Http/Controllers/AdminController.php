<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class AdminController extends Controller
{
    public function announcements()
    {
        $announcements = Announcement::latest()->get();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function announcementPage()
    {
        return view('announcement');
    }

    public function createAnnouncement(Request $request)
    {
        $request->validate([
            'type' => 'required|in:normal,special',
            'language' => 'required|string|max:10',
            'description' => 'required|string',
            'status' => 'required|boolean',
        ]);

        Announcement::create([
            'type' => $request->type,
            'language' => $request->language,
            'description' => $request->description,
            'status' => $request->status,
            'admin_id' => auth()->id() ?? 1,
        ]);

        return redirect('/admin/announcements')
            ->with('success', 'Announcement created');
    }

    public function editAnnouncement($id)
    {
        $announcement = Announcement::findOrFail($id);

        return view('admin.announcements.edit', compact('announcement'));
    }

    public function updateAnnouncement(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|in:normal,special',
            'language' => 'required|string|max:10',
            'description' => 'required|string',
            'status' => 'required|boolean',
        ]);

        $announcement = Announcement::findOrFail($id);

        $announcement->update([
            'type' => $request->type,
            'language' => $request->language,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/admin/announcements')
            ->with('success', 'Announcement updated');
    }

    public function announcementLogs()
    {
        $logs = AnnouncementLog::with([
            'user:id,name',
            'announcement:id,description,type,language'
        ])->latest()->get();

        $users = User::all();
        $announcements = Announcement::all();

        return view('admin.index', compact('logs', 'users', 'announcements'));
    }

    public function markAsReadForUser(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'announcement_id' => 'required'
        ]);

        AnnouncementLog::where('user_id', $request->user_id)
            ->where('announcement_id', $request->announcement_id)
            ->update(['status' => 1]);

        return back()->with('success', 'Marked as read for user');
    }
}
