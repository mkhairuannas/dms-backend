<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request){
        
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Check user credential
        if (! $user ) {
            return response()->json([
                'message' => 'The credentials you entered are incorrect.'
            ], 401);
        }
        else if (! Hash::check($request->password, $user->password)){
            return response()->json([
                'message' => 'The password you entered are incorrect.'
            ], 401);
        }

        // Create token 
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getRoleNames()->first(), 
                'department_id' => $user->department_id
            ]
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }

    public function me()
    {
        $user =Auth::user();

        return response()->json([
            'data' => $user
        ],200);
    }
        
}
