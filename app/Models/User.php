<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function getCompletedTasksCount(): int
    {
        return $this->tasks()->where('status', Task::STATUS_COMPLETED)->count();
    }

    public function getPendingTasksCount(): int
    {
        return $this->tasks()->where('status', Task::STATUS_PENDING)->count();
    }

    public function getInProgressTasksCount(): int
    {
        return $this->tasks()->where('status', Task::STATUS_IN_PROGRESS)->count();
    }
}