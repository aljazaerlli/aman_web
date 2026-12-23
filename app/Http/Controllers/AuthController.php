<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SignInRequest;
use App\Http\Requests\SignUpRequest;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMessage; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\Expert;
use App\Models\Patient;

class AuthController extends Controller
{
    public function signin()
    {
        return view('auth.SignIn');
    }
    public function signup()
    {
        return view('auth.SignUp');
    }
    public function signinPost(SignInRequest $request)
    {
        $credentials = $request->validated();
        if (Auth::guard('admin')->attempt($credentials)) {
            // Admin authentication logic
            $user = Auth::guard('admin')->user();
            switch ($user->role) {
                case 'admin':
                    return redirect('/dashboard');
                case 'expert':
                    return redirect('/dashboard');
                case 'patient':
                    return redirect('/Therapists');
                default:
                    return redirect('/');
            }
        } elseif (Auth::guard('expert')->attempt($credentials)) {
            // Expert authentication logic
            $user = Auth::guard('expert')->user();
            switch ($user->role) {
                case 'admin':
                    return redirect('/admin-dashboard');
                case 'expert':
                    return redirect('/dashboard');
                case 'patient':
                    return redirect('/home');
                default:
                    return redirect('/');
            }
        } elseif (Auth::guard('patient')->attempt($credentials)) {
            // Patient authentication logic
            $user = Auth::guard('patient')->user();
            switch ($user->role) {
                case 'admin':
                    return redirect('/admin-dashboard');
                case 'expert':
                    return redirect('/expert-dashboard');
                case 'patient':
                    return redirect('/Therapists');
                default:
                    return redirect('/');
            }
        } else {
            // Authentication failed
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }
        
    }
    function signupPost(SignUpRequest $request){
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);
        $user = Patient::create($data);

        if(!$user) {
            return redirect(route('signup'))->with("error", "sign up failed, try again");
        }

        // Queue welcome email
        Mail::to($user->email)->queue(new WelcomeMessage($user));
        return redirect(route('signin'))->with("success", "Registration success, sign in to access the");
    }
       
         
    
    public function signout (){
        Session::flush();
        Auth::Logout();
        return redirect(route('signin'));
    }

    private function validatePatient(Request $request)
    {
        return $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:patients|max:255',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required|string|min:8',
        ]);
    }
}

