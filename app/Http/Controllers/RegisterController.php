<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show form
    public function showForm()
    {
        return view('register');
    }

    // Handle form submission
    public function register(Request $request)
    {
        // Validation
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:15',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
   
        // Generate unique user code
        $userCode = 'USR' . str_pad(User::count() + 1, 4, '0', STR_PAD_LEFT);
        // Store user
        User::create([
            'name'     => $request->name,
            'phone'    => $request->phone,
            'email'    => $request->email,
            'password' => Hash::make($request->password), // Hash password

        ]);

        // Auto login the new user
        Auth::login($user);

        // Redirect to dashboard
        return redirect()->route('dashboard');
    }
}
