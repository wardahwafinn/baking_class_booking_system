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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('baking_class_id')->constrained()->restrictOnDelete();
            $table->date('class_date');
            $table->enum('slot', ['morning', 'afternoon']);   // 9:30–12:30 or 1:00–4:00
            $table->enum('station', ['A', 'B']);              // two classes run in parallel
            $table->unsignedTinyInteger('capacity')->default(10);
            $table->timestamps();

            // one class per station per slot per day
            $table->unique(['class_date', 'slot', 'station']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
