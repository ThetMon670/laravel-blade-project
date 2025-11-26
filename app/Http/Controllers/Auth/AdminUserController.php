<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminUserController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'     => ['required', Rules\Password::defaults()],
            'phone_number' => ['required', 'string', 'unique:admins,phone_number'],
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin', 
        ]);
        $id = $user->id;
        $admin = Admin::create([
            'user_id'      => $id,
            'name' => $request->name,
            'phone_number' => $request->phone_number,
        ]);
        event(new Registered($user));
        Auth::login($user);

        return response()->json([
            'message' => 'New admin is successfully created',
            'admin'   => $admin,
            'user'    => $user,
            // 'token'   => $token,
        ]);
    }
}
