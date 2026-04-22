<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_npm',
        'loan_at',
        'return_at'
    ];

    // relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_npm', 'npm');
    }

    // relasi ke loan detail
    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }
}