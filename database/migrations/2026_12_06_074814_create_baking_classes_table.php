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
        Schema::create('baking_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category');                 // Cake, Cookies, Bread, Pastry, Decoration
            $table->text('description');
            $table->decimal('price', 8, 2);             // RM
            $table->string('image')->nullable();        // file path of the class photo
            $table->boolean('is_new')->default(false);  // shows the "NEW" badge
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('baking_classes');
    }
};
