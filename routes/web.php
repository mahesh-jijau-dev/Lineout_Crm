<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\FollowupController;
use App\Http\Controllers\ConfirmationController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\SurveyDocumentController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveController;

// Route::get('/', function () {
//     if (Auth::check()) {
//         return redirect()->route('dashboard');
//     }
//     return redirect()->route('login');
// });

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('landing');
})->name('landing');

// Public Pages
Route::view('/privacy-policy', 'privacy-policy')->name('privacy-policy');
Route::view('/delete-account', 'delete-account')->name('delete-account');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Branches (Super Admin Only)
    Route::middleware('super_admin')->group(function () {
        Route::resource('branches', BranchController::class);
    });

    // Leads
    Route::middleware('employee')->group(function () {
        Route::resource('leads', LeadController::class);
        Route::resource('followups', FollowupController::class);
        Route::resource('confirmations', ConfirmationController::class);
        Route::post('/confirmations/{confirmation}/action', [ConfirmationController::class, 'markAction'])->name('confirmations.mark-action');
        Route::get('/confirmations/pdf/download', [ConfirmationController::class, 'downloadPdf'])->name('confirmations.download-pdf');
        Route::get('/api/confirmations/pending-count', [ConfirmationController::class, 'getPendingCount'])->name('confirmations.pending-count');
    });

    // Tickets
    Route::middleware('employee')->group(function () {
        Route::resource('tickets', TicketController::class);
        Route::get('/tickets/kanban/view', [TicketController::class, 'kanban'])->name('tickets.kanban');
        Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
        Route::get('/tickets/{ticket}/close-form', [TicketController::class, 'closeForm'])->name('tickets.close-form');
        Route::post('/tickets/{ticket}/close', [TicketController::class, 'close'])->name('tickets.close');
        Route::get('/tickets/{ticket}/close-form/print', [TicketController::class, 'printClosingForm'])->name('tickets.close-form.print');
        Route::get('/tickets/{ticket}/close-form/pdf', [TicketController::class, 'downloadClosingFormPdf'])->name('tickets.close-form.pdf');

        Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
        Route::get('/invoices/{invoice}/preview', [InvoiceController::class, 'preview'])->name('invoices.preview');
        Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'downloadPdf'])->name('invoices.download');
        Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');

        // FIX: this route was missing - TicketController::uploadDocument() existed in the
        // controller (with the branch/assignment auth check + admin<->employee notification
        // logic) but had no route pointing to it, so it could never actually be called.
        Route::post('/tickets/{ticket}/upload-document', [TicketController::class, 'uploadDocument'])->name('tickets.upload-document');

        // Survey Documents
        Route::post('/tickets/{ticket}/documents', [SurveyDocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/download', [SurveyDocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [SurveyDocumentController::class, 'destroy'])->name('documents.destroy');
        Route::patch('documents/{document}/finalize', [SurveyDocumentController::class, 'finalize'])
            ->name('documents.finalize');
        //location
        Route::post('tickets/{ticket}/mark-location', [TicketController::class, 'markSiteLocation'])
            ->name('tickets.markLocation');
    });

    // Employees
    Route::middleware('branch_admin')->group(function () {
        Route::resource('employees', EmployeeController::class);
    });

    // Tasks
    Route::middleware('employee')->group(function () {
        Route::resource('tasks', TaskController::class);
    });

    // Expenses
    Route::middleware(['auth'])->group(function () {
        Route::resource('expenses', ExpenseController::class);
    });

    // Accounts & Collections (Only Super Admin and Branch Admin)
    Route::middleware(['auth', 'branch_admin'])->group(function () {
        Route::resource('accounts', AccountController::class, ['only' => ['index', 'show', 'destroy']]);
        Route::get('/accounts/{account}/collection', [AccountController::class, 'addCollection'])->name('accounts.add-collection');
        Route::post('/accounts/{account}/collection', [AccountController::class, 'storeCollection'])->name('accounts.store-collection');
    });

    // Targets & Incentives (Only Super Admin and Branch Admin)
    Route::middleware(['auth', 'branch_admin'])->group(function () {
        Route::resource('targets', TargetController::class);
        Route::post('/targets/{target}/calculate-incentives', [TargetController::class, 'calculateIncentives'])->name('targets.calculate-incentives');
    });

    // Notifications
    Route::middleware('auth')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/api/notifications/unread', [NotificationController::class, 'getUnread'])->name('notifications.unread');
        Route::post('/notifications/{notification}/mark', [NotificationController::class, 'mark'])->name('notifications.mark');
        Route::post('/notifications/mark-all', [NotificationController::class, 'markAll'])->name('notifications.mark-all');
        Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        // Profile
        Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
        Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    });

    // API: Get employees by branch
    Route::middleware('auth')->get('/api/branches/{branch}/employees', function (\App\Models\Branch $branch) {
        return response()->json(
            $branch->employees()
                ->where('role', 'employee')
                ->where('status', 'active')
                ->select('id', 'name')
                ->get()
        );
    });

    // Reports (Only Super Admin and Branch Admin)
    Route::middleware(['auth', 'branch_admin'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/leads', [ReportController::class, 'leads'])->name('reports.leads');
        Route::get('/reports/tickets', [ReportController::class, 'tickets'])->name('reports.tickets');
        Route::get('/reports/collections', [ReportController::class, 'collections'])->name('reports.collections');
        Route::get('/reports/expenses', [ReportController::class, 'expenses'])->name('reports.expenses');
        Route::get('/reports/performance', [ReportController::class, 'performance'])->name('reports.performance');
        Route::get('/reports/accounts', [ReportController::class, 'accounts'])->name('reports.accounts');
        Route::get('/reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
        // Attendance Reports
        Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
    });

    // Attendance
    Route::get('/attendance/dashboard', [AttendanceController::class, 'dashboard'])->name('attendance.dashboard');
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::resource('attendances', AttendanceController::class);

    // Attendance API Endpoints (new)
    Route::prefix('api/attendance')->middleware(['auth', 'employee_only'])->group(function () {
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('api.attendances.check-in')->middleware('throttle:20,1');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('api.attendances.check-out')->middleware('throttle:20,1');
        Route::post('/start-break', [AttendanceController::class, 'startBreak'])->name('api.attendances.start-break')->middleware('throttle:20,1');
        Route::post('/end-break', [AttendanceController::class, 'endBreak'])->name('api.attendances.end-break')->middleware('throttle:20,1');
        Route::post('/record-location', [AttendanceController::class, 'recordLocation'])->name('api.attendances.record-location')->middleware('throttle:60,1');
        Route::get('/status', [AttendanceController::class, 'getStatus'])->name('api.attendances.status')->middleware('throttle:60,1');
    });

    Route::prefix('api/attendance')->middleware(['auth'])->group(function () {
        Route::get('/{attendance}/route', [AttendanceController::class, 'getRoute'])->name('api.attendances.route');
    });

    // Stats API for dashboards
    Route::prefix('api/stats')->middleware(['auth'])->group(function () {
        Route::get('/collections-by-branch', [App\Http\Controllers\StatsController::class, 'collectionsByBranch'])->name('api.stats.collections-by-branch');
        Route::get('/sales-by-month', [App\Http\Controllers\StatsController::class, 'salesByMonth'])->name('api.stats.sales-by-month');
    });

    // Backward-compatible routes (old)
    Route::middleware(['auth', 'employee_only'])->group(function () {
        Route::post('/attendances/check-in', [AttendanceController::class, 'checkIn'])->name('attendances.check-in')->middleware('throttle:20,1');
        Route::post('/attendances/check-out', [AttendanceController::class, 'checkOut'])->name('attendances.check-out')->middleware('throttle:20,1');
        Route::post('/attendances/record-location', [AttendanceController::class, 'recordLocation'])->name('attendances.record-location')->middleware('throttle:60,1');
        Route::get('/attendances/status', [AttendanceController::class, 'getStatus'])->name('attendances.status')->middleware('throttle:60,1');
    });

    Route::middleware(['auth'])->group(function () {
        Route::get('/attendances/{attendance}/route', [AttendanceController::class, 'getRoute'])->name('attendances.route');
    });

    // Leaves
    Route::resource('leaves', LeaveController::class)->parameters(['leaves' => 'leave']);
    Route::post('/leaves/{leave}/approve', [LeaveController::class, 'approve'])->name('leaves.approve');
    Route::post('/leaves/{leave}/reject', [LeaveController::class, 'reject'])->name('leaves.reject');
});

require __DIR__ . '/auth.php';
