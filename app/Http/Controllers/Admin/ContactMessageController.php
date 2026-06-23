<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->where('is_read', false);
            }

            if ($request->status === 'read') {
                $query->where('is_read', true);
            }
        }

        $contactMessages = $query->paginate(20)->withQueryString();

        return view('admin.contact-messages.index', compact('contactMessages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        if (! $contactMessage->is_read) {
            $contactMessage->update(['is_read' => true]);
            Cache::forget('admin.layout.badge_counts');
        }

        return view('admin.contact-messages.show', compact('contactMessage'));
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();
        Cache::forget('admin.layout.badge_counts');

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }
}
