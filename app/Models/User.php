<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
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


    public function hasRole(string ...$roles): bool
    {
        $currentRole = strtoupper((string) $this->role);

        foreach ($roles as $role) {
            if ($currentRole === strtoupper($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermission(string $module, string $action): bool
    {
        $actions = [
            'view' => 'can_view',
            'create' => 'can_create',
            'update' => 'can_update',
            'delete' => 'can_delete',
            'lock_number_date' => 'can_lock_number_date',
        ];

        $column = $actions[$action] ?? null;

        if ($column === null) {
            return false;
        }

        // Administrator memiliki seluruh hak akses.
        if ($this->hasRole('ADMINISTRATOR')) {
            return true;
        }

        return (bool) RolePermission::query()
            ->where('role', strtoupper((string) $this->role))
            ->where('module', strtolower(trim($module)))
            ->value($column);
    }

}
