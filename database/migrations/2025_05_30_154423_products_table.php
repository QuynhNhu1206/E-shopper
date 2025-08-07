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

        $table->unsignedBigInteger('id_user'); 
        $table->string('name'); 
        $table->decimal('price', 10, 2); 
        $table->unsignedBigInteger('id_category')->nullable();
        $table->unsignedBigInteger('id_brand')->nullable(); 
        $table->tinyInteger('status')->default(1);
        $table->tinyInteger('sale')->default(0);
        $table->string('company')->nullable(); 
        $table->text('hinhanh'); 
        $table->text('detail')->nullable(); 

        $table->timestamps();

        
        $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('id_category')->references('id')->on('categories')->onDelete('set null');
        $table->foreign('id_brand')->references('id')->on('brands')->onDelete('set null');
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
