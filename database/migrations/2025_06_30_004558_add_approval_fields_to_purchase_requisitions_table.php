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
        $table->string('status')->default('pending');
        $table->string('approver_1_status')->nullable();
        $table->string('approver_2_status')->nullable();
        $table->string('final_approver_status')->nullable();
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
