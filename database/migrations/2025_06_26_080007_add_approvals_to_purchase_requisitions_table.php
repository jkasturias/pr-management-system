<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      Schema::table('purchase_requisitions', function (Blueprint $table) {
        $table->enum('manager_status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->enum('purchasing_status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->enum('director_status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->timestamp('final_approved_at')->nullable();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            //
        });
    }
};
