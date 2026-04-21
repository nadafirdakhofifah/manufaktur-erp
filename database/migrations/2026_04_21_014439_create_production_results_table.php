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
    Schema::create('production_results', function (Blueprint $table) {
        $table->id();
        $table->foreignId('wo_id')->constrained('work_orders');
        $table->foreignId('product_id')->constrained('products');
        $table->integer('quantity_produced');
        $table->integer('quantity_good');
        $table->integer('quantity_defect');
        $table->date('production_date');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('production_results');
    }
};
