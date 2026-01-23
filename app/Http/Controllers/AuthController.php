<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        Auth::login($user, $request->boolean('remember', false));
        
        // Regenerate session to prevent session fixation
        $request->session()->regenerate();

        return response()->json([
            'user' => $user->load('role', 'supplier', 'mitra'),
            'message' => 'Login successful',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logged out successfully',
        ]);
    }

    public function user()
    {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json([
                'user' => null,
                'message' => 'Unauthenticated'
            ], 401);
        }

        return response()->json([
            'user' => $user->load('role', 'supplier', 'mitra'),
        ]);
    }
}
