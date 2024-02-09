<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('about_us');
    }

    //

    public function sendEmail(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        // Send contact form email
        Mail::to('amantherapy@gmail.com')->send(new ContactMail($request->all()));

        // Redirect back with a success message
        return redirect()->back()->with('message', 'Thank you! Your message has been sent.');
    }
}
