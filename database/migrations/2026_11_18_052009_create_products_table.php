<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('id_product'); // Primary key
            $table->string('name_product', 20);
            $table->integer('stock_product');
            $table->integer('price_product');
            $table->text('desc_product');
            $table->unsignedBigInteger('id_category'); 
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};