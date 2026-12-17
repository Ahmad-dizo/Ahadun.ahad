<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['visitor_hash', 'visit_date', 'page_views'])]
class SiteVisit extends Model
{
    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'page_views' => 'integer',
        ];
    }
}
