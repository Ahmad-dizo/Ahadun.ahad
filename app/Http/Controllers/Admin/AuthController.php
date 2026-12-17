<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\SiteVisit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View|RedirectResponse
    {
        if (Auth::user()?->is_admin && Auth::user()?->is_active) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([...$credentials, 'is_admin' => true, 'is_active' => true])) {
            throw ValidationException::withMessages([
                'email' => __('admin.invalid_credentials'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard(): View
    {
        $today = now('Africa/Dar_es_Salaam')->toDateString();
        $sevenDaysAgo = now('Africa/Dar_es_Salaam')->subDays(6)->toDateString();

        return view('admin.dashboard', [
            'projectCount' => Project::query()->count(),
            'publishedProjectCount' => Project::query()->where('is_published', true)->count(),
            'recentProjects' => Project::query()->latest()->limit(5)->get(),
            'visitorsToday' => SiteVisit::query()->whereDate('visit_date', $today)->count(),
            'visitorsLastSevenDays' => SiteVisit::query()
                ->whereBetween('visit_date', [$sevenDaysAgo, $today])
                ->distinct('visitor_hash')
                ->count('visitor_hash'),
            'totalUniqueVisitors' => SiteVisit::query()->distinct('visitor_hash')->count('visitor_hash'),
            'pageViewsToday' => SiteVisit::query()->whereDate('visit_date', $today)->sum('page_views'),
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
