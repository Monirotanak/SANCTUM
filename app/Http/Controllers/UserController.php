<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\FlareClient\Api;
use App\Models\User;

class UserController extends Controller
{
    public function register(Request $req){
        $data=$req->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);
        $data['password']=Hash::make($data['password']);
        User::create($data);
        return apiResponse($data,200,"Register Successfully");
    }
    public function login(Request $req){
        $data['email']=$req->email;
        $data['password']=$req->password;
        if(Auth::attempt(['email'=>$data['email'],'password'=>$data['password']])){
            $data['token']=Auth::user()->createToken('authToken')->plainTextToken;
            return apiResponse($data,200,'login Successfully');
        }   
    }
    public function getUser(){
        $data=User::all();
        return apiResponse($data,200,'get data successfully');
    }
    public function getUserById($id){
        $data=User::findOrFail($id);
        return apiResponse($data,200,'get data successfully');
    }
}
