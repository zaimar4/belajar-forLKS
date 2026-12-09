<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\error;

class AuthenticationController extends Controller{
    public function Register(RegisterRequest $request): JsonResponse
    {
        $ValidatedData = $request->validated();

        $user = User::create([
            'name'     => $ValidatedData['name'],
            'email'    => $ValidatedData['email'],
            'password' => Hash::make($ValidatedData['password']),
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'user Created Successfully',
            'data'    => [
                'user'       => new UserResource($user),
                'token'      => $token,
                'token_type' => 'Bearer',
            ],
        ], 200);
    }

    public function Login(LoginRequest $request): JsonResponse
    {
        $ValidatedData = $request->validated();

        $user = User::where('email', $ValidatedData['email'])->first();

        if (! $user || ! Hash::check($ValidatedData['password'], $user->password)) {
            return response()->json([
                'message' => 'Email or Password wrong',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login Success',
            'data'    => [
                'user'  => new UserResource($user),
                'token' => $token,
            ],
            200,
        ]);
    }

    public function Logout(Request $request)
{
    $request->user()->currentAccessToken()->delete();
    return response()->json([
        'message' => 'Logged out successfully'
    ]);
}
}