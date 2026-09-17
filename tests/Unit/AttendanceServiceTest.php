<?php

namespace Tests\Unit;

use App\Models\Branch;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AttendanceServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('branches', function (Blueprint $table): void {
            $table->id();
            $table->string('branch_code');
            $table->string('name');
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('employee');
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('active');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->time('check_in_time')->nullable();
            $table->time('check_out_time')->nullable();
            $table->string('status')->default('not_checked_in');
            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->text('check_in_address')->nullable();
            $table->text('check_out_address')->nullable();
            $table->unsignedInteger('working_minutes')->default(0);
            $table->unsignedInteger('break_minutes')->default(0);
            $table->decimal('distance_travelled', 10, 2)->default(0);
            $table->timestamps();
            $table->unique(['user_id', 'date']);
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('users');
        Schema::dropIfExists('branches');

        parent::tearDown();
    }

    public function test_it_creates_today_attendance_once_for_the_same_user(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR001',
            'name' => 'Main Branch',
            'address' => 'Test Address',
            'city' => 'Test City',
            'state' => 'Test State',
            'pincode' => '123456',
            'contact_number' => '1234567890',
            'email' => 'branch@example.com',
            'status' => 'active',
        ]);

        $user = User::factory()->create([
            'branch_id' => $branch->id,
            'role' => 'employee',
            'status' => 'active',
        ]);

        $service = new AttendanceService();

        $firstAttendance = $service->getOrCreateTodayAttendance($user);
        $secondAttendance = $service->getOrCreateTodayAttendance($user);

        $this->assertSame($firstAttendance->id, $secondAttendance->id);
        $this->assertSame('not_checked_in', $firstAttendance->status);
        $this->assertSame($branch->id, $firstAttendance->branch_id);
        $this->assertSame(1, $this->getConnection()->table('attendances')->count());
    }
}
