<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use PhpParser\Node\Expr\Cast\Bool_;

class AuthController extends Controller
{
    public function register(UserRegisterRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = new User($data);
        $user->password = Hash::make($request->password);
        $user->save();

        return ApiResponse::success($user, 'Register has successfully', 201);
    }

    public function login(UserLoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = User::where('username', $data['username'])->first();

        $user = User::where('username', $data['username'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            # username is not available in database
            throw new HttpResponseException(response([
                'errors' => [
                    'message' => [
                        'Username or password wrong'
                    ]
                ]
            ], 401));
        }

        $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;
        $user->setAttribute('token', $token);

        return ApiResponse::success($user, 'Login has successfully');
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['data' => true]);
    }

    public function me(Request $request): JsonResponse
    {
        $token =  $request->user()->currentAccessToken()->plainTextToken ?? null;

        return response()->json([
            'data' => [
                'id' => $request->user()->id,
                'name' => $request->user()->name,
                'username' => $request->user()->username,
                'email' => $request->user()->email,
                'token' => $token
            ],
            'message' => 'Authenticated user'
        ]);
    }
}
