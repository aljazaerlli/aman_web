<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Patient;
use Laravel\Socialite\Facades\Socialite;

use Illuminate\Support\Facades\Log;

class GoogleAuthController extends Controller
{
    //Redirect the user to the Google authentication page.
 // This method initiates the OAuth authentication flow using the Socialite package.
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callbackGoogle()
    {
        try{

            $google_user = Socialite::driver('google')->user();

            $user = Patient::where('google_id', $google_user->getId())
                ->orWhere('email', $google_user->getEmail())
                ->first();

            if (!$user) {
                $randomPassword = bin2hex(random_bytes(8));
                $user = Patient::create([
                    'name' => $google_user->getName(),
                    'email' => $google_user->getEmail(),
                    'password' => Hash::make($randomPassword),
                    'google_id' => $google_user->getId(),
                ]);
            } else {
                // Ensure google_id is set if missing
                if (!$user->google_id) {
                    $user->update(['google_id' => $google_user->getId()]);
                }
            }

            Auth::guard('patient')->login($user);
            return redirect()->intended('/Therapists');

        } catch (\Throwable $th) {
            Log::error($th);
            return redirect('/')->with('error', 'Authentication with Google failed. Please try again.');
        }
    }
}
