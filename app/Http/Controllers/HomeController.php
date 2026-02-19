<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Loan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $user = Auth::user();
        
        $todayExpenses = Expense::where('user_id', $user->id)
            ->whereDate('date', $today)
            ->sum('amount');
            
        $totalExpenses = Expense::where('user_id', $user->id)
            ->sum('amount');
            
        $loansGiven = Loan::where('user_id', $user->id)
            ->where('type', 'given')
            ->sum('remaining_amount');
            
        $loansTaken = Loan::where('user_id', $user->id)
            ->where('type', 'taken')
            ->sum('remaining_amount');
            
        $pendingLoans = Loan::where('user_id', $user->id)
            ->where('status', '!=', 'paid')
            ->sum('remaining_amount');
            
        $recentExpenses = Expense::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->take(5)
            ->get();
            
        $dueLoans = Loan::where('user_id', $user->id)
            ->where('status', '!=', 'paid')
            ->where('due_date', '<=', Carbon::today()->addDays(7))
            ->orderBy('due_date', 'asc')
            ->get();
            
        $remainingSalary = $user->salary ? ($user->salary - $totalExpenses - $loansTaken) : 0;

        return view('home', compact(
            'todayExpenses', 
            'totalExpenses',
            'loansGiven', 
            'loansTaken',
            'pendingLoans',
            'recentExpenses',
            'dueLoans',
            'remainingSalary'
        ));
    }
}