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
use App\Models\User;
use App\Models\AnnouncementLog;

class AnnouncementObserver
{
    public function created(Announcement $announcement): void
    {
        $users = User::orderBy('id')->get();

        // 👇 check if THIS is the first announcement
        $isFirstAnnouncement = Announcement::count() === 1;

        foreach ($users as $user) {

            AnnouncementLog::create([
                'user_id' => $user->id,
                'announcement_id' => $announcement->id,
                'status' => ($isFirstAnnouncement && $user->id == $users->first()->id) ? 1 : 0,
            ]);
        }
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
