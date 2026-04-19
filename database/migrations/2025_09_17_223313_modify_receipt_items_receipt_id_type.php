<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // safety: if table doesn't exist, nothing to do
        if (! Schema::hasTable('receipt_items')) {
            return;
        }

        // NOTE: change() requires doctrine/dbal (see commands below)
        Schema::table('receipt_items', function (Blueprint $table) {
            // change the column type to unsignedBigInteger (matches receipts.id)
            $table->unsignedBigInteger('receipt_id')->change();
        });

        // add an index on receipt_id if it doesn't already exist
        // (wrap in try/catch to avoid errors if the index already exists)
        try {
            Schema::table('receipt_items', function (Blueprint $table) {
                $table->index('receipt_id');
            });
        } catch (\Throwable $e) {
            // index probably already exists — ignore
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('receipt_items')) {
            return;
        }

        // Revert back to unsigned integer in down() — adjust if your previous type was different
        try {
            Schema::table('receipt_items', function (Blueprint $table) {
                $table->unsignedInteger('receipt_id')->change();
            });
        } catch (\Throwable $e) {
            // if change fails, ignore — manual revert may be required
        }

        // Optionally drop the index (only if you want to fully revert)
        try {
            Schema::table('receipt_items', function (Blueprint $table) {
                $table->dropIndex(['receipt_id']); // drops index named receipt_items_receipt_id_index
            });
        } catch (\Throwable $e) {
            // ignore if index doesn't exist or cannot be dropped
        }
    }
};
