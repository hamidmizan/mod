<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6'
        ]);
        if($validator->fails()){
            return response()->json([
                'status'=>'error',
                'message'=>$validator->errors()
            ],422);
        }
        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password)
        ]);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>'success',
            'message'=>'registrasion successfull',
            'data'=>[
            'id_user'=>$user->id,
            'name'=>$user->name,
            'email'=>$user->email,
            'token'=>$token
            ]
        ]);
    }
    public function login(Request $request)
    {
        $validator=validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required',
        ]);
        if ($validator->fails()){
            return response()->json([
                'status'=>'error',
                'message'=>$validator->errors()
            ],422);
        }
        $user=User::where('email',$request->email)->first();
        if(!$user||!Hash::check($request->password,$user->password)){
            return response()->json([
                'stasus'=>'error',
                'message'=>'invalid credensials'
            ],401);
        }
        $token=$user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=>'success',
            'message'=>'Login Successfull',
            'data'=>[
                'id'=>$user->id,
                'name'=>$user->name,
                'email'=>$user->email,
                'token'=>$token
            ]
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status'=>'success',
            'message'=>'Logout successful',
        ]);
    }
}
