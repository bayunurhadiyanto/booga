<?php
// database/migrations/xxxx_create_all_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. USERS
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->string('password');
                $table->enum('role', ['user', 'admin'])->default('user');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // 2. PRODUCTS
        if (!Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->decimal('price', 12, 2);
                $table->string('category');
                $table->json('colors')->nullable();
                $table->json('sizes')->nullable();
                $table->string('image');
                $table->boolean('is_active')->default(true);
                $table->integer('stock')->default(0);
                $table->timestamps();
            });
        }

        // 3. CARTS
        if (!Schema::hasTable('carts')) {
            Schema::create('carts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->onDelete('cascade');
                $table->timestamps();
            });
        }

        // 4. CART ITEMS
        if (!Schema::hasTable('cart_items')) {
            Schema::create('cart_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cart_id')->constrained()->onDelete('cascade');
                $table->foreignId('product_id')->constrained()->onDelete('cascade');
                $table->string('size');
                $table->integer('quantity')->default(1);
                $table->timestamps();
            });
        }

        // 5. ORDERS
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $table) {
                $table->id();
                $table->string('order_number')->unique();
                $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
                $table->string('customer_name');
                $table->string('customer_email');
                $table->string('customer_phone');
                $table->text('customer_address');
                $table->string('customer_city');
                $table->string('customer_postal_code');
                $table->string('shipment_method');
                $table->string('payment_method');
                $table->decimal('subtotal', 12, 2);
                $table->decimal('shipping_cost', 12, 2)->default(0);
                $table->decimal('total', 12, 2);
                $table->enum('status', ['pending', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        // 6. ORDER ITEMS
        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('order_id')->constrained()->onDelete('cascade');
                $table->foreignId('product_id')->constrained()->onDelete('cascade');
                $table->string('product_name');
                $table->decimal('product_price', 12, 2);
                $table->string('size');
                $table->integer('quantity');
                $table->decimal('subtotal', 12, 2);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Drop dalam urutan terbalik (karena foreign key constraints)
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('products');
        Schema::dropIfExists('users');
    }
};