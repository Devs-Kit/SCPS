<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_payments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('category', [
               'Capital Build-up', 
               'Membership', 'Absent on Event', 
               'Jersey Fee', 
                'ITS', 
                'Library Fee',
                'Laboratory Fee',
                'Miscellaneous Fee', 
                'Athletic Fee',
                'Cultural Fee',
                'Other'
            ]);
            $table->decimal('peso_amount', 10, 2);
            $table->decimal('token_amount', 10, 2);
            $table->date('expiration_date');
            $table->enum('status', ['active', 'expired', 'completed'])->default('active');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_payments');
    }
};
