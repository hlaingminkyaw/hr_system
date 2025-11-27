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
        Schema::create('employee_punishments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id');
            $table->foreignId('punishment_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('detach_amount');
            $table->text('remark');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_punishments');
    }
};
