<?php

namespace App\Models;

use Database\Factories\AdminActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['actor_id', 'actor_name', 'actor_email', 'event', 'subject_type', 'subject_id', 'subject_label', 'changed_fields'])]
class AdminActivity extends Model
{
    /** @use HasFactory<AdminActivityFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'changed_fields' => 'array',
        ];
    }

    /**
     * @param  array<int, string>  $changedFields
     */
    public static function record(
        User $actor,
        string $event,
        ?Model $subject = null,
        ?string $subjectLabel = null,
        array $changedFields = [],
    ): self {
        return self::query()->create([
            'actor_id' => $actor->getKey(),
            'actor_name' => $actor->name,
            'actor_email' => $actor->email,
            'event' => $event,
            'subject_type' => $subject === null ? null : class_basename($subject),
            'subject_id' => $subject?->getKey(),
            'subject_label' => $subjectLabel,
            'changed_fields' => array_values(array_unique($changedFields)),
        ]);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
