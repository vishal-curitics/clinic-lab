<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use DomainException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;


class Note extends Model
{
    /** @use HasFactory<\Database\Factories\NoteFactory> */
    use HasFactory;
    use BelongsToTenant;
    protected $fillable = ['body', 'notable_type', 'notable_id', 'created_by'];

    public function notable(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function booted(): void
    {
        static::creating(function (Note $note): void {
            $parent = $note->notable;

            if ($parent === null) {
                throw new DomainException('A note needs a parent you can access.');
            }

            $note->tenant_id = $parent->getAttribute('tenant_id');
            $note->created_by ??= Auth::id();
        });
    }

}
