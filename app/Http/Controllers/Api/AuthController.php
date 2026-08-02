<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;

/**
 * Handles user authentication including login and logout requests.
 */
class AuthController extends Controller
{
    /**
     * Authenticate user credentials and issue Sanctum API token.
     *
     * @param Request $request Incoming HTTP request containing user credentials.
     * @return \Illuminate\Http\JsonResponse JSON response containing user details, token, and primary role.
     */
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth-token')->plainTextToken;
            
            return response()->json([
                'user' => $user,
                'token' => $token,
                'role' => $user->roles->first()->name ?? 'MEMBER'
            ]);
        }

        return response()->json([
            'message' => 'Invalid login credentials'
        ], 401);
    }

    /**
     * Revoke the user's current access token (logout).
     *
     * @param Request $request Incoming HTTP request.
     * @return \Illuminate\Http\JsonResponse JSON response indicating logout success status.
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        
        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
