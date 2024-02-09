// app/Validation/ValidationTrait.php

namespace App\Validation;

trait ValidationTrait
{
    public function validateSignIn(Request $request)
    {
        return $this->validate($request, [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
    }

    public function validateSignUp(Request $request)
    {
        return $this->validate($request, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|string|min:8',
            // Additional signup validation rules...
        ]);
    }

    // Additional validation methods for other features...
}
