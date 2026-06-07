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
        Schema::create('dishes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('c_id')->constrained('categories')->onDelete('cascade');
    $table->string('title');
    $table->string('slogan')->nullable();
    $table->decimal('price', 10, 2);
    $table->string('img')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
