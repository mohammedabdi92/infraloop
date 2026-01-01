<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'message',
        'service_interest',
        'status',
        'ip_address',
        'user_agent',
        'contacted_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'contacted_at' => 'datetime',
    ];

    /**
     * Status constants.
     */
    const STATUS_NEW = 'new';
    const STATUS_CONTACTED = 'contacted';
    const STATUS_CONVERTED = 'converted';
    const STATUS_CLOSED = 'closed';
}
