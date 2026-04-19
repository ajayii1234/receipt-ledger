<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipt_items', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            // matching type with receipts.id — but NO foreign key constraint (bypass)
            $table->unsignedBigInteger('receipt_id')->index();

            $table->string('description')->nullable();
            $table->decimal('qty', 14, 4)->default(1);
            $table->decimal('unit_price', 20, 6)->default(0);
            $table->decimal('line_total', 20, 6)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipt_items');
    }
};
