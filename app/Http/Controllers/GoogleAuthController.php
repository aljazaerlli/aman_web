<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use Laravel\Socialite\Facades\Socialite;

use function PHPUnit\Framework\returnSelf;

class GoogleAuthController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try{

            $google_user = Socialite::driver('google')->user();
            
            $user = Patient::where('google_id',$google_user->getId())->first();
            if(!$user) {

                $new_user = Patient::create([
                            'name'=> $google_user->getName(),
                            'email'=> $google_user->getEmail(),
                            'password'=>Hash::make('my-google'),
                            'google_id'=>$google_user->getId(),

                ]);
                Auth::guard('patient')->login($new_user);
                return redirect()->intended('Therapists');
            
            }
            else{
                Auth::guard('patient')->login($user);
                return redirect()->intended('Therapists');
            }

        }catch(\throwable $th)
        {
            \Illuminate\Support\Facades\Log::error($th);

    // Display a generic error message
    dd('Something went wrong. Please try again.');
        }
    }
}
