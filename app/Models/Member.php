<?php

namespace App\Models;

use App\Enums\MemberStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Casts\Attribute;
use App\Models\Note;
use App\Models\Concerns\BelongsToTenant;


class Member extends Model
{
    // use BelongsToTenant;
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'mrn',
        'first_name',
        'last_name',
        'dob',
        // 'status',
        // 'meta',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'status' => MemberStatus::class,
            'meta' => 'array',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Member $member): void {
            $member->uuid ??= (string) Str::uuid();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounterDiagnoses(): HasManyThrough
    {
        return $this->hasManyThrough(EncounterDiagnosis::class, Encounter::class);
    }
    /** @return Attribute<string, never> */
    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => trim("{$this->first_name} {$this->last_name}"));
    }


    protected function mrn(): Attribute
    {
        return Attribute::set(fn (?string $value): ?string => $value === null ? null : strtoupper(trim($value)));
    }

    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string'],
            'last_name' => ['required', 'string'],
            'dob' => ['nullable', 'date'],
        ];
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class);
    }

    public function notes(): MorphMany
    {
        return $this->morphMany(Note::class, 'notable');
    }
}
