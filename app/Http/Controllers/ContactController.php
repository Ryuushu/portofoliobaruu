<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Profile;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $locale = session('locale', 'id');
        $profile = Profile::first();
        
        return view('pages.contact', compact('profile', 'locale'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $contact = Contact::create($validated);

        // Send email notification
        try {
            $profile = Profile::first();
            if ($profile && $profile->email) {
                Mail::to($profile->email)->send(new ContactFormMail($contact));
            }
        } catch (\Exception $e) {
            // Log error but don't fail the request
            \Log::error('Failed to send contact email: ' . $e->getMessage());
        }

        $locale = session('locale', 'id');
        $message = $locale === 'en' 
            ? 'Thank you for your message! I will get back to you soon.' 
            : 'Terima kasih atas pesan Anda! Saya akan segera membalas.';

        return back()->with('success', $message);
    }
}
