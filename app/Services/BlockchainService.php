<?php

namespace App\Services;

use App\Models\BlockchainLedger;
use Exception;

class BlockchainService
{
    public function createBlock(
        array $payload,
        ?int $transactionId = null,
        ?int $topUpRequestId = null,
        ?int $walletId = null
    ) {
        // 1. PREVENT DUPLICATION CHECK
        if ($transactionId) {
            if (BlockchainLedger::where('transaction_id', $transactionId)->exists()) {
                throw new Exception("Duplication Error: This transaction is already secured on the blockchain.");
            }
        }

        if ($topUpRequestId) {
            if (BlockchainLedger::where('top_up_request_id', $topUpRequestId)->exists()) {
                throw new Exception("Duplication Error: This top-up request is already secured on the blockchain.");
            }
        }

        // 2. Get the last block
        $lastBlock = BlockchainLedger::orderBy('block_index', 'desc')->first();
        $blockIndex = $lastBlock ? $lastBlock->block_index + 1 : 1;
        $previousHash = $lastBlock ? $lastBlock->hash : '0';

        // 3. Prepare block data
        $blockData = [
            'index' => $blockIndex,
            'previous_hash' => $previousHash,
            'timestamp' => now()->toIso8601String(),
            'payload' => $payload
        ];

        // 4. Generate hash
        $hash = hash('sha256', json_encode($blockData));

        // 5. Create and return the block
        return BlockchainLedger::create([
            'block_index' => $blockIndex,
            'previous_hash' => $previousHash,
            'timestamp' => now(),
            'data' => $blockData,
            'hash' => $hash,
            'transaction_id' => $transactionId,
            'top_up_request_id' => $topUpRequestId,
            'wallet_id' => $walletId,
        ]);
    }
}
