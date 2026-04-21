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
    Schema::create('work_orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('plan_id')->constrained('production_plans');
        $table->foreignId('product_id')->constrained('products');
        $table->integer('quantity');
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->date('actual_end_date')->nullable();
        $table->enum('status',[
            'pending',
            'in progress',
            'qc checking',
            'completed',
            'cancelled'
        ])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_orders');
    }
};
