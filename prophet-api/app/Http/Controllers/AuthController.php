<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Exception;

class AuthController extends Controller
{
    public function signup(Request $request)
    {
    
        try {
         $request->validate([
    'username'              => 'required|unique:users,username',
    'full_name'             => 'required',
    'email'                 => 'required|email|unique:users,email',
    'phone_number'          => 'required',
    'home_address'          => 'required',
    'password'              => 'required|min:6',
    'password_confirmation' => 'required|same:password', 
]);
            $user = User::create([
                'username'     => $request->username,
                'full_name'    => $request->full_name,
                'name'         => $request->name ?? $request->full_name, 
                'email'        => $request->email,
                'phone_number' => $request->phone_number,
                'home_address' => $request->home_address,
                'password'     => Hash::make($request->password),
            ]);
            

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'success' => true,
                'message' => 'Account created successfully!',
                'token'   => $token
            ], 201); 

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed!',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!',
                'error'   => $e->getMessage() 
            ], 500);
        }
    } 

    public function signin(Request $request)
    {
        try {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid email or password!',
                ], 401);
            }

            $user->tokens()->delete(); 

            $token = $user->createToken('auth_token')->plainTextToken;
            
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'token'   => $token,
                'user'    => $user 
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed!',
                'errors'  => $e->errors()
            ], 422);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!',
                'error'   => $e->getMessage()
            ], 500);
        }
        
    } 
    public function updateProfile(Request $request)
{
    try {
        $user = $request->user(); 

        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string',
            'address'  => 'nullable|string',
            'team'     => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update([
            'name'         => $request->name,
            'phone_number' => $request->phone,
            'address'      => $request->address,
            'team_name_field' => $request->team 
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully!',
            'data'    => $user
        ], 200);

    } catch (Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}