<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_payments', function (Blueprint $table) {
            // Change enum to string to allow custom categories
            $table->string('category', 255)->change();
        });
    }

    public function down(): void
    {
        Schema::table('custom_payments', function (Blueprint $table) {
            // Revert back to enum if needed
            $table->enum('category', [
                'Capital Build-up', 'Membership', 'Absent on Event', 'Jersey Fee', 
                'ITS', 'Library Fee', 'Laboratory Fee', 'Miscellaneous Fee', 
                'Athletic Fee', 'Cultural Fee', 'Other'
            ])->change();
        });
    }
};