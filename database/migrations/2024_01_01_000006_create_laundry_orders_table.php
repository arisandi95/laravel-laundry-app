<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique()->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('service_type')->default('komplit'); // cuci, setrika, komplit, express
            $table->decimal('total_weight_or_qty', 10, 2); // in kg or pcs/set depending on service
            $table->date('order_date');
            $table->date('estimated_completion_date')->nullable();
            $table->string('pickup_type')->default('ambil_di_toko'); // ambil_di_toko, antar, jemput
            $table->text('notes')->nullable();
            $table->string('status')->default('baru'); // draft/baru, diproses, siap_diambil, sedang_diantar, selesai, dibatalkan
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('tax', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->text('pickup_address')->nullable();
            $table->string('delivery_status')->nullable(); // pending, dispatched, delivered
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['customer_id', 'status']);
            $table->index('order_date');
            $table->index('order_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_orders');
    }
};