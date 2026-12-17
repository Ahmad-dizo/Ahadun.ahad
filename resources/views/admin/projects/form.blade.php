<form class="admin-project-form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="admin-form-grid">
        <div class="admin-field">
            <label for="title_sw">{{ __('admin.project_title_sw') }}</label>
            <input id="title_sw" name="title_sw" type="text" value="{{ old('title_sw', $project->title_sw) }}" maxlength="255" required>
            @error('title_sw')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="title_en">{{ __('admin.project_title_en') }}</label>
            <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $project->title_en) }}" maxlength="255" required>
            @error('title_en')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field admin-field--wide">
            <label for="slug">{{ __('admin.project_slug') }}</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $project->slug) }}" maxlength="255" pattern="[A-Za-z0-9_-]+" required>
            <p class="admin-field-hint">{{ __('admin.project_slug_hint') }}</p>
            @error('slug')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="description_sw">{{ __('admin.project_description_sw') }}</label>
            <textarea id="description_sw" name="description_sw" rows="6" maxlength="5000" required>{{ old('description_sw', $project->description_sw) }}</textarea>
            @error('description_sw')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="description_en">{{ __('admin.project_description_en') }}</label>
            <textarea id="description_en" name="description_en" rows="6" maxlength="5000" required>{{ old('description_en', $project->description_en) }}</textarea>
            @error('description_en')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field admin-field--wide">
            <label for="cover_image">{{ __('admin.project_cover_image') }}</label>
            <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp">
            <p class="admin-field-hint">{{ __('admin.project_cover_image_hint') }}</p>
            @error('cover_image')<p class="admin-error">{{ $message }}</p>@enderror
            @if ($project->cover_image)
                <div class="admin-media-existing">
                    <img src="{{ asset('storage/'.$project->cover_image) }}" alt="{{ __('admin.project_cover_image') }}">
                    @if ($formMethod !== 'POST')
                        <label class="admin-checkbox"><input type="checkbox" name="remove_cover_image" value="1"><span>{{ __('admin.remove_cover_image') }}</span></label>
                    @endif
                </div>
            @endif
        </div>
        <div class="admin-field admin-field--wide">
            <label for="attachments">{{ __('admin.project_attachments') }}</label>
            <input id="attachments" name="attachments[]" type="file" accept="image/jpeg,image/png,image/webp,application/pdf,audio/mpeg,audio/mp4,audio/wav,video/mp4,video/webm" multiple>
            <p class="admin-field-hint">{{ __('admin.project_attachments_hint') }}</p>
            @error('attachments')<p class="admin-error">{{ $message }}</p>@enderror
            @error('attachments.*')<p class="admin-error">{{ $message }}</p>@enderror
            @if ($project->attachments)
                <ul class="admin-attachment-list">
                    @foreach ($project->attachments as $index => $attachment)
                        <li>
                            <a href="{{ asset('storage/'.$attachment['path']) }}" target="_blank" rel="noopener">{{ $attachment['name'] }}</a>
                            @if ($formMethod !== 'POST')
                                <label class="admin-checkbox"><input type="checkbox" name="remove_attachments[]" value="{{ $index }}"><span>{{ __('admin.remove_attachment') }}</span></label>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <label class="admin-checkbox">
        <input type="hidden" name="is_published" value="0">
        <input name="is_published" type="checkbox" value="1" @checked(old('is_published', $project->is_published))>
        <span>{{ __('admin.published') }}</span>
    </label>
    @error('is_published')<p class="admin-error">{{ $message }}</p>@enderror

    <div class="admin-form-actions">
        <button class="admin-action" type="submit">{{ $formMethod === 'POST' ? __('admin.create_project') : __('admin.save_changes') }}</button>
        <a class="admin-back-link" href="{{ route('admin.projects.index') }}">{{ __('admin.cancel') }}</a>
    </div>
</form>
