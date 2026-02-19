@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Set Your Salary</div>
            
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    
                    <div class="row mb-3">
                        <label for="salary" class="col-md-4 col-form-label text-md-end">Monthly Salary (Rs.)</label>
                        
                        <div class="col-md-6">
                            <input id="salary" type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" name="salary" value="{{ old('salary', $user->salary) }}" required>
                            
                            @error('salary')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row mb-0">
                        <div class="col-md-6 offset-md-4">
                            <button type="submit" class="btn btn-primary">
                                Update Salary
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-secondary">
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