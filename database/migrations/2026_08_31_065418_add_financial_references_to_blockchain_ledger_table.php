<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            // 1. Add foreign key columns
            $table->unsignedBigInteger('transaction_id')->nullable()->after('hash');
            $table->unsignedBigInteger('top_up_request_id')->nullable()->after('transaction_id');
            $table->unsignedBigInteger('wallet_id')->nullable()->after('top_up_request_id');

            // 2. Add foreign key constraints
            $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');
            $table->foreign('top_up_request_id')->references('id')->on('top_up_requests')->onDelete('set null');
            $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('set null');

            // 3. Add index with a CUSTOM SHORT NAME (under 64 characters)
            $table->index(['transaction_id', 'top_up_request_id', 'wallet_id'], 'blk_fin_idx');
        });
    }

    public function down(): void
    {
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropForeign(['top_up_request_id']);
            $table->dropForeign(['wallet_id']);

            // Drop the index using the custom short name
            $table->dropIndex('blk_fin_idx');

            $table->dropColumn(['transaction_id', 'top_up_request_id', 'wallet_id']);
        });
    }
};
