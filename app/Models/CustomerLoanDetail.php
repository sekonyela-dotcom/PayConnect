<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CustomerLoanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'surname',
        'email',
        'contact_number',
        'amount_disbursed',
        'disbursement_date',
        'repayment_date',
        'loan_status',
        'loan_application_id',
        'amount_paid'
    ];

    protected $casts = [
        'amount_disbursed' => 'decimal:2',
        'disbursement_date' => 'date',
        'repayment_date' => 'date',
    ];
    
 
        public function loanApplication()
        {
            return $this->belongsTo(LoanApplication::class);
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }

}