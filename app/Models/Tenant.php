<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    /** @use HasFactory<\Database\Factories\TenantFactory> */
    use HasFactory;


    protected $fillable = ['name','code', 'settings'];

    protected function casts(): array
    {return ['settings' => 'array'];}

    public function members(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Member::class);
    }


    public function encouters(): array
    {
        return $this->hasMany(Encounter::class);
    }

    
}
