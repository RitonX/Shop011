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


            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('name');

            $table->string('slug')->unique()->nullable();
    
            $table->integer('price_single')->nullable(); // قیمت تک
            $table->integer('price_wholesale')->nullable(); // قیمت عمده
    
            $table->boolean('is_active')->default(true);

            $table->string('brand')->nullable();
            $table->string('weight')->nullable();
            $table->string('type')->nullable();
    
            $table->text('description')->nullable();
    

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
