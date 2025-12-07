<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Requests\UserRegisterRequest;
use App\Services\UserService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function register(UserRegisterRequest $request, UserService $authService)
    {

        $user = $authService->register(name: $request->name, password: $request->password, email: $request->email);

        $token = $user->createToken('auth_token');

        return response()->json(['token' => $token->plainTextToken], Response::HTTP_CREATED);
    }

    public function login(UserLoginRequest $request, UserService $authService)
    {
        $user = $authService->login(password: $request->password, email: $request->email);

        $token = $user->createToken('default');

        return response()->json(['token' => $token->plainTextToken], Response::HTTP_OK);
    }
}
