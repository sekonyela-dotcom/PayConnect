<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('customer_loan_details', function (Blueprint $table) {
            $table->unsignedBigInteger('loan_application_id')->nullable()->after('id');
            $table->foreign('loan_application_id')
                  ->references('id')
                  ->on('loan_applications')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('customer_loan_details', function (Blueprint $table) {
            $table->dropForeign(['loan_application_id']);
            $table->dropColumn('loan_application_id');
        });
    }
};
