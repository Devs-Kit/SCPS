<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_id')->unique()->index(); // Auto-generated
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Student
            $table->enum('type', ['top_up', 'payment', 'deduction', 'refund'])->default('payment');
            $table->decimal('tokens_amount', 10, 2)->default(0);
            $table->decimal('peso_amount', 10, 2)->default(0);
            $table->foreignId('event_id')->nullable()->constrained('events')->onDelete('set null');
            $table->string('description')->nullable();
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed');
            $table->string('blockchain_hash')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
