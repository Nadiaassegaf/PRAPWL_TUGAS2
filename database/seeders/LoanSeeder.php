<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Loan;
use App\Models\User;

class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {

            Loan::create([
                'user_npm' => (string) $user->npm,
                'loan_at' => date('Y-m-d'),
                'return_at' => null
            ]);

            echo "Loan berhasil dibuat\n";

        } else {

            echo "User tidak ditemukan\n";

        }
    }
}