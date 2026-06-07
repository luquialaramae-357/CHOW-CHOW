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
        Schema::create('users', function (Blueprint $table) {
        $table->id('u_id');
        $table->string('username', 222);
        $table->string('f_name', 222);
        $table->string('l_name', 222);
        $table->string('email', 222);
        $table->string('phone', 222);
        $table->string('password', 222);
        $table->text('address');
        $table->string('profile_image')->nullable()->after('address');
        $table->integer('status')->default(1);
        $table->boolean('is_deleted')->default(0);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        $table->dropColumn('profile_image');    }
};
