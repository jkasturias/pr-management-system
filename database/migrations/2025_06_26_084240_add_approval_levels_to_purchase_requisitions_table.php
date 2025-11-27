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
        $table->string('manager_status')->nullable();
        $table->string('purchasing_assistant_status')->nullable();
        $table->string('senior_purchasing_status')->nullable();
        $table->string('adviser_status')->nullable();
        $table->string('director_status')->nullable();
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
