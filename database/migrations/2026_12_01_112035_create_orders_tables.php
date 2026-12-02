<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('customer_last_name');
            $t->string('customer_first_name');
            $t->string('customer_middle_name')->nullable();
            $t->enum('status', ['new','processing','completed','cancelled'])->default('new');
            $t->decimal('total', 12, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_size_id')->constrained();
            $t->unsignedInteger('quantity');
            $t->decimal('price', 10, 2);
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};