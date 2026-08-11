<?php

namespace App\Http\Controllers\Admin;

use app\Http\Controllers\Controller;
use app\Models\SystemAnnouncement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementManagementController extends Controller
{
    public function index(): View
    {
        return view('vendor.backpack.ui.announcements', [
            'announcement' => SystemAnnouncement::latest()->first(),
        ]);
    }

    public function publish(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:120'],
            'message' => ['required_if:is_active,1', 'nullable', 'string', 'max:1000'],
            'style' => ['required', 'in:success,info,warning,danger'],
            'is_active' => ['nullable', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ]);

        SystemAnnouncement::query()->update(['is_active' => false]);

        if ($request->boolean('is_active')) {
            SystemAnnouncement::create([
                ...$validated,
                'is_active' => true,
            ]);
        }

        return back()->with('success', $request->boolean('is_active')
            ? 'Announcement published to all users.'
            : 'System announcement hidden.');
    }
}
