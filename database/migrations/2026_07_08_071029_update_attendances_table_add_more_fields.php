<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Status update to include more options
            $table->dropColumn('status');
            $table->enum('status', [
                'not_checked_in', 'checked_in', 'on_break', 'checked_out', 'absent'
            ])->default('not_checked_in');

            // New fields for detailed check in/out
            $table->decimal('check_in_latitude', 10, 7)->nullable();
            $table->decimal('check_in_longitude', 10, 7)->nullable();
            $table->decimal('check_out_latitude', 10, 7)->nullable();
            $table->decimal('check_out_longitude', 10, 7)->nullable();
            $table->text('check_in_address')->nullable();
            $table->text('check_out_address')->nullable();
            $table->unsignedInteger('check_in_accuracy')->nullable(); // in meters
            $table->unsignedInteger('check_out_accuracy')->nullable(); // in meters

            // New fields for device/network info
            $table->string('check_in_ip')->nullable();
            $table->string('check_in_device')->nullable();
            $table->string('check_in_browser')->nullable();
            $table->string('check_in_os')->nullable();
            $table->unsignedInteger('check_in_battery')->nullable(); // percentage
            $table->string('check_in_network_type')->nullable(); // 'wifi', 'cellular', 'none'
            $table->boolean('check_in_mock_location')->default(false);
            $table->string('check_out_ip')->nullable();
            $table->string('check_out_device')->nullable();
            $table->string('check_out_browser')->nullable();
            $table->string('check_out_os')->nullable();

            // Calculated fields
            $table->unsignedInteger('working_minutes')->default(0);
            $table->unsignedInteger('break_minutes')->default(0);
            $table->decimal('distance_travelled', 10, 2)->default(0); // in km
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'status',
                'check_in_latitude', 'check_in_longitude', 'check_out_latitude', 'check_out_longitude',
                'check_in_address', 'check_out_address',
                'check_in_accuracy', 'check_out_accuracy',
                'check_in_ip', 'check_in_device', 'check_in_browser', 'check_in_os',
                'check_in_battery', 'check_in_network_type', 'check_in_mock_location',
                'check_out_ip', 'check_out_device', 'check_out_browser', 'check_out_os',
                'working_minutes', 'break_minutes', 'distance_travelled'
            ]);
            $table->enum('status', ['full_day', 'half_day', 'absent'])->default('full_day');
        });
    }
};
