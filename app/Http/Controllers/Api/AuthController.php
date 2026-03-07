<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Helpers\ApiResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use App\Models\Wallet;
use App\Http\Helpers\UUIDGenerate;
use Illuminate\Support\Facades\Hash;

/* Removed tag definition for debugging */

class AuthController extends Controller
{
    use ApiResponse;
    
    public function register(RegisterRequest $request){
        $data = $request->validated();
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => bcrypt($data['password']),
            'ip'=> $request->ip(),
            'user_agent'=> $request->server('HTTP_USER_AGENT'),
            'login_at' => date('Y-m-d H:i:s'),
        ]);
        Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['account_number' => UUIDGenerate::accountNumber(),
            'amount' => 0,
            ]
        );
        $token = $user->createToken('auth_token')->plainTextToken;
        return $this->success("User registered successfully", [
            'user' => $user,
            'token' => $token,
        ],200);
    }

    public function login(LoginRequest $request){
        $data = $request->validated();
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return $this->error('Invalid credentials', 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        return $this->success("User logged in successfully", [
            'user' => $user,
            'token' => $token,
        ],200);
    }
}
