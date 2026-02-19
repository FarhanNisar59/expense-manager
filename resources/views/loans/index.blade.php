@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12 mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Loans</h2>
            <div>
                <a href="{{ route('loans.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add Loan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Person</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Remaining</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                    <tr>
                        <td>{{ $loan->person_name }}</td>
                        <td>
                            <span class="badge bg-{{ $loan->type == 'given' ? 'success' : 'warning' }}">
                                {{ ucfirst($loan->type) }}
                            </span>
                        </td>
                        <td>Rs. {{ number_format($loan->amount, 2) }}</td>
                        <td>Rs. {{ number_format($loan->remaining_amount, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $loan->status == 'paid' ? 'success' : ($loan->status == 'partial' ? 'warning' : 'danger') }}">
                                {{ ucfirst($loan->status) }}
                            </span>
                        </td>
                        <td>{{ $loan->due_date ? \Carbon\Carbon::parse($loan->due_date)->format('d M Y') : 'N/A' }}</td>
                        <td>
                            <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No loans found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $loans->links() }}
        </div>
    </div>
</div>
@endsection