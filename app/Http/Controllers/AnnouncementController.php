<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Http\Requests\CreateAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\AnnouncementLog;

class AnnouncementController extends Controller
{
    public function index()
    {
        return response()->json(
            Announcement::latest()->paginate(10)
        );
    }

    public function store(CreateAnnouncementRequest $request)
    {
        $announcement = Announcement::create($request->validated());

        return response()->json([
            'message' => 'Announcement created',
            'data' => $announcement
        ]);
    }

    public function show(Announcement $announcement)
    {
        return response()->json($announcement);
    }

    public function unread($user_id)
    {
        return AnnouncementLog::with('announcement:id,description')
            ->where('user_id', $user_id)
            ->where('status', 0)
            ->get()
            ->pluck('announcement.description');
    }

    public function markAsRead($id)
    {
        $log = AnnouncementLog::where('id', $id)
            ->where('user_id', auth()->id()) // ensure user owns it
            ->first();

        if (!$log) {
            return response()->json([
                'message' => 'Log not found'
            ], 404);
        }

        $log->update([
            'status' => 1
        ]);

        return true;
    }
}
