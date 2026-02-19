<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'salary' => 'required|numeric|min:0',
        ]);

        $user = Auth::user();
        $user->salary = $request->salary;
        $user->save();

        return redirect()->route('home')
            ->with('success', 'Salary updated successfully.');
    }
}