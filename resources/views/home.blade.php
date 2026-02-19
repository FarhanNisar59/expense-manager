@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Dashboard</h2>
            <div>
                @if(!Auth::user()->salary)
                    <a href="{{ route('profile.edit') }}" class="btn btn-warning me-2">
                        <i class="bi bi-currency-exchange"></i> Set Salary
                    </a>
                @endif
                <a href="{{ route('expenses.create') }}" class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i> Add Expense
                </a>
                <a href="{{ route('loans.create') }}" class="btn btn-success">
                    <i class="bi bi-cash-coin"></i> Add Loan
                </a>
            </div>
        </div>
    </div>
</div>

@if(!Auth::user()->salary)
<div class="alert alert-warning">
    <strong>Please set your monthly salary</strong> to track your expenses and remaining balance.
    <a href="{{ route('profile.edit') }}" class="alert-link">Click here to set your salary</a>.
</div>
@endif

<div class="row mb-4">
    @if(Auth::user()->salary)
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <h5 class="card-title">Monthly Salary</h5>
                <p class="card-text display-6">Rs. {{ number_format(Auth::user()->salary, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Expenses</h5>
                <p class="card-text display-6">Rs. {{ number_format($totalExpenses, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Remaining Salary</h5>
                <p class="card-text display-6">Rs. {{ number_format($remainingSalary, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Today's Expenses</h5>
                <p class="card-text display-6">Rs. {{ number_format($todayExpenses, 2) }}</p>
            </div>
        </div>
    </div>
    @else
    <div class="col-12">
        <div class="alert alert-info">
            Set your monthly salary to see financial overview.
        </div>
    </div>
    @endif
</div>

@if(Auth::user()->salary)
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Loans Given</h5>
                <p class="card-text display-6">Rs. {{ number_format($loansGiven, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-dark mb-3">
            <div class="card-body">
                <h5 class="card-title">Loans Taken</h5>
                <p class="card-text display-6">Rs. {{ number_format($loansTaken, 2) }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-white bg-secondary mb-3">
            <div class="card-body">
                <h5 class="card-title">Pending Loans</h5>
                <p class="card-text display-6">Rs. {{ number_format($pendingLoans, 2) }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Recent Expenses</h5>
            </div>
            <div class="card-body">
                @if($recentExpenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentExpenses as $expense)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</td>
                                    <td>{{ $expense->category }}</td>
                                    <td>Rs. {{ number_format($expense->amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-primary">View All Expenses</a>
                @else
                    <p class="text-muted">No expenses recorded yet.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Due Loans (Next 7 Days)</h5>
            </div>
            <div class="card-body">
                @if($dueLoans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Person</th>
                                    <th>Type</th>
                                    <th>Due Date</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dueLoans as $loan)
                                <tr>
                                    <td>{{ $loan->person_name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $loan->type == 'given' ? 'success' : 'warning' }}">
                                            {{ ucfirst($loan->type) }}
                                        </span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</td>
                                    <td>Rs. {{ number_format($loan->remaining_amount, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-primary">View All Loans</a>
                @else
                    <p class="text-muted">No loans due in the next 7 days.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection