<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'branch_id', 'date', 'check_in_time', 'check_out_time',
        'status', 'notes', 'check_in_latitude', 'check_in_longitude',
        'check_out_latitude', 'check_out_longitude', 'check_in_address',
        'check_out_address', 'check_in_accuracy', 'check_out_accuracy',
        'check_in_ip', 'check_in_device', 'check_in_browser', 'check_in_os',
        'check_in_battery', 'check_in_network_type', 'check_in_mock_location',
        'check_out_ip', 'check_out_device', 'check_out_browser', 'check_out_os',
        'working_minutes', 'break_minutes', 'distance_travelled'
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime:H:i:s',
        'check_out_time' => 'datetime:H:i:s',
        'check_in_latitude' => 'decimal:7',
        'check_in_longitude' => 'decimal:7',
        'check_out_latitude' => 'decimal:7',
        'check_out_longitude' => 'decimal:7',
        'check_in_accuracy' => 'integer',
        'check_out_accuracy' => 'integer',
        'check_in_mock_location' => 'boolean',
        'working_minutes' => 'integer',
        'break_minutes' => 'integer',
        'distance_travelled' => 'float',
        'total_hours' => 'decimal:2',
    ];

    public function getTotalHoursAttribute($value)
    {
        if ($value !== null) {
            return $value;
        }

        if ($this->working_minutes !== null) {
            return round($this->working_minutes / 60, 2);
        }

        return 0;
    }

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(AttendanceLocation::class)->orderBy('recorded_at');
    }

    public function breaks(): HasMany
    {
        return $this->hasMany(AttendanceBreak::class)->orderBy('break_start');
    }

    public function getActiveBreakAttribute()
    {
        return $this->breaks()->whereNull('break_end')->first();
    }
}
