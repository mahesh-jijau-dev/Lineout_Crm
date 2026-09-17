<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use App\Models\AttendanceLocation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AttendanceService
{
    private const MAX_ACCEPTABLE_ACCURACY = 100; // meters
    private const MIN_MOVEMENT_METERS = 15; // meters
    private const MAX_REASONABLE_SPEED_KMH = 220; // km/h

    /**
     * Get today's attendance for a user if it exists.
     */
    public function getTodayAttendance(User $user): ?Attendance
    {
        return Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today()->toDateString())
            ->first();
    }

    /**
     * Get an active checked-in attendance for a user.
     */
    public function getActiveAttendance(User $user): ?Attendance
    {
        return Attendance::where('user_id', $user->id)
            ->whereDate('date', Carbon::today()->toDateString())
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->first();
    }

    /**
     * Get today's attendance for a user or create if it doesn't exist.
     */
    public function getOrCreateTodayAttendance(User $user): Attendance
    {
        return Attendance::firstOrCreate(
            ['user_id' => $user->id, 'date' => Carbon::today()->toDateString()],
            ['branch_id' => $user->branch_id, 'status' => 'not_checked_in']
        );
    }

    /**
     * Check in user
     */
    public function checkIn(User $user, array $data): Attendance
    {
        $attendance = $this->getOrCreateTodayAttendance($user);

        if ($attendance->check_in_time) {
            throw new \Exception('Already checked in');
        }

        $now = Carbon::now();

        return DB::transaction(function () use ($attendance, $data, $now) {
            $attendance->update([
                'check_in_time' => $now->toDateTimeString(),
                'check_in_latitude' => $data['latitude'] ?? null,
                'check_in_longitude' => $data['longitude'] ?? null,
                'check_in_address' => $data['address'] ?? null,
                'check_in_accuracy' => $data['accuracy'] ?? null,
                'check_in_ip' => request()->ip(),
                'check_in_device' => $data['device'] ?? null,
                'check_in_browser' => $data['browser'] ?? null,
                'check_in_os' => $data['os'] ?? null,
                'check_in_battery' => $data['battery'] ?? null,
                'check_in_network_type' => $data['network_type'] ?? null,
                'check_in_mock_location' => $data['mock_location'] ?? false,
                'status' => 'checked_in'
            ]);

            // Record first location if available, but do not block check-in for a weak initial GPS fix.
            if (isset($data['latitude']) && isset($data['longitude'])) {
                try {
                    $this->recordLocation($attendance, $data);
                } catch (\Exception $e) {
                    Log::warning('Attendance check-in location rejected', [
                        'attendance_id' => $attendance->id,
                        'user_id' => $attendance->user_id,
                        'reason' => $e->getMessage(),
                        'data' => $data,
                    ]);
                }
            }

            return $attendance;
        });
    }

    /**
     * Check out user
     */
    public function checkOut(User $user, array $data): Attendance
    {
        $attendance = $this->getTodayAttendance($user);

        if (!$attendance || !$attendance->check_in_time) {
            throw new \Exception('Need to check in first');
        }

        if ($attendance->check_out_time) {
            throw new \Exception('Already checked out');
        }

        // End any active break first
        if ($attendance->active_break) {
            $this->endBreak($attendance, $attendance->active_break);
        }

        $checkOut = Carbon::now();
        $checkIn = Carbon::parse($attendance->check_in_time);
        $totalWorkingMinutes = $checkOut->diffInMinutes($checkIn);
        $totalBreakMinutes = $attendance->breaks()->whereNotNull('break_end')->sum('duration');
        $workingMinutes = max(0, $totalWorkingMinutes - $totalBreakMinutes);

        // Calculate distance travelled
        $distanceTravelled = $this->calculateDistance($attendance);

        $attendance->update([
            'check_out_time' => $checkOut->toDateTimeString(),
            'check_out_latitude' => $data['latitude'] ?? null,
            'check_out_longitude' => $data['longitude'] ?? null,
            'check_out_address' => $data['address'] ?? null,
            'check_out_accuracy' => $data['accuracy'] ?? null,
            'check_out_ip' => request()->ip(),
            'check_out_device' => $data['device'] ?? null,
            'check_out_browser' => $data['browser'] ?? null,
            'check_out_os' => $data['os'] ?? null,
            'working_minutes' => $workingMinutes,
            'break_minutes' => $totalBreakMinutes,
            'distance_travelled' => $distanceTravelled,
            'total_hours' => round($workingMinutes / 60, 2),
            'status' => 'checked_out'
        ]);

        return $attendance;
    }

    /**
     * Start a break
     */
    public function startBreak(User $user): AttendanceBreak
    {
        $attendance = $this->getActiveAttendance($user);

        if (!$attendance) {
            throw new \Exception('Need to check in first');
        }

        if ($attendance->active_break) {
            throw new \Exception('Already on break');
        }

        $break = $attendance->breaks()->create([
            'break_start' => Carbon::now()
        ]);

        $attendance->update(['status' => 'on_break']);

        return $break;
    }

    /**
     * End a break
     */
    public function endBreak(Attendance $attendance, AttendanceBreak $break): AttendanceBreak
    {
        $breakEnd = Carbon::now();
        // Ensure duration is never negative (max with 0)
        $duration = max(0, (int)$breakEnd->diffInMinutes($break->break_start));

        $break->update([
            'break_end' => $breakEnd,
            'duration' => $duration
        ]);

        // Update total break minutes
        $totalBreakMinutes = $attendance->breaks()->whereNotNull('break_end')->sum('duration');
        $attendance->update([
            'break_minutes' => $totalBreakMinutes,
            'status' => 'checked_in'
        ]);

        return $break;
    }

    /**
     * Record a location point
     */
    public function recordLocation(Attendance $attendance, array $data): AttendanceLocation
    {
        $latitude = (float) $data['latitude'];
        $longitude = (float) $data['longitude'];
        $accuracy = isset($data['accuracy']) ? (float) $data['accuracy'] : null;
        $speed = isset($data['speed']) ? (float) $data['speed'] : null;
        $heading = isset($data['heading']) ? (float) $data['heading'] : null;
        $battery = isset($data['battery']) ? (int) $data['battery'] : null;
        $network = $data['network'] ?? null;

        if ($accuracy === null || $accuracy > self::MAX_ACCEPTABLE_ACCURACY) {
            $this->logRejectedLocation($attendance, $data, 'poor_accuracy');
            throw new \Exception('Location accuracy is too low. Please wait for a stronger GPS signal.');
        }

        $lastLocation = $attendance->locations()->orderBy('recorded_at', 'desc')->first();
        $distance = 0;

        if ($lastLocation) {
            $distance = $this->calculateDistanceBetweenPoints(
                $lastLocation->latitude,
                $lastLocation->longitude,
                $latitude,
                $longitude
            );

            $elapsedSeconds = max(1, Carbon::now()->diffInSeconds($lastLocation->recorded_at));
            $computedSpeedKmh = ($distance / $elapsedSeconds) * 3600;

            if ($distance < self::MIN_MOVEMENT_METERS) {
                $this->logRejectedLocation($attendance, $data, 'duplicate_or_no_movement');
                throw new \Exception('No significant movement detected.');
            }

            if ($computedSpeedKmh > self::MAX_REASONABLE_SPEED_KMH || ($speed !== null && $speed > self::MAX_REASONABLE_SPEED_KMH)) {
                $this->logRejectedLocation($attendance, $data, 'impossible_jump');
                throw new \Exception('GPS jump detected. Please wait for a stable signal.');
            }
        }

        if ($attendance->distance_travelled === null) {
            $attendance->distance_travelled = 0;
            $attendance->saveQuietly();
        }

        $location = $attendance->locations()->create([
            'user_id' => $attendance->user_id,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'address' => $data['address'] ?? null,
            'accuracy' => $accuracy,
            'speed' => $speed,
            'heading' => $heading,
            'battery' => $battery,
            'network' => $network,
            'recorded_at' => Carbon::now()
        ]);

        if ($distance > 0) {
            $attendance->increment('distance_travelled', $distance);
            $attendance->refresh();
        }

        return $location;
    }

    /**
     * Calculate total distance travelled between location points (Haversine formula)
     */
    private function calculateDistance(Attendance $attendance): float
    {
        $locations = $attendance->locations()->orderBy('recorded_at')->get();
        if ($locations->count() < 2) {
            return 0;
        }

        $totalDistance = 0;

        for ($i = 0; $i < $locations->count() - 1; $i++) {
            $totalDistance += $this->calculateDistanceBetweenPoints(
                $locations[$i]->latitude,
                $locations[$i]->longitude,
                $locations[$i + 1]->latitude,
                $locations[$i + 1]->longitude
            );
        }

        return round($totalDistance, 2);
    }

    private function calculateDistanceBetweenPoints(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371; // in km

        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        $latDiff = $lat2 - $lat1;
        $lonDiff = $lon2 - $lon1;

        $a = sin($latDiff / 2) * sin($latDiff / 2) +
             cos($lat1) * cos($lat2) *
             sin($lonDiff / 2) * sin($lonDiff / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    private function logRejectedLocation(Attendance $attendance, array $data, string $reason): void
    {
        Log::warning('Attendance GPS location rejected', [
            'attendance_id' => $attendance->id,
            'user_id' => $attendance->user_id,
            'lat' => $data['latitude'] ?? null,
            'lng' => $data['longitude'] ?? null,
            'accuracy' => $data['accuracy'] ?? null,
            'speed' => $data['speed'] ?? null,
            'reason' => $reason,
        ]);
    }
}
