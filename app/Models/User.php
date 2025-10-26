<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    const ROLE_PENDING = null;
    const ROLE_USER = 'user';
    const ROLE_ANALYST = 'analyst';
    const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'fio',
        'email',
        'password',
        'role',
        'is_blocked',
    ];

    protected $hidden = [
        'password',
    ];

    public function isAdmin()
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isAnalyst()
    {
        return $this->role === self::ROLE_ANALYST;
    }

    public function isUser()
    {
        return $this->role === self::ROLE_USER;
    }

    public function isPending()
    {
        return $this->role === self::ROLE_PENDING;
    }

    public function isActive()
    {
        return !$this->isPending() && !$this->is_blocked;
    }

    public function isBlocked()
    {
        return $this->is_blocked ?? false;
    }

    public function hasAccess($role)
    {
        if ($this->isPending()) return false;
        
        if ($this->isAdmin()) {
            return true;
        }
        
        return $this->role === $role;
    }

    // Связь с проектами (для аналитики)
    public function projects()
    {
        return $this->hasMany(\App\Models\Project::class, 'manager_id');
    }
}
