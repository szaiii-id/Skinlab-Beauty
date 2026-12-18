<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Contact');
    }

    /**
     * Store a public contact-form submission and notify the admin inbox.
     *
     * The `website` honeypot field must stay empty for humans; when a bot
     * fills it we pretend success without storing or mailing anything.
     */
    public function store(StoreContactMessageRequest $request)
    {
        if (! empty($request->validated()['website'] ?? null)) {
            return redirect()->route('contact')
                ->with('toast_success', 'Pesan terkirim. Kami balas dalam 1×24 jam kerja.');
        }

        $message = ContactMessage::create([
            'name' => $request->validated('name'),
            'email' => $request->validated('email'),
            'subject' => $request->validated('subject'),
            'message' => $request->validated('message'),
            'user_id' => Auth::id(),
            'ip_address' => $request->ip(),
            'status' => ContactMessage::STATUS_NEW,
        ]);

        try {
            Mail::to(config('mail.contact_address'))
                ->queue(new NewContactMessage($message));
        } catch (\Throwable $e) {
            // Never leak provider detail to the visitor; the message is
            // safely stored and visible in the admin inbox regardless.
            Log::warning('Contact notification email failed', [
                'contact_message_id' => $message->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()->route('contact')
            ->with('toast_success', 'Pesan terkirim. Kami balas dalam 1×24 jam kerja.');
    }
}
