<?php

namespace App\Http\Controllers\Auth;

use Throwable;
use App\Utils\Api;
use Illuminate\Http\Request;
use App\Models\Auth\UserAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class UserAccountController extends Controller
{
    public function registerUser(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns|max:255|unique:users,email',
            'name' => 'required|string|max:20',
            'password' => 'required|string|min:8',
        ]);

        if ($validate->fails()) {
            return Api::error('You must complete all the required fields.', $validate->errors());
        }

        $email = UserAccount::where('email', '=', $request->input('email'))->exists();

        if ($email) {
            return Api::error('An account with this email address already exists.');
        }

        try {

            DB::beginTransaction();

            $data = array(
                'user_id' => 'u' . uniqId(),
                'email' => $request->input('email'),
                'name' => $request->input('name'),
                'password' => Hash::make($request->input('password')),
            );

            UserAccount::create($data);
            DB::commit();
            return Api::success('Account has been successfully created! You may now login to your account.');
        } catch (Throwable $ex) {
            DB::rollBack();
            Log::critical($ex);
            return Api::error('System Failed to create new account! please contact the admin to fix this problem!');
        }
    }
}
