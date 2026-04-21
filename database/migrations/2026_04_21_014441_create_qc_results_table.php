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
    Schema::create('qc_results', function (Blueprint $table) {
        $table->id();
        $table->foreignId('wo_id')->constrained('work_orders');
        $table->integer('passed_qty');
        $table->integer('failed_qty');
        $table->text('remarks')->nullable();
        $table->date('check_date');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_results');
    }
};
