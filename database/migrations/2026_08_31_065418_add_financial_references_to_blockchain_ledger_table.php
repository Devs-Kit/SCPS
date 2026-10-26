<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Add columns only if they don't already exist
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            if (!Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                $table->unsignedBigInteger('transaction_id')->nullable()->after('hash');
            }

            if (!Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                $table->unsignedBigInteger('top_up_request_id')->nullable()->after('transaction_id');
            }

            if (!Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                $table->unsignedBigInteger('wallet_id')->nullable()->after('top_up_request_id');
            }
        });

        // 2) Add foreign keys and index defensively.
        // Use try/catch to avoid failing when constraints/index already exist.
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            try {
                if (Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                    $table->foreign('transaction_id')->references('id')->on('transactions')->onDelete('set null');
                }
            } catch (\Throwable $e) {
                // ignore if already exists or cannot be created in this environment
            }

            try {
                if (Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                    $table->foreign('top_up_request_id')->references('id')->on('top_up_requests')->onDelete('set null');
                }
            } catch (\Throwable $e) {
            }

            try {
                if (Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                    $table->foreign('wallet_id')->references('id')->on('wallets')->onDelete('set null');
                }
            } catch (\Throwable $e) {
            }

            try {
                // custom short index name
                $table->index(['transaction_id', 'top_up_request_id', 'wallet_id'], 'blk_fin_idx');
            } catch (\Throwable $e) {
                // ignore if index already exists
            }
        });
    }

    public function down(): void
    {
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            // drop foreign keys if present (wrapped to avoid exceptions)
            try {
                $table->dropForeign(['transaction_id']);
            } catch (\Throwable $e) {
            }

            try {
                $table->dropForeign(['top_up_request_id']);
            } catch (\Throwable $e) {
            }

            try {
                $table->dropForeign(['wallet_id']);
            } catch (\Throwable $e) {
            }

            // drop index if present
            try {
                $table->dropIndex('blk_fin_idx');
            } catch (\Throwable $e) {
            }

            // drop columns if they exist
            if (Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                try {
                    $table->dropColumn('transaction_id');
                } catch (\Throwable $e) {
                }
            }

            if (Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                try {
                    $table->dropColumn('top_up_request_id');
                } catch (\Throwable $e) {
                }
            }

            if (Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                try {
                    $table->dropColumn('wallet_id');
                } catch (\Throwable $e) {
                }
            }
        });
    }
};