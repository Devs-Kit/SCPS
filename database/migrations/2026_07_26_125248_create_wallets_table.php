<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->unique();
            $table->decimal('token_balance', 10, 2)->default(0);
            $table->timestamps();

            // This now correctly references 'users' (plural)
            $table->foreign('user_id')
                ->references('id')
                ->on('users')  // FIXED: Now matches the corrected users table
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
