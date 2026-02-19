@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Expense Details</h5>
            </div>
            
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Date:</div>
                    <div class="col-md-8">{{ \Carbon\Carbon::parse($expense->date)->format('d M Y') }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Amount:</div>
                    <div class="col-md-8">Rs. {{ number_format($expense->amount, 2) }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Category:</div>
                    <div class="col-md-8">{{ $expense->category }}</div>
                </div>
                
                @if($expense->description)
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Description:</div>
                    <div class="col-md-8">{{ $expense->description }}</div>
                </div>
                @endif
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Created At:</div>
                    <div class="col-md-8">{{ $expense->created_at->format('d M Y, h:i A') }}</div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 fw-bold">Last Updated:</div>
                    <div class="col-md-8">{{ $expense->updated_at->format('d M Y, h:i A') }}</div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Expense
                    </a>
                    <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Expenses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection