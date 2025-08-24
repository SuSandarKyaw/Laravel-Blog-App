<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function create(){
       return view('auth.register');
    }
     public function store(){
       $formData =request()->validate([
           'name'=>['required','max:255','min:3'],
           'username'=>['required','max:255',Rule::unique('users','username')],
           'email'=>['required','email',Rule::unique('users','email')],
           'password'=>['required','min:8']
       ]);

     $user= User::create($formData);
    //  session()->flash('success','Welcome Dear, '.$user->name);
    auth()->login($user);
      return redirect('/')->with('success','Welcome Dear, '.$user->name);
    }

    public function login(){
        return view('auth.login');
    }
    public function post_login(){
      $formData =  request()->validate([
            'email'=>['required','email','max:255',Rule::exists('users','email')],
            'password'=>['required','min:8','max:255']
        ],[
            'email.required'=> "Dear, please enter your email address.",
            'password.min'=> "Dear, your password must be at least 8 characters."
        ]);
        if(auth()->attempt($formData)){
            if(auth()->user()->is_admin){
                return redirect('/admin/blogs')->with('success','Welcome Back!');
            }else{
                return redirect('/')->with('success','Welcome Back!');
            }
        }else{
            return redirect()->back()->withErrors([
                'email' => 'Invalid Credentials'
            ]);
        }
    }

    public function logout(){
        auth()->logout();
        return redirect('/')->with('success','Goodbye!');
    }
}
