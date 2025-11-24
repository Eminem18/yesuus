<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;   

class LoginController extends Controller
{
    public function index(){
        // echo"ok";die;
        return view('login');
    }

    public function login_match(Request $request){
        //echo"ok";die;
        try {
            $validator = Validator::make($request->all(),[
                'email' => 'required',
                'password' => 'required'
            ]);

            if($validator->fails()){
                return response()->json([
                    'status' => 0,
                    'msg' => 'Validation Error',
                    'errors' => $validator->errors()
                ], 422);
            } else {

                $userType = User::where('email',$request->email)->first();
                // print_r($userType);die;

                if($userType){

                    if(Auth::attempt(['email' => $request->email, 'password' => $request->password])){
                        $request->session()->put('user_id', $userType->id);
                        $request->session()->put('email', $userType->email);

                        return response()->json([
                            'status' => 1,
                            'msg' => 'Login Successfully!'
                        ]);
                    } else {
                        return response()->json([
                            'status' => 0,
                            'msg' => 'Credentials did not match...!'
                        ]);
                    }
                } else {
                    return response()->json([
                        'status' => 0,
                        'msg' => 'Email did not match...!'
                    ]);
                }
            }
        } catch (\Exception $exception) {
            return response()->json([
                'status' => 0,
                'msg'    => 'Something went wrong',
                'errors' => $exception->getMessage()
            ], 500);
        }
    }
}
