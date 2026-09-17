<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceCheckInRequest;
use App\Http\Requests\AttendanceCheckOutRequest;
use App\Http\Requests\AttendanceRecordLocationRequest;
use App\Models\Attendance;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct(protected AttendanceService $attendanceService)
    {
        $this->middleware('auth');
    }

    private function ensureEmployeeAccess(): void
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isEmployee()) {
            abort(403, 'Unauthorized access.');
        }
    }

    /**
     * Attendance Dashboard
     */
    public function dashboard(): View|\Illuminate\Http\RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isEmployee()) {
            return redirect()->route('attendance.index');
        }

        $todayAttendance = $this->attendanceService->getOrCreateTodayAttendance($user);

        return view('attendances.dashboard', compact('todayAttendance', 'user'));
    }

    /**
     * Attendance Index (List)
     */
    public function index(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        $query = Attendance::with(['user', 'branch']);
        /** @var User $user */
        $user = Auth::user();

        // Redirect employees to the dashboard
        if ($user->isEmployee()) {
            return redirect()->route('attendance.dashboard');
        }

        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin()) {
                $query->where('branch_id', $user->branch_id);
            } else {
                $query->where('user_id', $user->id);
            }
        }

        if ($request->user_id && ($user->isSuperAdmin() || $user->isBranchAdmin())) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->date) {
            $query->where('date', $request->date);
        }

        if ($request->month && $request->year) {
            $query->whereMonth('date', $request->month)
                  ->whereYear('date', $request->year);
        }

        $attendances = $query->orderBy('date', 'desc')->paginate(15);

        $employees = collect();
        if ($user->isSuperAdmin() || $user->isBranchAdmin()) {
            $employeesQuery = User::where('role', 'employee')->where('status', 'active');
            if (!$user->isSuperAdmin()) {
                $employeesQuery->where('branch_id', $user->branch_id);
            }
            $employees = $employeesQuery->get();
        }

        return view('attendances.index', compact('attendances', 'employees'));
    }

    /**
     * API: Check In
     */
    public function checkIn(AttendanceCheckInRequest $request): JsonResponse
    {
        $this->ensureEmployeeAccess();

        try {
            $attendance = $this->attendanceService->checkIn(
                Auth::user(),
                $request->validated()
            );
            return response()->json(['success' => true, 'attendance' => $attendance]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Check Out
     */
    public function checkOut(AttendanceCheckOutRequest $request): JsonResponse
    {
        $this->ensureEmployeeAccess();

        try {
            $attendance = $this->attendanceService->checkOut(
                Auth::user(),
                $request->validated()
            );
            return response()->json(['success' => true, 'attendance' => $attendance]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Start Break
     */
    public function startBreak(): JsonResponse
    {
        $this->ensureEmployeeAccess();

        try {
            $break = $this->attendanceService->startBreak(Auth::user());
            return response()->json(['success' => true, 'break' => $break]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: End Break
     */
    public function endBreak(): JsonResponse
    {
        $this->ensureEmployeeAccess();

        try {
            /** @var User $user */
            $user = Auth::user();
            $attendance = $this->attendanceService->getActiveAttendance($user);
            if (!$attendance || !$attendance->active_break) {
                throw new \Exception('No active break found');
            }
            
            $break = $this->attendanceService->endBreak($attendance, $attendance->active_break);
            return response()->json(['success' => true, 'break' => $break]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Record Location
     */
    public function recordLocation(AttendanceRecordLocationRequest $request): JsonResponse
    {
        $this->ensureEmployeeAccess();

        try {
            /** @var User $user */
            $user = Auth::user();
            $attendance = $this->attendanceService->getActiveAttendance($user);
            
            if (!$attendance) {
                throw new \Exception('No active check-in found');
            }

            $location = $this->attendanceService->recordLocation($attendance, $request->validated());
            return response()->json([
                'success' => true,
                'location' => $location,
                'distance_travelled' => round($attendance->fresh()->distance_travelled, 2),
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Get Today's Attendance Status
     */
    public function getStatus(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isEmployee()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $attendance = $this->attendanceService->getOrCreateTodayAttendance($user);

        return response()->json([
            'success' => true,
            'attendance' => $attendance->load(['locations', 'breaks']),
            'checked_in' => $attendance->check_in_time !== null,
            'checked_out' => $attendance->check_out_time !== null,
            'on_break' => $attendance->status === 'on_break'
        ]);
    }

    /**
     * API: Get Attendance Route
     */
    public function getRoute(Attendance $attendance): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if (!$user->isSuperAdmin()) {
            if ($user->isBranchAdmin() && $attendance->branch_id !== $user->branch_id) {
                abort(403);
            } elseif ($user->isEmployee() && $attendance->user_id !== $user->id) {
                abort(403);
            }
        }

        return response()->json([
            'success' => true,
            'locations' => $attendance->locations,
            'check_in_time' => $attendance->check_in_time?->toDateTimeString(),
            'check_out_time' => $attendance->check_out_time?->toDateTimeString(),
            'distance_travelled' => $attendance->distance_travelled,
            'status' => $attendance->status,
        ]);
    }

    public function show(Attendance $attendance): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard');
    }

    /**
     * Show the form for creating a new attendance.
     */
    public function create(): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard');
    }

    /**
     * Store a newly created attendance in storage.
     */
    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard')->with('success', 'Attendance updated successfully.');
    }

    /**
     * Show the form for editing the specified attendance.
     */
    public function edit(Attendance $attendance): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard');
    }

    /**
     * Update the specified attendance in storage.
     */
    public function update(Request $request, Attendance $attendance): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard')->with('success', 'Attendance updated successfully.');
    }

    /**
     * Remove the specified attendance from storage.
     */
    public function destroy(Attendance $attendance): \Illuminate\Http\RedirectResponse
    {
        return redirect()->route('attendance.dashboard')->with('success', 'Attendance deleted successfully.');
    }
}
