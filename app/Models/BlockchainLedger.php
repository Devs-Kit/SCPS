<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockchainLedger extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'blockchain_ledger';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'block_index',
        'previous_hash',
        'timestamp',
        'data',
        'hash',
        'transaction_id',
        'top_up_request_id',
        'wallet_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'data' => 'array',
        'timestamp' => 'datetime',
        'block_index' => 'integer',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'created_at',
        'updated_at',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'is_valid',
        'block_type',
    ];

    // ========================================================================
    // RELATIONSHIPS
    // ========================================================================

    /**
     * Get the transaction that owns this block.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the top-up request that owns this block.
     */
    public function topUpRequest(): BelongsTo
    {
        return $this->belongsTo(TopUpRequest::class);
    }

    /**
     * Get the wallet that owns this block.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class);
    }

    // ========================================================================
    // ACCESSORS & MUTATORS
    // ========================================================================

    /**
     * Get the block type (transaction, top_up, or wallet_snapshot).
     */
    public function getBlockTypeAttribute(): string
    {
        if ($this->transaction_id) {
            return 'transaction';
        } elseif ($this->top_up_request_id) {
            return 'top_up';
        } elseif ($this->wallet_id) {
            return 'wallet_snapshot';
        }

        return 'unknown';
    }

    /**
     * Check if the block is valid (has proper hash).
     */
    public function getIsValidAttribute(): bool
    {
        return !empty($this->hash) && strlen($this->hash) === 64; // SHA-256 hash is 64 characters
    }

    /**
     * Get formatted timestamp.
     */
    public function getFormattedTimestampAttribute(): string
    {
        return $this->timestamp->format('Y-m-d H:i:s');
    }

    // ========================================================================
    // SCOPES
    // ========================================================================

    /**
     * Scope a query to only include transaction blocks.
     */
    public function scopeTransactions($query)
    {
        return $query->whereNotNull('transaction_id');
    }

    /**
     * Scope a query to only include top-up blocks.
     */
    public function scopeTopUps($query)
    {
        return $query->whereNotNull('top_up_request_id');
    }

    /**
     * Scope a query to only include wallet snapshot blocks.
     */
    public function scopeWalletSnapshots($query)
    {
        return $query->whereNotNull('wallet_id')
            ->whereNull('transaction_id')
            ->whereNull('top_up_request_id');
    }

    /**
     * Scope a query to order blocks by index.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('block_index', 'asc');
    }

    /**
     * Scope a query to get the latest block.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('block_index', 'desc')->limit(1);
    }

    // ========================================================================
    // BLOCKCHAIN VERIFICATION METHODS
    // ========================================================================

    /**
     * Verify this block's hash integrity.
     */
    public function verifyHash(): bool
    {
        $expectedHash = self::calculateHash(
            $this->block_index,
            $this->previous_hash,
            $this->timestamp,
            $this->data
        );

        return $this->hash === $expectedHash;
    }

    /**
     * Verify the link to the previous block.
     */
    public function verifyPreviousLink(): bool
    {
        if ($this->block_index === 1) {
            // Genesis block
            return $this->previous_hash === '0';
        }

        $previousBlock = self::where('block_index', $this->block_index - 1)->first();

        if (!$previousBlock) {
            return false;
        }

        return $this->previous_hash === $previousBlock->hash;
    }

    /**
     * Calculate the hash for a block.
     */
    public static function calculateHash($index, $previousHash, $timestamp, $data): string
    {
        // Ensure timestamp is a string to prevent Carbon object concatenation issues
        $timestampStr = $timestamp instanceof \DateTimeInterface ? $timestamp->toIso8601String() : (string) $timestamp;

        return hash('sha256', $index . $previousHash . $timestampStr . json_encode($data));
    }

    /**
     * Get the payload data in a readable format.
     */
    public function getPayloadSummary(): array
    {
        $payload = $this->data['payload'] ?? $this->data;

        return [
            'user_id' => $payload['user_id'] ?? null,
            'type' => $payload['type'] ?? $this->block_type,
            'amount' => $payload['peso_amount'] ?? $payload['amount'] ?? null,
            'tokens' => $payload['tokens_amount'] ?? $payload['tokens_used'] ?? null,
            'event' => $payload['event_id'] ?? null,
            'category' => $payload['payment_category'] ?? $payload['category'] ?? null,
        ];
    }

    // ========================================================================
    // STATIC HELPERS
    // ========================================================================

    /**
     * Get the genesis block (first block).
     */
    public static function getGenesisBlock(): ?self
    {
        return self::where('block_index', 1)->first();
    }

    /**
     * Get the latest block.
     */
    public static function getLatestBlock(): ?self
    {
        return self::orderBy('block_index', 'desc')->first();
    }

    /**
     * Get the next block index.
     */
    public static function getNextBlockIndex(): int
    {
        $latest = self::getLatestBlock();
        return $latest ? $latest->block_index + 1 : 1;
    }

    /**
     * Verify the entire blockchain integrity.
     */
    public static function verifyChain(): bool
    {
        $blocks = self::ordered()->get();

        if ($blocks->isEmpty()) {
            return true; // Empty chain is valid
        }

        // Verify genesis block
        if ($blocks->first()->block_index !== 1 || $blocks->first()->previous_hash !== '0') {
            return false;
        }

        // Verify each block
        for ($i = 1; $i < $blocks->count(); $i++) {
            $currentBlock = $blocks[$i];
            $previousBlock = $blocks[$i - 1];

            // Check previous hash link
            if ($currentBlock->previous_hash !== $previousBlock->hash) {
                return false;
            }

            // Check block index continuity
            if ($currentBlock->block_index !== $previousBlock->block_index + 1) {
                return false;
            }

            // Verify block hash
            if (!$currentBlock->verifyHash()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Create a new block in the chain.
     */
    public static function createBlock(array $data, ?int $transactionId = null, ?int $topUpRequestId = null, ?int $walletId = null): self
    {
        $previousBlock = self::getLatestBlock();

        $blockIndex = $previousBlock ? $previousBlock->block_index + 1 : 1;
        $previousHash = $previousBlock ? $previousBlock->hash : '0';
        $timestamp = now();

        $blockData = [
            'block_index' => $blockIndex,
            'previous_hash' => $previousHash,
            'timestamp' => $timestamp,
            'data' => [
                'index' => $blockIndex,
                'previous_hash' => $previousHash,
                'timestamp' => $timestamp->toIso8601String(),
                'payload' => $data
            ],
            'transaction_id' => $transactionId,
            'top_up_request_id' => $topUpRequestId,
            'wallet_id' => $walletId,
        ];

        // Calculate hash
        $blockData['hash'] = self::calculateHash(
            $blockData['block_index'],
            $blockData['previous_hash'],
            $blockData['timestamp'],
            $blockData['data']
        );

        return self::create($blockData);
    }
}
