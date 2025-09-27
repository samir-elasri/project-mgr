<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $r) {
        $data = $r->validate([
            'name'=>'required|string',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6',
            'phone'=>'nullable|string',
            'role'=>'in:admin,manager,user'
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create(array_merge(['role'=>'user'], $data));
        return response()->json(['data'=>$user,'message'=>'Registered'], 201);
    }

    public function login(Request $r) {
        $data = $r->validate(['email'=>'required|email','password'=>'required']);
        $user = User::where('email',$data['email'])->first();
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email'=>['The provided credentials are incorrect.']]);
        }
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['token'=>$token,'data'=>$user]);
    }

    public function logout(Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message'=>'Logged out']);
    }

    public function me(Request $r) {
        return response()->json(['data'=>$r->user()]);
    }
}
