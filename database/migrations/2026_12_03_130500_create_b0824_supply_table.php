<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0824_supply', function (Blueprint $table) {
            $table->id();
            $table->string('contact_name');
            $table->boolean('quality_ok')->default(false);
            $table->string('warehouse_name');
            $table->unsignedInteger('pack_qty')->default(0);
            $table->decimal('last_cost', 12, 2)->default(0);
            $table->boolean('preferred')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0824_supply');
    }
};
