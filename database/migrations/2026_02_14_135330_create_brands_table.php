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
    Schema::create('brands', function (Blueprint $table) {
        $table->id('brand_id');
        $table->string('brand_name', 255);
        $table->string('country', 255);
        // ไม่ใส่ timestamps() เพื่อไม่เพิ่มฟิลด์เกิน 15
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
