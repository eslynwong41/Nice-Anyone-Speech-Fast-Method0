<?php

namespace App\Observers;

use App\Models\Announcement;
use App\Models\AnnouncementLog;
use App\Models\User;

class AnnouncementObserver
{
    /**
     * Handle the Announcement "created" event.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return void
     */
    public function created(Announcement $announcement): void
    {
        // Get all users (customers)
        $users = User::all();

        foreach ($users as $user) {
            AnnouncementLog::create([
                'user_id' => $user->id,
                'announcement_id' => $announcement->id,
                'status' => 0, // unread
            ]);
        }
    }
    /**
     * Handle the Announcement "updated" event.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return void
     */
    public function updated(Announcement $announcement)
    {
        //
    }

    /**
     * Handle the Announcement "deleted" event.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return void
     */
    public function deleted(Announcement $announcement)
    {
        //
    }

    /**
     * Handle the Announcement "restored" event.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return void
     */
    public function restored(Announcement $announcement)
    {
        //
    }

    /**
     * Handle the Announcement "force deleted" event.
     *
     * @param  \App\Models\Announcement  $announcement
     * @return void
     */
    public function forceDeleted(Announcement $announcement)
    {
        //
    }
}
