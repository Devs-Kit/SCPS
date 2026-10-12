<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blockchain_ledger', function (Blueprint $table) {
            $table->id();
            $table->integer('block_index')->unique();
            $table->string('previous_hash');
            $table->timestamp('timestamp');
            $table->json('data');
            $table->string('hash');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blockchain_ledger');
    }
};
