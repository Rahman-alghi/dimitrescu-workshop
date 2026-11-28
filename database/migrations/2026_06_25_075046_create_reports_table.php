<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sent_by')->constrained('users');
            $table->string('period'); // daily, weekly, monthly, yearly
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('total_revenue', 15, 2)->default(0);
            $table->integer('total_orders')->default(0);
            $table->decimal('avg_order_value', 15, 2)->default(0);
            $table->json('revenue_data')->nullable();
            $table->json('payment_method_stats')->nullable();
            $table->json('top_products')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
