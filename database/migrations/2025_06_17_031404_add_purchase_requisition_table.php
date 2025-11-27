<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->string('manager_status')->nullable()->after('status');
            $table->string('purchasing_assistant_status')->nullable()->after('manager_status');
            $table->string('senior_purchasing_status')->nullable()->after('purchasing_assistant_status');
            $table->string('adviser_status')->nullable()->after('senior_purchasing_status');
            $table->string('director_status')->nullable()->after('adviser_status');
            $table->timestamp('final_approved_at')->nullable()->after('director_status');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropColumn([
                'manager_status',
                'purchasing_assistant_status',
                'senior_purchasing_status',
                'adviser_status',
                'director_status',
                'final_approved_at',
            ]);
        });
    }
};
