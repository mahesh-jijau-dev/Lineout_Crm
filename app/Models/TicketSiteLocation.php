<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSiteLocation extends Model
{
    protected $fillable = [
        'ticket_id',
        'marked_by',
        'latitude',
        'longitude',
        'address',
        'marked_at',
    ];

    protected $casts = [
        'marked_at' => 'datetime',
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function markedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'marked_by');
    }

    /**
     * Ready-made Google Maps URL
     */
    public function getGoogleMapsUrlAttribute(): string
    {
        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }
}