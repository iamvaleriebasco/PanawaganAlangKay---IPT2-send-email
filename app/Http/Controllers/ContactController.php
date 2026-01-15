<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    // Show contact form
    public function create()
    {
        return view('contact');
    }

    // Handle form submit
    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($data);

        // Send email TO the configured MAIL_FROM_ADDRESS (like admin) — change if you want different recipient
        $recipient = config('mail.from.address') ?: env('MAIL_FROM_ADDRESS');

        // Send email
        Mail::to($data['email'])->send(new ContactMail($contact));

        return back()->with('status', 'Your message has been sent!');
    }
}
