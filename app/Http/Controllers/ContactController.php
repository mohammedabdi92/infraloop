<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactRequestConfirmation;
use App\Mail\ContactRequestReceived;
use App\Models\ContactRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Display the contact form.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Store a new contact request.
     */
    public function store(StoreContactRequest $request)
    {
        // Create the contact request with validated data
        $contactRequest = ContactRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'service_interest' => $request->service_interest,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send email notification to admin (queued for performance)
        Mail::to(config('mail.admin_email', env('ADMIN_EMAIL')))
            ->queue(new ContactRequestReceived($contactRequest));

        // Send confirmation email to user (queued)
        Mail::to($contactRequest->email)
            ->queue(new ContactRequestConfirmation($contactRequest));

        // Redirect to thank you page with success message
        return redirect()->route('thank-you')
            ->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }

    /**
     * Display the thank you page.
     */
    public function thankYou()
    {
        return view('thank-you');
    }
}
