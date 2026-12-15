<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins';
    protected $primaryKey = 'admin_id';
    public $timestamps = false;

    protected $fillable = ['full_name', 'email', 'password_hash', 'role'];
    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    // The schema stores the hash in "password_hash", not "password".
    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function getNameAttribute(): string
    {
        return $this->full_name;
    }

    /** superadmin and editor may change data; viewer is read-only. */
    public function canEdit(): bool
    {
        return $this->role !== 'viewer';
    }
}
