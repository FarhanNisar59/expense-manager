<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Expense;
use App\Models\Loan;
use App\Policies\ExpensePolicy;
use App\Policies\LoanPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Expense::class => ExpensePolicy::class,
        Loan::class => LoanPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();
    }
}