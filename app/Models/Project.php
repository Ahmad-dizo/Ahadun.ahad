<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['title_sw', 'title_en', 'slug', 'description_sw', 'description_en', 'cover_image', 'attachments', 'is_published'])]
class Project extends Model
{
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'attachments' => 'array',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(ProjectItem::class)->orderBy('sort_order')->orderBy('id');
    }
}
