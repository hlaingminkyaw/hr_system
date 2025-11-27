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
        Schema::create('employee_attendances', function (Blueprint $table) {
            $table->id();
            $table->string("employee_card_no");
            $table->dateTime("check_in_time")->nullable();
            $table->dateTime("check_out_time")->nullable();
            $table->string("late_minutes")->default("0");
            $table->string("early_check_out_minutes")->default("0");
            $table->string("overtime_minutes")->default("0");
            $table->date("attendance_date");
            $table->boolean('overtime_calculation')->default(false);
            $table->foreignId("employee_shift_id");
            $table->foreignId('employee_history_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_attendances');
    }
};
