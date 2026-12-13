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
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('image', 255);
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->string('shopee_url', 500);
            $table->enum('publication_status', ['active', 'inactive'])->default('active');
            $table->enum('availability_status', ['available', 'unavailable'])->default('available');
            $table->boolean('is_featured')->default(false);
            $table->timestamps();

            $table->index(['publication_status', 'is_featured']);
            $table->index('price');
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
