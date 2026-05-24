<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;


class AuthController extends Controller
{
    /**
     * Register a new user.
     */
    public function register(Request $request)
    {
        DB::beginTransaction();
        try {
         $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'success' => 0,
                'message' => $validator->errors()->first(),
                'data' => null
            ], 200);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

         DB::commit();
        return response()->json([
            'success' => 1,
            'message' => 'User registered successfully.',
            'data'    => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ], 200);

     } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => 0,
            'message' => 'Something went wrong please try agian.'.$e->getMessage(),
            'data' => null
        ], 200);
    }
    }

    /**
     * Authenticate user and return JWT token.
     */
    public function login(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => 0,
                'message' => $validator->errors()->first(),
                'data' => null
            ], 200);
        }

        $credentials = $request->only('email', 'password');

        try {
            if (! $token = JWTAuth::attempt($credentials)) {
                return response()->json([
                    'success' => 0,
                    'message' => 'Invalid email or password.',
                    'data' => null
                ], 200);
            }
        } catch (JWTException $e) {
            return response()->json([
                'success' => 0,
                'message' => 'Could not create token. Please try again.',
                'data' => null
            ], 200);
        }

        $user = auth()->user();

        return response()->json([
            'success' => 1,
            'message' => 'Login successful.',
            'data'    => [
                'user'         => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
                'access_token' => $token,
                'token_type'   => 'Bearer',

            ],
        ], 200);
    }

    /**
     * Get User Profile Details API
     */
    public function profile()
    {
        $user = auth()->user();
        if(!$user){
            return response()->json([
            'status' => 0,
            'message' => 'User not Authenticate!',
            'data' => null
            ], 200);
        }
        return response()->json([
            'success' => 1,
            'data'    => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'created_at' => $user->created_at,
            ],
        ]);
    }

    /**
     * Invalidate the JWT token.
     */
    public function logout()
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'success' => 1,
                'message' => 'Logged out successfully.',
                'data' => null
            ]);
        } catch (JWTException $e) {
            return response()->json([
                'success' => 0,
                'message' => 'Failed to logout. Token might already be invalid.',
                'data' => null
            ], 200);
        }
    }
}
