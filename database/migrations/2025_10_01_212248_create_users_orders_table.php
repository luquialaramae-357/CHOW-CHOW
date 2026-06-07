<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users_orders', function (Blueprint $table) {
    $table->id('o_id');
    $table->unsignedBigInteger('u_id'); // customer
    $table->string('order_code', 50)->unique();
    $table->decimal('total_amount', 10, 2)->default(0);
    $table->string('payment_method', 50);
    $table->string('payment_status', 50)->default('Pending');
    $table->string('delivery_address');
    $table->string('contact_number')->nullable();
    $table->text('notes')->nullable();
    $table->string('status', 100)->default('Pending');
    $table->timestamps();

    $table->foreign('u_id')->references('u_id')->on('users')->onDelete('cascade');
});

    }

    public function down(): void
    {
        Schema::dropIfExists('users_orders');
    }
};
