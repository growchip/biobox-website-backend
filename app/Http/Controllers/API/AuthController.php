<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


  public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [

            'name' => 'required',
            'email' => 'required|email',  
            'password' => 'required',
            'c_password' => 'required|same:password',

        ]);

        if($validator->fails()){
            return response()->json(['Validation Error.', $validator->errors()]);       
        }

        $input = $request->all();

        $input['password'] = bcrypt($input['password']);
        unset($input['name']);
        $input['first_name'] = $request->name;
        $user = User::create($input);
        $success['token'] = $user->createToken('Personal token')->accessToken;
        $success['name'] =  $user;

        return response()->json([$success, 'User register successfully.']);

    }
    public function login_(Request $request)
    {
        
        $user = User::where('email', $request->email)->first();
        
        $data = [];

        if (password_verify($request->password, $user->password)) 
        {

            $data['token'] = $user->createToken('Personal token')->accessToken;
            $data['user']   = $user;
         }

        return response()->json(['user' => $data]);

    }
    


    public function login(Request $request)
    {
        // Validate request
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }
    
        // Find user by email
        $user = \App\Models\User::where('email', $request->email)->first();
    
        // If user not found
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
    
        // Check password manually
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }
    
        // Generate Passport token directly
        $token = $user->createToken('Personal Token')->accessToken;
    
        return response()->json([
            'success' => true,
            'message' => 'Login successful',
            'bearer_token' => $token,
            'user' => $user
        ], 200);
    }


  


   
}
