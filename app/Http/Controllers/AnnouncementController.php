<?php

namespace app\Http\Controllers;

use app\Models\SystemAnnouncement;
use Illuminate\Http\RedirectResponse;

class AnnouncementController extends Controller
{
    public function dismiss(string $announcementUuid): RedirectResponse
    {
        $announcement = SystemAnnouncement::where('uuid', $announcementUuid)->firstOrFail();

        $announcement->dismissals()->updateOrCreate(
            ['user_id' => auth()->id()],
            ['dismissed_at' => now()]
        );

        return back();
    }
}
