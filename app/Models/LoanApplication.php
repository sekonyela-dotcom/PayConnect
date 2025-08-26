<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_fullname',
        'loan_type',
        'application_date',
        'payment_method',
        'contract_file',
        'status',
        'loan_term',
        'offer_id',
        'amount_disbursed',
        'user_id',
    ];

    protected $casts = [
        'application_date' => 'date',
        'amount_disbursed' => 'decimal:2',
    ];

    // Define relationship with Offer model
    public function offer()
    {
        return $this->belongsTo(Offer::class, 'offer_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function customerLoanDetails()
    {
        return $this->hasMany(CustomerLoanDetail::class, 'loan_application_id');
    }
    
}