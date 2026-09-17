<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketClosingForm extends Model
{
    protected $fillable = [
        'ticket_id',
        'client_name',
        'survey_completion_date',
        'supervisor_id',
        'assistant_id',
        'vehicle_name',
        
        'excavation_columns', 'excavation_notes',
        'pcc_columns',        'pcc_notes',
        'footing_columns',    'footing_notes',
        'plinth_columns',     'plinth_notes',
        'floors_columns',     'floors_notes',
        
        'payment_mode',
        'cash_amount',
        'online_amount',
        'final_amount',
        'collected_amount',
        
        'customer_confirmation',
        'architect_design_path',
        'closing_remarks',
        'closed_at',
    ];

    protected $casts = [
        'survey_completion_date' => 'date',
        'closed_at' => 'datetime',
        'cash_amount' => 'decimal:2',
        'online_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'collected_amount' => 'decimal:2',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function assistant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assistant_id');
    }
}