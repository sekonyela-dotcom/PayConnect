<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_fullname');
            $table->string('loan_type');
            $table->date('application_date');
            $table->string('payment_method');
            $table->string('contract_file')->nullable();
            $table->string('status')->default('Pending');
            $table->string('loan_term');
            $table->foreignId('offer_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('loan_applications');
    }
}