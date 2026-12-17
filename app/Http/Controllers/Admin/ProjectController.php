<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\AdminActivity;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::query()->latest()->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.projects.create', [
            'project' => new Project,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $coverImage = $request->file('cover_image');
        $attachmentUploads = $request->file('attachments', []) ?? [];
        unset($validated['cover_image'], $validated['attachments']);

        $project = Project::query()->create($validated);
        $media = [];

        if ($coverImage instanceof UploadedFile) {
            $media['cover_image'] = $coverImage->storePublicly("projects/{$project->slug}/cover", 'public');
        }

        if ($attachmentUploads !== []) {
            $media['attachments'] = $this->storeAttachments($attachmentUploads, $project->slug);
        }

        if ($media !== []) {
            $project->update($media);
        }

        AdminActivity::record(
            $request->user(),
            'project_created',
            $project,
            $project->title_sw,
            [...array_keys($validated), ...array_keys($media)],
        );

        return redirect()->route('admin.projects.index')->with('status', __('admin.project_created'));
    }

    /**
     * Display the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $validated = $request->validated();
        $coverImage = $request->file('cover_image');
        $attachmentUploads = $request->file('attachments', []) ?? [];
        $removeCoverImage = (bool) ($validated['remove_cover_image'] ?? false);
        $removeAttachmentIndexes = array_map('intval', $validated['remove_attachments'] ?? []);
        unset($validated['cover_image'], $validated['attachments'], $validated['remove_cover_image'], $validated['remove_attachments']);

        $oldCoverImage = $project->cover_image;
        $currentAttachments = $project->attachments ?? [];
        $removedAttachments = [];
        $remainingAttachments = [];

        foreach ($currentAttachments as $index => $attachment) {
            if (in_array($index, $removeAttachmentIndexes, true)) {
                $removedAttachments[] = $attachment['path'];

                continue;
            }

            $remainingAttachments[] = $attachment;
        }

        $newCoverImage = null;

        if ($coverImage instanceof UploadedFile) {
            $newCoverImage = $coverImage->storePublicly("projects/{$project->slug}/cover", 'public');
            $project->cover_image = $newCoverImage;
        } elseif ($removeCoverImage) {
            $project->cover_image = null;
        }

        $project->attachments = [
            ...$remainingAttachments,
            ...$this->storeAttachments($attachmentUploads, $project->slug),
        ];
        $project->fill($validated);
        $changedFields = array_keys($project->getDirty());
        $project->save();

        $pathsToDelete = $removedAttachments;

        if (($coverImage instanceof UploadedFile || $removeCoverImage) && $oldCoverImage !== null) {
            $pathsToDelete[] = $oldCoverImage;
        }

        Storage::disk('public')->delete($pathsToDelete);

        if ($changedFields !== []) {
            AdminActivity::record($request->user(), 'project_updated', $project, $project->title_sw, $changedFields);
        }

        return redirect()->route('admin.projects.index')->with('status', __('admin.project_updated'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Project $project): RedirectResponse
    {
        $actor = $request->user();
        $projectLabel = $project->title_sw;
        $pathsToDelete = collect($project->attachments ?? [])->pluck('path')->all();
        $pathsToDelete = [...$pathsToDelete, ...$project->items()->whereNotNull('media_path')->pluck('media_path')->all()];

        if ($project->cover_image !== null) {
            $pathsToDelete[] = $project->cover_image;
        }

        $project->delete();
        Storage::disk('public')->delete($pathsToDelete);
        AdminActivity::record($actor, 'project_deleted', $project, $projectLabel, ['deleted']);

        return redirect()->route('admin.projects.index')->with('status', __('admin.project_deleted'));
    }

    /**
     * @param  array<int, UploadedFile>  $files
     * @return array<int, array{name: string, path: string, mime: string}>
     */
    private function storeAttachments(array $files, string $slug): array
    {
        return collect($files)
            ->map(fn (UploadedFile $file): array => [
                'name' => basename(str_replace('\\', '/', $file->getClientOriginalName())),
                'path' => $file->storePublicly("projects/{$slug}/attachments", 'public'),
                'mime' => $file->getMimeType() ?? 'application/octet-stream',
            ])
            ->all();
    }
}
