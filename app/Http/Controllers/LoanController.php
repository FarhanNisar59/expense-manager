<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index()
    {
        $loans = Loan::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        return view('loans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:given,taken',
            'person_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        Loan::create([
            'user_id' => auth()->id(),
            'type' => $request->type,
            'person_name' => $request->person_name,
            'amount' => $request->amount,
            'remaining_amount' => $request->amount,
            'status' => 'pending',
            'due_date' => $request->due_date,
            'notes' => $request->notes
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Loan added successfully.');
    }

    public function show(Loan $loan)
    {
        $this->authorize('view', $loan);
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $this->authorize('update', $loan);
        return view('loans.edit', compact('loan'));
    }

    public function update(Request $request, Loan $loan)
    {
        $this->authorize('update', $loan);
        
        $request->validate([
            'type' => 'required|in:given,taken',
            'person_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'remaining_amount' => 'required|numeric|min:0',
            'status' => 'required|in:pending,partial,paid',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string'
        ]);

        $loan->update($request->all());

        return redirect()->route('loans.index')
            ->with('success', 'Loan updated successfully.');
    }

    public function destroy(Loan $loan)
    {
        $this->authorize('delete', $loan);
        
        $loan->delete();

        return redirect()->route('loans.index')
            ->with('success', 'Loan deleted successfully.');
    }
    
    public function addPayment(Request $request, Loan $loan)
    {
        $this->authorize('update', $loan);
        
        $request->validate([
            'amount' => 'required|numeric|min:0|max:'.$loan->remaining_amount
        ]);
        
        $loan->remaining_amount -= $request->amount;
        
        if ($loan->remaining_amount == 0) {
            $loan->status = 'paid';
        } else {
            $loan->status = 'partial';
        }
        
        $loan->save();
        
        return redirect()->route('loans.show', $loan)
            ->with('success', 'Payment added successfully.');
    }
}