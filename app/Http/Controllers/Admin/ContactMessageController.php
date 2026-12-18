<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactMessageController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = ContactMessage::query()->latest();

        if (in_array($status, [
            ContactMessage::STATUS_NEW,
            ContactMessage::STATUS_READ,
            ContactMessage::STATUS_REPLIED,
        ], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        return Inertia::render('Admin/Messages/Index', [
            'messages' => $query->paginate(15)->withQueryString(),
            'filters' => [
                'status' => $status,
                'search' => $search,
            ],
            'counts' => [
                'new' => ContactMessage::where('status', ContactMessage::STATUS_NEW)->count(),
                'read' => ContactMessage::where('status', ContactMessage::STATUS_READ)->count(),
                'replied' => ContactMessage::where('status', ContactMessage::STATUS_REPLIED)->count(),
            ],
        ]);
    }

    public function show(ContactMessage $message): Response
    {
        $message->markAsRead();

        return Inertia::render('Admin/Messages/Show', [
            'message' => $message,
        ]);
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied'],
        ]);

        $message->update(['status' => $validated['status']]);

        return redirect()->route('admin.messages.index')
            ->with('toast_success', 'Status pesan diperbarui.');
    }
}
