<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'startups' => Startup::count(),
                'study_programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'recentStartups' => Startup::latest()->take(5)->get(),
            'recentNews' => News::latest()->take(5)->get(),
        ]);
    }
}
