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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('cat_id');
            $table->string('product_name');
            $table->string('prod_image'); 
            $table->longText('prod_desc');
            $table->longText('making_process');
            $table->longText('why_product');
            $table->string('pack_image');
            // $table->string('banner_image');
            $table->string('pack_size');
            $table->string('pack_varieties');
            $table->string('status')->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
