<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('subcategories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('manufacturers', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->timestamps();
        });

        Schema::create('sizes', function (Blueprint $t) {
            $t->id();
            $t->string('value')->unique();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('subcategory_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('manufacturer_id')->constrained();
            $t->string('name');
            $t->string('image_path')->nullable();
            $t->text('composition')->nullable();
            $t->text('description')->nullable();
            $t->decimal('price', 10, 2);
            $t->timestamps();
            $t->index('name');
        });

        Schema::create('product_sizes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->foreignId('size_id')->constrained();
            $t->unsignedInteger('quantity')->default(0);
            $t->unique(['product_id','size_id']);
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('product_sizes');
        Schema::dropIfExists('products');
        Schema::dropIfExists('sizes');
        Schema::dropIfExists('manufacturers');
        Schema::dropIfExists('subcategories');
        Schema::dropIfExists('categories');
    }
};