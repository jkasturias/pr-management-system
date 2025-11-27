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
        $table->text('final_approval_comments')->nullable();
        $table->unsignedBigInteger('final_approved_by')->nullable();
    });
}

public function down()
{
    Schema::table('purchase_requisitions', function (Blueprint $table) {
        $table->dropColumn(['final_approval_comments', 'final_approved_by']);
    });
}

};
