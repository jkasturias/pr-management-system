<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('purchase_requisitions', function (Blueprint $table) {
        // Remove unused final approval field if it exists
        if (Schema::hasColumn('purchase_requisitions', 'final_approved_at')) {
            $table->dropColumn('final_approved_at');
        }

        // Add checked_by, approved_by, received_by and their timestamps
        $table->unsignedBigInteger('checked_by')->nullable()->after('requested_by');
        $table->unsignedBigInteger('approved_by')->nullable()->after('checked_by');
        $table->unsignedBigInteger('received_by')->nullable()->after('approved_by');

        $table->timestamp('checked_at')->nullable()->after('pr_date');
        $table->timestamp('approved_at')->nullable()->after('checked_at');
        $table->timestamp('received_at')->nullable()->after('approved_at');

        // Foreign keys
        $table->foreign('checked_by')->references('id')->on('users')->nullOnDelete();
        $table->foreign('approved_by')->references('id')->on('users')->nullOnDelete();
        $table->foreign('received_by')->references('id')->on('users')->nullOnDelete();
    });
}

public function down()
{
    Schema::table('purchase_requisitions', function (Blueprint $table) {
        $table->dropForeign(['checked_by']);
        $table->dropForeign(['approved_by']);
        $table->dropForeign(['received_by']);

        $table->dropColumn([
            'checked_by', 'approved_by', 'received_by',
            'checked_at', 'approved_at', 'received_at'
        ]);

        // Optional: Restore final_approved_at if needed
        // $table->timestamp('final_approved_at')->nullable();
    });
}

};
