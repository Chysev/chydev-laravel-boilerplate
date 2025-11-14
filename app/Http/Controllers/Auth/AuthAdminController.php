<?php

namespace App\Http\Controllers\Auth;

use App\Utils\Api;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Models\Auth\AdminAccount;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthAdminController extends Controller
{
    public function validateAdmin(Request $request): JsonResponse
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return Api::error('You are not authenticated as an admin.');
        };

        return Api::success('Success', [
            'id_' => $admin->id,
            'admin_id' => $admin->admin_id,
            "n_" => $admin->name,
            'e_' => $admin->email,
        ]);
    }
    public function logoutAdmin(Request $request): JsonResponse
    {
        /** @var AdminAccount $admin */
        $admin = Auth::guard('admin')->user();
        if ($admin) {
            $admin->tokens()->delete();
            $admin->update(['remember_token' => null]);
            return Api::success('Logged out successfully.');
        }
        return Api::error('No admin is currently logged in.');
    }

    public function loginAdmin(Request $request): JsonResponse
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

        $admin = AdminAccount::where('email', '=', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return Api::error("Login Failed, invalid login credentials or account has been disabled.");
        }

        $token = $admin->createToken($admin->email, ['*'], now()->addDays(30))->plainTextToken;

        // Update remember token for tracking
        $admin->update(['remember_token' => Str::random(60)]);

        return Api::success('Success', [
            "n_" => $admin->name,
            'e_' => $admin->email,
            'id_' => $admin->admin_id,
            'access_token' => $token,
            'token_type' => 'Bearer ',
        ]);
    }
}
