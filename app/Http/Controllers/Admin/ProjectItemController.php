<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectItemRequest;
use App\Http\Requests\Admin\UpdateProjectItemRequest;
use App\Models\AdminActivity;
use App\Models\Project;
use App\Models\ProjectItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Project $project): View
    {
        return view('admin.items.index', [
            'project' => $project,
            'items' => $project->items()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Project $project): View
    {
        return view('admin.items.create', [
            'project' => $project,
            'item' => new ProjectItem,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectItemRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $mediaFile = $request->file('media_file');
        unset($validated['media_file']);

        $item = $project->items()->create($validated);

        if ($mediaFile instanceof UploadedFile) {
            $item->update([
                'media_path' => $mediaFile->storePublicly("projects/{$project->slug}/items", 'public'),
                'media_mime' => $mediaFile->getMimeType() ?? 'application/octet-stream',
            ]);
        }

        AdminActivity::record(
            $request->user(),
            'project_item_created',
            $item,
            $item->title_sw,
            [...array_keys($validated), ...($mediaFile instanceof UploadedFile ? ['media_path', 'media_mime'] : [])],
        );

        return redirect()->route('admin.projects.items.index', $project)->with('status', __('admin.item_created'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project, ProjectItem $item): View
    {
        return view('admin.items.edit', compact('project', 'item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectItemRequest $request, Project $project, ProjectItem $item): RedirectResponse
    {
        $validated = $request->validated();
        $mediaFile = $request->file('media_file');
        $removeMedia = (bool) ($validated['remove_media'] ?? false);
        unset($validated['media_file'], $validated['remove_media']);

        $oldMediaPath = $item->media_path;
        $item->fill($validated);

        if ($mediaFile instanceof UploadedFile) {
            $item->media_path = $mediaFile->storePublicly("projects/{$project->slug}/items", 'public');
            $item->media_mime = $mediaFile->getMimeType() ?? 'application/octet-stream';
        } elseif ($removeMedia || ! $this->mediaMatchesType($item->type, $item->media_mime)) {
            $item->media_path = null;
            $item->media_mime = null;
        }

        $changedFields = array_keys($item->getDirty());
        $item->save();

        if ($oldMediaPath !== null && $oldMediaPath !== $item->media_path) {
            Storage::disk('public')->delete($oldMediaPath);
        }

        if ($changedFields !== []) {
            AdminActivity::record($request->user(), 'project_item_updated', $item, $item->title_sw, $changedFields);
        }

        return redirect()->route('admin.projects.items.index', $project)->with('status', __('admin.item_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Project $project, ProjectItem $item): RedirectResponse
    {
        $actor = $request->user();
        $mediaPath = $item->media_path;
        $itemLabel = $item->title_sw;
        $item->delete();

        if ($mediaPath !== null) {
            Storage::disk('public')->delete($mediaPath);
        }

        AdminActivity::record($actor, 'project_item_deleted', $item, $itemLabel, ['deleted']);

        return redirect()->route('admin.projects.items.index', $project)->with('status', __('admin.item_deleted'));
    }

    private function mediaMatchesType(string $type, ?string $mime): bool
    {
        return match ($type) {
            'audio' => str_starts_with($mime ?? '', 'audio/'),
            'image' => str_starts_with($mime ?? '', 'image/'),
            'article', 'document' => $mime === 'application/pdf',
            default => false,
        };
    }
}
