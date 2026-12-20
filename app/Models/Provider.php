<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Provider extends Model
{
    use HasFactory;                                       
    protected $fillable = ['npi', 'first_name', 'last_name', 'speciality', 'is_active'];

    public function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function encounters(): HasMany
    {
        return $this->hasMany(Encounter::class);
    }
}
