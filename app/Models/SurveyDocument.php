<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyDocument extends Model
{
    /**
     * File extensions treated as AutoCAD drawings.
     * Shared in one place so TicketController and SurveyDocumentController
     * can't drift out of sync on what counts as a CAD file.
     */
    public const CAD_EXTENSIONS = ['dwg', 'dxf'];

    protected $fillable = [
        'ticket_id',
        'uploaded_by',
        'branch_id',
        'file_type',
        'type',
        'file_path',
        'file_name',
        'file_size',
        'description',
        'is_finalized',
        'finalized_by',
        'finalized_at',
    ];

    protected $casts = [
        // FIX: file_size is now always stored as raw bytes (see TicketController /
        // SurveyDocumentController). Casting to int keeps that consistent even if
        // older rows still hold a "x.xx MB" string from before the fix.
        'file_size' => 'integer',
        'is_finalized'  => 'boolean',
        'finalized_at'  => 'datetime',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * User who uploaded the document
     */
    public function uploadedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Whether this document is an AutoCAD drawing (.dwg / .dxf).
     */
    public function isCadDrawing(): bool
    {
        return in_array(strtolower($this->file_type), self::CAD_EXTENSIONS, true);
    }

    public function finalizedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }
}
