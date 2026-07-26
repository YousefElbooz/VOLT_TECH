<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'role', // TinyInteger fallback: 0 = Customer, 1 = Admin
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
            'role' => 'integer',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('super_admin') || $this->hasRole('admin') || (int) $this->role === 1;
    }

    public function isStaff(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'moderator', 'head_moderator', 'stock_manager', 'boxing', 'delivery', 'head_delivery']);
    }

    public function getDashboardRoute(): string
    {
        if ($this->hasRole(['super_admin', 'admin'])) {
            return route('admin.dashboard');
        }
        if ($this->hasRole(['moderator', 'head_moderator'])) {
            return route('staff.moderator.dashboard');
        }
        if ($this->hasRole('stock_manager')) {
            return route('staff.stock.dashboard');
        }
        if ($this->hasRole('boxing')) {
            return route('staff.boxing.dashboard');
        }
        if ($this->hasRole(['delivery', 'head_delivery'])) {
            return route('staff.delivery.dashboard');
        }
        
        return route('shop');
    }

    public function getNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function activities()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function appNotifications()
    {
        return $this->hasMany(\App\Models\Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->appNotifications()->whereNull('read_at');
    }

    public function cancellationRequests()
    {
        return $this->hasMany(CancellationRequest::class, 'requested_by');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
