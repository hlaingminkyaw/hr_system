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
        Schema::create('manual_overtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId("employee_id");
            $table->string("overtime_minutes");
            $table->string("overtime_reasons");
            $table->date("overtime_date");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manual_overtimes');
    }
};
