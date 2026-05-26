<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\SOSAlertMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ];

        // Send the mail to the admin (configured in .env)
        Mail::to(config('mail.from.address'))->send(new ContactMail($data));

        return back()->with('success', 'Your message has been sent successfully!');
    }

    public function sosAlert(Request $request)
    {
        $location = $request->input('location', 'Unknown Location');
        
        Mail::to(config('mail.from.address'))->send(new SOSAlertMail($location));

        return response()->json(['status' => 'SOS Alert Sent Successfully']);
    }
}
