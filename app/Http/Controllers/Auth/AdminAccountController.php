<?php

namespace App\Http\Controllers\Auth;

use Throwable;
use App\Utils\Api;
use Illuminate\Http\Request;
use App\Models\Auth\AdminAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class AdminAccountController extends Controller
{
    public function registerAdmin(request $request)
    {
        try {
            $validate = Validator::make($request->all(), [

                'email' => 'required|email:rfc,dns|max:255|unique:admins,email',
                'name' => 'required|max:20',
                'password' => 'required|min:8',
            ]);

            if ($validate->fails()) {
                return Api::error('You must complete all the required fields.', $validate->errors());
            }

            $email = AdminAccount::where('email', '=', $request->input('email'))->exists();

            if ($email) {
                return Api::error('An account with this email address already exists.');
            }

            DB::beginTransaction();

            $data = array(
                'admin_id' => "a" . uniqid(),
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
            );

            AdminAccount::create($data);
            DB::commit();
            return Api::success('Account has been successfully created! You may now login to your account.');
        } catch (Throwable $ex) {
            DB::rollBack();
            Log::critical($ex);
            return Api::error('System Failed to create new account! please contact the admin to fix this problem!');
        }
    }
}
