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
        Schema::create('employee_infos', function (Blueprint $table) {
            $table->id();
			$table->string('employee_card_no');
            $table->string("name");
            $table->foreignId('office_id');
            $table->foreignId('department_id');
            $table->foreignId('position_id');
            $table->foreignId('education_id');
            
            $table->string('nrc_state_region')->nullable();
            $table->string('nrc_township')->nullable();
            $table->string('nrc_citizenship')->nullable();
            $table->string('nrc_number')->nullable();
            $table->string('phone');
            $table->string("father_name");
            $table->enum('gender', ['male', 'female', 'other']);
            $table->date("date_of_birth");
            $table->string('additional_salary')->default('0');
            $table->date('join_date');
            $table->string('vouch_employees')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('remark')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_infos');
    }
};
