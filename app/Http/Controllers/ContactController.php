<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\User;
use App\Notifications\ContactMessageNotification;
use App\Mail\ContactInquiry;
use Illuminate\Support\Facades\Mail;
use App\Services\SmsService;

class ContactController extends Controller
{
    // Show contact page
    public function index(Request $request)
    {
        $service = $request->query('service');
        $imageId = $request->query('image');
        $imgUrl  = $request->query('img');

        $prefill = '';

        if ($service) {
            $prefill .= "Hello RedLion,\n\n";
            $prefill .= "I would like to inquire about your service: {$service}.\n";

            if ($imageId) {
                $prefill .= "Reference Image #: {$imageId}\n";
            }

            if ($imgUrl) {
                $prefill .= "Image Link: {$imgUrl}\n";
            }

            $prefill .= "\nProject details:\n";
            $prefill .= "- Location:\n";
            $prefill .= "- Timeline:\n";
            $prefill .= "- Scope / Quantity:\n";
            $prefill .= "\nThank you!";
        }

        return view('contact', compact('service', 'imageId', 'imgUrl', 'prefill'));
    }

    // Handle form submission
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|max:255',
            'phone'        => 'required|string|max:20',
            'inquiry_type' => 'required|string|max:255',
            'message'      => 'required|string',

            'service'      => 'nullable|string|max:255',
            'image'        => 'nullable|string|max:50',
            'img'          => 'nullable|string|max:700',
        ]);

        // Save to contacts table
        Contact::create([
            'name'         => $validated['name'],
            'email'        => $validated['email'],
            'phone'        => $validated['phone'],
            'inquiry_type' => $validated['inquiry_type'],
            'message'      => $validated['message'],
            'service'      => $validated['service'] ?? null,
            'image'        => $validated['image'] ?? null,
            'img'          => $validated['img'] ?? null,
        ]);

        // Notify admin
        $admin = User::find(1);
        if ($admin) {
            $admin->notify(new ContactMessageNotification($validated));
        }

        // Email to admin
        Mail::to('inquire.redlion@gmail.com')->send(new ContactInquiry($validated));

        // Email to customer
        Mail::raw(
            "Hi {$validated['name']},\n\n" .
            "We received your inquiry successfully.\n\n" .
            "Inquiry Type: {$validated['inquiry_type']}\n\n" .
            "Our team will contact you as soon as possible.\n\n" .
            "Thank you for choosing RedLion Construction Aggregates Trading.",
            function ($message) use ($validated) {
                $message->to($validated['email'])
                        ->subject('We Received Your Inquiry - RedLion');
            }
        );
        // SMS to customer
$message =
"REDLION CONSTRUCTION\n".
"----------------------\n".
"Hello {$validated['name']}!\n\n".
"We received your inquiry successfully.\n".
"Inquiry Type: {$validated['inquiry_type']}\n\n".
"Our team will contact you as soon as possible.\n".
"Thank you for choosing RedLion.";

SmsService::send($validated['phone'], $message);

        return redirect()->back()->with(
            'success',
            'Your inquiry has been sent! Confirmation email and SMS were also sent.'
        );
    }
}