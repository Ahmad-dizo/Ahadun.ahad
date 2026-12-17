<?php

namespace App\Http\Controllers;

use App\Data\PublicHomeContent;
use App\Data\PublicProjectListing;
use App\Models\Project;
use Illuminate\View\View;

class PublicProjectController extends Controller
{
    public function index(): View
    {
        return view('pages.projects', [
            'projects' => PublicProjectListing::make(),
        ]);
    }

    public function articles(): View
    {
        return view('pages.articles', [
            'articles' => PublicHomeContent::articles(),
        ]);
    }

    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        $project->load(['items' => fn ($query) => $query->where('is_published', true)]);

        return view('pages.project', compact('project'));
    }
}
