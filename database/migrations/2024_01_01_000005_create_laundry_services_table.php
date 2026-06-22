<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laundry_services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('unit_type', 20); // kilo, pcs, set
            $table->integer('estimated_duration_minutes')->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->string('category', 50)->default('cuci'); // cuci, setrika, komplit, express
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_services');
    }
};