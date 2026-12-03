<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0758_supply', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->boolean('quality_ok')->default(false);
            $table->string('warehouse_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0758_supply');
    }
};
