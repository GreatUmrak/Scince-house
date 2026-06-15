<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->string('inventory_number')->unique();
            $table->string('name');
            $table->foreignId('category_id')->constrained('equipment_categories');
            $table->foreignId('office_id')->nullable()->constrained('offices')->nullOnDelete();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('manufacturer')->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->string('status')->default('active');
            $table->string('condition')->default('working'); // working, needs_repair
            $table->text('description')->nullable();
            $table->text('specifications')->nullable();
            $table->integer('warranty_months')->default(0);
            $table->date('warranty_expiry')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};
