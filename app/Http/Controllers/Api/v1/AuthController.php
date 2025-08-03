<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AuthRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // filepath: app/Http/Controllers/Api/v1/AuthController.php
    /**
     * @OA\Post(
     *     path="/api/login",
     *     summary="Login user",
     *     tags={"Login"},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"email","password"},
     *
     *             @OA\Property(property="email", type="string", format="email", default="test@gmail.com"),
     *             @OA\Property(property="password", type="string", format="password", default="password")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function login(AuthRequest $request)
    {

        // Check email exist in the system
        $user = User::where('email', $request->email)->first();
        if (is_null($user)) {
            return new UserResource($user, 'Your email is not a part of system');
        }

        // Check credentails
        if (! Auth::attempt($request->validated())) {
            $user = null;

            return new UserResource($user, 'Invalid credentails');
        }

        $user->auth_token = $user->createToken('auth_token')->plainTextToken;

        return new UserResource($user, 'Successfully login');

    }

    /**
     * @OA\Post(
     *     path="/api/logout",
     *     summary="Logout user",
     *     tags={"Logout"},
     *     security={{"sanctum":{}}},
     *
     *     @OA\Response(response=200, description="Successful operation"),
     *     @OA\Response(response=400, description="Invalid request")
     * )
     */
    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->delete();

        return new UserResource($user, 'Successfully logout');

    }
}
