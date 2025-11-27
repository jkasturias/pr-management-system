<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            // Change BIGINT → STRING
            $table->string('approved_by')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            // revert back if needed
            $table->unsignedBigInteger('approved_by')->nullable()->change();
        });
    }
};
