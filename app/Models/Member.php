<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Member extends Authenticatable
{
    protected $table = 'members';
    protected $primaryKey = 'member_id';
    public $timestamps = false;

    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'password_hash'];
    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return ['joined_on' => 'date', 'is_active' => 'boolean'];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'member_id', 'member_id');
    }
}
