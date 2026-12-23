<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function home(): View
    {
        return view('public.home', [
            'programs' => StudyProgram::where('is_active', true)->orderBy('id')->take(4)->get(),
            'featuredStartups' => Startup::where('is_published', true)
                ->orderByDesc('is_featured')
                ->latest()
                ->take(4)
                ->get(),
            'latestNews' => News::where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->take(3)
                ->get(),
            'announcements' => Announcement::where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->take(4)
                ->get(),
            'facilities' => Facility::where('is_available', true)->orderBy('id')->take(4)->get(),
        ]);
    }

    public function profile(): View
    {
        return view('public.profile');
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', [
            'programs' => StudyProgram::where('is_active', true)->orderBy('id')->get(),
        ]);
    }

    public function facilities(): View
    {
        return view('public.facilities', [
            'facilities' => Facility::where('is_available', true)->orderBy('id')->get(),
        ]);
    }

    public function newsIndex(Request $request): View
    {
        $query = News::where('is_published', true)->orderByDesc('published_at')->latest();

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        return view('public.news.index', [
            'newsList' => $query->paginate(6)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function newsShow(string $slug): View
    {
        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('public.news.show', compact('news', 'relatedNews'));
    }

    public function announcementsIndex(): View
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::where('is_published', true)
                ->orderByDesc('published_at')
                ->latest()
                ->paginate(8),
        ]);
    }

    public function announcementShow(string $slug): View
    {
        $announcement = Announcement::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('public.announcements.show', compact('announcement'));
    }

    public function startupsIndex(Request $request): View
    {
        $query = Startup::where('is_published', true)
            ->orderByDesc('is_featured')
            ->latest();

        if ($stage = trim((string) $request->query('stage'))) {
            $query->where('stage', $stage);
        }

        if ($category = trim((string) $request->query('category'))) {
            $query->where('category', $category);
        }

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('product_name', 'like', "%{$search}%")
                    ->orWhere('founder_names', 'like', "%{$search}%");
            });
        }

        $categories = Startup::where('is_published', true)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.startups.index', [
            'startups' => $query->paginate(6)->withQueryString(),
            'categories' => $categories,
            'stages' => Startup::STAGES,
            'selectedStage' => $stage,
            'selectedCategory' => $category,
            'search' => $search,
        ]);
    }

    public function startupShow(string $slug): View
    {
        $startup = Startup::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $otherStartups = Startup::where('is_published', true)
            ->where('id', '!=', $startup->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.startups.show', compact('startup', 'otherStartups'));
    }
}
