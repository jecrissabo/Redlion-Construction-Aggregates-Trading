<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inquiry;
use App\Services\SmsService;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'message' => 'required|string',
        ]);

        Inquiry::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'message' => $request->message,
        ]);

        SmsService::send(
            $request->phone,
            'Hi '.$request->name.', we received your inquiry. Thank you for choosing RedLion.'
        );

        return back()->with('success', 'Inquiry submitted and SMS sent.');
    }
}