@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Loan Details</h5>
            </div>
            
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Type:</div>
                    <div class="col-md-8">
                        <span class="badge bg-{{ $loan->type == 'given' ? 'success' : 'warning' }}">
                            {{ ucfirst($loan->type) }}
                        </span>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Person Name:</div>
                    <div class="col-md-8">{{ $loan->person_name }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Total Amount:</div>
                    <div class="col-md-8">Rs. {{ number_format($loan->amount, 2) }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Remaining Amount:</div>
                    <div class="col-md-8">Rs. {{ number_format($loan->remaining_amount, 2) }}</div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Status:</div>
                    <div class="col-md-8">
                        <span class="badge bg-{{ $loan->status == 'paid' ? 'success' : ($loan->status == 'partial' ? 'warning' : 'danger') }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                    </div>
                </div>
                
                @if($loan->due_date)
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Due Date:</div>
                    <div class="col-md-8">{{ \Carbon\Carbon::parse($loan->due_date)->format('d M Y') }}</div>
                </div>
                @endif
                
                @if($loan->notes)
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Notes:</div>
                    <div class="col-md-8">{{ $loan->notes }}</div>
                </div>
                @endif
                
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Created At:</div>
                    <div class="col-md-8">{{ $loan->created_at->format('d M Y, h:i A') }}</div>
                </div>
                
                <div class="row">
                    <div class="col-md-4 fw-bold">Last Updated:</div>
                    <div class="col-md-8">{{ $loan->updated_at->format('d M Y, h:i A') }}</div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('loans.edit', $loan) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Loan
                    </a>
                    <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Loans
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection