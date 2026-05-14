<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\BrochureDownloadMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class BrochureController extends Controller
{
    public function downloadBrochure(Request $request)
    {
        // Validate the incoming request data.
        $validator = Validator::make($request->all(), [
            'name'  => 'required|string|max:255',
            'email' => [
                'required',
                'email:rfc,dns',
                function($attribute, $value, $fail) {
                    // Extract the domain from the email.
                    $domain = substr(strrchr($value, "@"), 1);
                    // Allowed domains: only Gmail (both variants) and additional popular providers.
                    $allowedDomains = [
                        'gmail.com',      // Official Gmail address.
                        'googlemail.com', // Alternative for Gmail.
                        'yahoo.com',      // Popular Yahoo domain.
                        'outlook.com',    // Popular Outlook domain.
                        'hotmail.com' ,
                        'sunrisedigital.co.in'    // Popular Hotmail domain.
                    ];
                    if (!in_array(strtolower($domain), $allowedDomains)) {
                        $fail('The email domain is not allowed. Only specific providers are permitted.');
                    }
                }
            ],
            'phone' => 'required|digits:10',
        ]);

        // If validation fails, return an error response immediately.
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Retrieve validated data.
        $validatedData = $validator->validated();

        try {
            Mail::to(env('ADMIN_EMAIL', 'adityakulkarni54321@gmail.com'))
                ->send(new BrochureDownloadMail($validatedData));
        } catch (\Exception $e) {
            Log::error("Brochure email failed: " . $e->getMessage());
            return response()->json(['message' => 'Failed to send email. Please try again later.'], 500);
        }

        $pdfPath = public_path('downloads/oneclickacademy.pdf');

        if (!File::exists($pdfPath)) {
            return response()->json(['message' => 'File not found.'], 404);
        }

        return response()->download($pdfPath, 'oneclickacademy.pdf', [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
