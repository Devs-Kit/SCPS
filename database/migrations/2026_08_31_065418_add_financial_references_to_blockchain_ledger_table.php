<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add columns only if they don't exist
        if (! Schema::hasColumn('blockchain_ledger', 'transaction_id')
            || ! Schema::hasColumn('blockchain_ledger', 'top_up_request_id')
            || ! Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
            Schema::table('blockchain_ledger', function (Blueprint $table) {
                if (! Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                    $table->unsignedBigInteger('transaction_id')->nullable()->after('hash');
                }
                if (! Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                    $table->unsignedBigInteger('top_up_request_id')->nullable()->after('transaction_id');
                }
                if (! Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                    $table->unsignedBigInteger('wallet_id')->nullable()->after('top_up_request_id');
                }
            });
        }

        // Add foreign keys and index only when the columns exist (and avoid re-adding)
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            // Use explicit short names for foreign keys
            if (Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                // avoid duplicate foreign creation by checking the column only
                $table->foreign('transaction_id', 'blk_trans_fk')
                      ->references('id')->on('transactions')->onDelete('set null');
            }

            if (Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                $table->foreign('top_up_request_id', 'blk_topup_fk')
                      ->references('id')->on('top_up_requests')->onDelete('set null');
            }

            if (Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                $table->foreign('wallet_id', 'blk_wallet_fk')
                      ->references('id')->on('wallets')->onDelete('set null');
            }

            // Create the index if not present. Using try/catch because index-exists detection
            // is driver-dependent; index name is short (blk_fin_idx).
            try {
                $table->index(['transaction_id', 'top_up_request_id', 'wallet_id'], 'blk_fin_idx');
            } catch (\Throwable $e) {
                // ignore if index already exists or driver doesn't support re-adding
            }
        });
    }

    public function down(): void
    {
        // Drop foreign keys and index only if present; guard against errors.
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            try {
                if (Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                    $table->dropForeign('blk_trans_fk'); // drop by explicit name
                }
            } catch (\Throwable $e) {
                // ignore if foreign doesn't exist
            }

            try {
                if (Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                    $table->dropForeign('blk_topup_fk');
                }
            } catch (\Throwable $e) {
            }

            try {
                if (Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                    $table->dropForeign('blk_wallet_fk');
                }
            } catch (\Throwable $e) {
            }

            try {
                // drop index by name
                $table->dropIndex('blk_fin_idx');
            } catch (\Throwable $e) {
                // ignore if it doesn't exist
            }

            // Finally drop the columns if they exist
            try {
                $cols = [];
                if (Schema::hasColumn('blockchain_ledger', 'transaction_id')) {
                    $cols[] = 'transaction_id';
                }
                if (Schema::hasColumn('blockchain_ledger', 'top_up_request_id')) {
                    $cols[] = 'top_up_request_id';
                }
                if (Schema::hasColumn('blockchain_ledger', 'wallet_id')) {
                    $cols[] = 'wallet_id';
                }
                if (! empty($cols)) {
                    $table->dropColumn($cols);
                }
            } catch (\Throwable $e) {
                // ignore drop column errors in down
            }
        });
    }
};