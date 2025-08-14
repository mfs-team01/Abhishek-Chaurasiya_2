<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class MainController extends Controller
{
    public function showregister()
    {
        return view('register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'image' => 'requieded',
            'address' => 'requieded',
            'phone' => 'requieded',
            'user_name' => 'requieded|unique:users,user_name',
            'phone' => 'requieded',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $request->image,
            'address' => $request->address,
            'phone' => $request->phone,
            'user_name' => $request->user_name,
            'gender' => $request->gender,
        
        ]);

        if ($user) {
            return redirect()->route('login')->with('success', 'Register Successfully');
        } else {
            return back()->with('error', 'Please Enter Valide Data');
        }
    }


    public function showlogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $user = $request->only('email', 'password');
       Session::put('user', $user['email']);

        if (Auth::attempt($user)) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'Customer') {
                return redirect()->route('user.index')->with('success', '🎉 Congratulations Login Successfully');
            } elseif (Auth::user()->role === 'Admin') {
                return redirect()->route('admin.index')->with('success', '🎉 Congratulations Login Successfully');
            } else {
                return back()->with('error', 'Incorrect role.');
            }
        } else {
            return back()->with('error', 'Incorrect Email and Password');
        }
    }

    public function otpsend(Request $request){

        $otp = rand(100000,999999);
        Session::put($otp,'email',$request->email);


        
    }
}
