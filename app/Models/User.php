<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasFactory;

    protected $fillable = ['name','email','password','phone','role'];
    protected $hidden = ['password','remember_token'];

    public function projects(): HasMany { return $this->hasMany(Project::class, 'created_by'); }
    public function tasks(): HasMany { return $this->hasMany(Task::class, 'assigned_to'); }
    public function comments(): HasMany { return $this->hasMany(Comment::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isManager(): bool { return $this->role === 'manager'; }
}
