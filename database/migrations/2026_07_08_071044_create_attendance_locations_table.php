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
        Schema::create('attendance_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->text('address')->nullable();
            $table->unsignedInteger('accuracy')->nullable(); // in meters
            $table->decimal('speed', 8, 2)->nullable(); // in km/h
            $table->decimal('heading', 5, 2)->nullable(); // 0-360 degrees
            $table->unsignedInteger('battery')->nullable(); // percentage
            $table->string('network')->nullable(); // 'wifi', 'cellular', 'none'
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
            
            $table->index(['attendance_id', 'recorded_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_locations');
    }
};
