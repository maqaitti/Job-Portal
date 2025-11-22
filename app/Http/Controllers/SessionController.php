<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create(){
        return view('auth.login');
    }
    public function store(){
        //validation
        $attributes=request()->validate([
            'email'=>['required','email'],
            'password'=>['required']
        ]);
        //attempts to login the user
        if(! Auth::attempt($attributes)){
            throw ValidationException::withMessages([
                'email'=>'Sorry those credentials do not mach'
            ]);
        }
        //regenarate the session token
        request()->session()->regenerate();
        //reditect to some where
        return redirect('/jobs');
    }
    public function destroy(){
        Auth::logout();
        return redirect('/');
    }
}
