<?php

namespace App\Http\Controllers\Auth;

use App\Utils\Api;
use Illuminate\Http\Request;
use App\Models\Auth\UserAccount;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    public function validateUser(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();

        if (!$user) {
            return Api::error('Unauthenticated. Please login to continue.');
        }

        return Api::success('Success', [
            'id_' => $user->id,
            'user_id' => $user->user_id,
            'n_' => $user->name,
            'e_' => $user->email,
        ]);
    }

    public function logoutUser(Request $request): JsonResponse
    {
        /** @var UserAccount $user */
        $user = Auth::guard('api')->user();
        if ($user) {
            $user->tokens()->delete();
            $user->update(['remember_token' => null]);
            return Api::success('Logged out successfully.');
        }
        return Api::error('No user is currently logged in.');
    }

    public function loginUser(Request $request): JsonResponse
    {
        $validation = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ], [], [
            'email' => 'email',
            'password' => 'password',
        ]);

        if ($validation->fails()) {
            return Api::error('You must complete all the required fields.', $validation->errors());
        }


        $user = UserAccount::where('email', '=', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return Api::error("Login Failed, invalid login credentials or account has been disabled.");
        }

        $token = $user->createToken($user->email, ['*'], now()->addDays(30))->plainTextToken;

        // Update remember token for tracking
        $user->update(['remember_token' => Str::random(60)]);

        return Api::success('Success', [
            "n_" => $user->name,
            'e_' => $user->email,
            'id_' => $user->id,
            'user_id' => $user->user_id,
            'access_token' => $token,
            'token_type' => 'Bearer ',
        ]);
    }
}
