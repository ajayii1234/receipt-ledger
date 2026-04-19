<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stocks', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('symbol', 16)->index();
            $table->string('name')->nullable();
            $table->decimal('price', 28, 8)->default(0);
            $table->unsignedTinyInteger('precision')->default(2);
            $table->timestamp('last_updated_at')->nullable();
            $table->timestamps();

            $table->unique('symbol');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
