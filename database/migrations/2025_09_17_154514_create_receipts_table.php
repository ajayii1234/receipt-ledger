<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id(); // unsigned BIGINT
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('vendor')->nullable();
            $table->date('date')->nullable();
            $table->string('currency', 10)->default('USD');
            $table->decimal('total_amount', 20, 6)->default(0);
            $table->decimal('tax_amount', 20, 6)->nullable();
            $table->text('notes')->nullable();
            $table->string('category')->nullable();
            $table->string('uploaded_file_path')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
