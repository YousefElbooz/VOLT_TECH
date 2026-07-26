<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'title',
        'body',
        'data',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isRead(): bool
    {
        return $this->read_at !== null;
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    /**
     * Send a notification to a specific user.
     */
    public static function send(int $userId, string $type, string $title, string $body, array $data = [])
    {
        return static::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'data' => $data,
        ]);
    }

    /**
     * Send a notification to all users with a given role.
     */
    public static function sendToRole(string $roleName, string $type, string $title, string $body, array $data = [])
    {
        $users = User::role($roleName)->get();
        foreach ($users as $user) {
            static::send($user->id, $type, $title, $body, $data);
        }
    }
}
