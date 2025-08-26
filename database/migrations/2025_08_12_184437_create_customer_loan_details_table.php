<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerLoanDetailsTable extends Migration
{
    public function up()
    {
        Schema::create('customer_loan_details', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('surname');
            $table->string('email');
            $table->string('contact_number');
            $table->decimal('amount_disbursed', 10, 2);
            $table->date('disbursement_date');
            $table->date('repayment_date');
            $table->string('loan_status');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('customer_loan_details');
    }
}