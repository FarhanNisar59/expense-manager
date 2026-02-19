@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Edit Loan</div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('loans.update', $loan) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row mb-3">
                        <label for="type" class="col-md-4 col-form-label text-md-end">Loan Type</label>
                        
                        <div class="col-md-6">
                            <select id="type" class="form-control @error('type') is-invalid @enderror" name="type" required>
                                <option value="given" {{ old('type', $loan->type) == 'given' ? 'selected' : '' }}>Loan Given</option>
                                <option value="taken" {{ old('type', $loan->type) == 'taken' ? 'selected' : '' }}>Loan Taken</option>
                            </select>
                            
                            @error('type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="person_name" class="col-md-4 col-form-label text-md-end">Person Name</label>
                        
                        <div class="col-md-6">
                            <input id="person_name" type="text" class="form-control @error('person_name') is-invalid @enderror" name="person_name" value="{{ old('person_name', $loan->person_name) }}" required>
                            
                            @error('person_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="amount" class="col-md-4 col-form-label text-md-end">Amount (Rs.)</label>
                        
                        <div class="col-md-6">
                            <input id="amount" type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $loan->amount) }}" required>
                            
                            @error('amount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="remaining_amount" class="col-md-4 col-form-label text-md-end">Remaining Amount (Rs.)</label>
                        
                        <div class="col-md-6">
                            <input id="remaining_amount" type="number" step="0.01" class="form-control @error('remaining_amount') is-invalid @enderror" name="remaining_amount" value="{{ old('remaining_amount', $loan->remaining_amount) }}" required>
                            
                            @error('remaining_amount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="status" class="col-md-4 col-form-label text-md-end">Status</label>
                        
                        <div class="col-md-6">
                            <select id="status" class="form-control @error('status') is-invalid @enderror" name="status" required>
                                <option value="pending" {{ old('status', $loan->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="partial" {{ old('status', $loan->status) == 'partial' ? 'selected' : '' }}>Partial</option>
                                <option value="paid" {{ old('status', $loan->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                            
                            @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="due_date" class="col-md-4 col-form-label text-md-end">Due Date</label>
                        
                        <div class="col-md-6">
                            <input id="due_date" type="date" class="form-control @error('due_date') is-invalid @enderror" name="due_date" value="{{ old('due_date', $loan->due_date ? $loan->due_date->format('Y-m-d') : '') }}">
                            
                            @error('due_date')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="notes" class="col-md-4 col-form-label text-md-end">Notes</label>
                        
                        <div class="col-md-6">
                            <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes', $loan->notes) }}</textarea>
                            
                            @error('notes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn btn-primary">
                                Update Loan
                            </button>
                            <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection