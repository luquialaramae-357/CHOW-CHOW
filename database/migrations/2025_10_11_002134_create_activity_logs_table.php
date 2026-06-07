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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_type')->nullable(); // 'admin' or 'customer'
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('username')->nullable(); // store username directly
            $table->string('ip_address')->nullable(); // store IP address
            $table->string('action'); // short label like "Created Category"
            $table->text('description')->nullable(); // detailed explanation
            $table->timestamps();

            // Optional foreign key (if you want later)
            // $table->foreign('user_id')->references('u_id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
