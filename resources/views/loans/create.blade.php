@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Add New Loan</div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('loans.store') }}">
                    @csrf
                    
                    <div class="row mb-3">
                        <label for="type" class="col-md-4 col-form-label text-md-end">Loan Type</label>
                        
                        <div class="col-md-6">
                            <select id="type" class="form-control @error('type') is-invalid @enderror" name="type" required>
                                <option value="">Select Type</option>
                                <option value="given" {{ old('type') == 'given' ? 'selected' : '' }}>Loan Given</option>
                                <option value="taken" {{ old('type') == 'taken' ? 'selected' : '' }}>Loan Taken</option>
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
                            <input id="person_name" type="text" class="form-control @error('person_name') is-invalid @enderror" name="person_name" value="{{ old('person_name') }}" required>
                            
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
                            <input id="amount" type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount') }}" required>
                            
                            @error('amount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <label for="due_date" class="col-md-4 col-form-label text-md-end">Due Date</label>
                        
                        <div class="col-md-6">
                            <input id="due_date" type="date" class="form-control @error('due_date') is-invalid @enderror" name="due_date" value="{{ old('due_date') }}">
                            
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
                            <textarea id="notes" class="form-control @error('notes') is-invalid @enderror" name="notes" rows="3">{{ old('notes') }}</textarea>
                            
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
                                Add Loan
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