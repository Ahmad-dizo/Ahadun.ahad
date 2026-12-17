<form class="admin-project-form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data" data-project-item-form>
    @csrf
    @if ($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="admin-form-grid">
        <div class="admin-field admin-field--wide">
            <label for="type">{{ __('admin.item_type') }}</label>
            <select id="type" name="type" required>
                @foreach (['audio', 'article', 'image', 'document', 'link'] as $type)
                    <option value="{{ $type }}" @selected(old('type', $item->type ?: 'article') === $type)>{{ __('admin.item_type_'.$type) }}</option>
                @endforeach
            </select>
            <p class="admin-field-hint">{{ __('admin.item_type_hint') }}</p>
            @error('type')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="title_sw">{{ __('admin.item_title_sw') }}</label>
            <input id="title_sw" name="title_sw" type="text" value="{{ old('title_sw', $item->title_sw) }}" maxlength="255" required>
            @error('title_sw')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="title_en">{{ __('admin.item_title_en') }}</label>
            <input id="title_en" name="title_en" type="text" value="{{ old('title_en', $item->title_en) }}" maxlength="255" required>
            @error('title_en')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="description_sw">{{ __('admin.item_description_sw') }}</label>
            <textarea id="description_sw" name="description_sw" rows="3" maxlength="1000">{{ old('description_sw', $item->description_sw) }}</textarea>
            @error('description_sw')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="description_en">{{ __('admin.item_description_en') }}</label>
            <textarea id="description_en" name="description_en" rows="3" maxlength="1000">{{ old('description_en', $item->description_en) }}</textarea>
            @error('description_en')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field" data-item-field="body">
            <label for="body_sw">{{ __('admin.item_body_sw') }}</label>
            <textarea id="body_sw" name="body_sw" rows="8" maxlength="50000">{{ old('body_sw', $item->body_sw) }}</textarea>
            <p class="admin-field-hint">{{ __('admin.item_body_hint') }}</p>
            @error('body_sw')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field" data-item-field="body">
            <label for="body_en">{{ __('admin.item_body_en') }}</label>
            <textarea id="body_en" name="body_en" rows="8" maxlength="50000">{{ old('body_en', $item->body_en) }}</textarea>
            @error('body_en')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field admin-field--wide" data-item-field="media">
            <label for="media_file">{{ __('admin.item_media') }}</label>
            <input id="media_file" name="media_file" type="file" accept="audio/mpeg,audio/mp4,audio/wav,image/jpeg,image/png,image/webp,application/pdf" data-existing-media="{{ str_starts_with($item->media_mime ?? '', 'audio/') ? 'audio' : (str_starts_with($item->media_mime ?? '', 'image/') ? 'image' : (($item->media_mime ?? '') === 'application/pdf' ? 'pdf' : '')) }}">
            <p class="admin-field-hint">{{ __('admin.item_media_hint') }}</p>
            @error('media_file')<p class="admin-error">{{ $message }}</p>@enderror
            @if ($item->media_path)
                <div class="admin-item-current-media">
                    @if (str_starts_with($item->media_mime ?? '', 'image/'))
                        <img src="{{ asset('storage/'.$item->media_path) }}" alt="{{ __('admin.item_current_media') }}">
                    @elseif (str_starts_with($item->media_mime ?? '', 'audio/'))
                        <audio controls preload="none" src="{{ asset('storage/'.$item->media_path) }}"></audio>
                    @else
                        <a href="{{ asset('storage/'.$item->media_path) }}" target="_blank" rel="noopener">{{ __('admin.item_current_media') }}</a>
                    @endif
                    @if ($formMethod !== 'POST')
                        <label class="admin-checkbox"><input type="checkbox" name="remove_media" value="1"><span>{{ __('admin.remove_media') }}</span></label>
                    @endif
                </div>
            @endif
        </div>
        <div class="admin-field admin-field--wide" data-item-field="external">
            <label for="external_url">{{ __('admin.item_link') }}</label>
            <input id="external_url" name="external_url" type="url" value="{{ old('external_url', $item->external_url) }}" maxlength="2048">
            @error('external_url')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
        <div class="admin-field">
            <label for="sort_order">{{ __('admin.item_order') }}</label>
            <input id="sort_order" name="sort_order" type="number" min="0" max="99999" value="{{ old('sort_order', $item->sort_order ?? 0) }}" required>
            @error('sort_order')<p class="admin-error">{{ $message }}</p>@enderror
        </div>
    </div>

    <label class="admin-checkbox">
        <input type="hidden" name="is_published" value="0">
        <input name="is_published" type="checkbox" value="1" @checked(old('is_published', $item->is_published))>
        <span>{{ __('admin.published') }}</span>
    </label>
    @error('is_published')<p class="admin-error">{{ $message }}</p>@enderror

    <div class="admin-form-actions">
        <button class="admin-action" type="submit">{{ $formMethod === 'POST' ? __('admin.create_project_item') : __('admin.save_changes') }}</button>
        <a class="admin-back-link" href="{{ route('admin.projects.items.index', $project) }}">{{ __('admin.cancel') }}</a>
    </div>
</form>
