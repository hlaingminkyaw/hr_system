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
        Schema::create('shift_replacements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id');
            $table->foreignId('original_shift_id');
            $table->foreignId('replacement_shift_id');
            $table->date('original_shift_date');
            $table->date('replacement_shift_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shift_replacements');
    }
};
