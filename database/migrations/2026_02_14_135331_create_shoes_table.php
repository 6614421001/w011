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
    Schema::create('shoes', function (Blueprint $table) {
        $table->id('shoe_id');
        $table->string('model_name', 255);
        $table->string('color', 255);
        $table->integer('size');
        $table->decimal('price', 10, 2);
        $table->integer('stock');
        $table->date('release_date');

        $table->unsignedBigInteger('brand_id');
        $table->unsignedBigInteger('category_id');

        $table->dateTime('created_at')->useCurrent(); // ฟิลด์ที่ 15

        $table->foreign('brand_id')->references('brand_id')->on('brands')->cascadeOnDelete();
        $table->foreign('category_id')->references('category_id')->on('categories')->cascadeOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shoes');
    }
};
