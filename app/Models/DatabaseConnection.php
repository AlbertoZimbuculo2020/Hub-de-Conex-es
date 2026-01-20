<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DatabaseConnection extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'connection_name',
        'driver',
        'host',
        'port',
        'database',
        'username',
        'password',
        'is_active',
        'last_connected_at',
    ];

    protected $casts = [
        'password' => 'encrypted',
        'is_active' => 'boolean',
        'last_connected_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
