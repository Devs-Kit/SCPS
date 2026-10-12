<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            // Polymorphic relationship columns
            $table->unsignedBigInteger('reference_id')->nullable()->after('hash');
            $table->string('reference_type')->nullable()->after('reference_id');
            
            // Optional: Direct foreign key to transactions (most common use case)
            $table->foreignId('transaction_id')->nullable()
                ->after('reference_type')
                ->constrained('transactions')
                ->onDelete('set null');
            
            // Index for faster lookups
            $table->index(['reference_type', 'reference_id']);
        });
    }

    public function down(): void
    {
        Schema::table('blockchain_ledger', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropIndex(['reference_type', 'reference_id']);
            $table->dropColumn(['reference_id', 'reference_type', 'transaction_id']);
        });
    }
};