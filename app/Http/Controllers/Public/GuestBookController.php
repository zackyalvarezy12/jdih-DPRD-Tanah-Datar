<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\GuestBook;
use Illuminate\Http\Request;

class GuestBookController extends Controller
{
    public function index()
    {
        $guests = GuestBook::where('is_approved', true)->latest()->paginate(10);
        return view('public.guest-book.index', compact('guests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'nullable|email|max:100',
            'institution' => 'nullable|string|max:150',
            'phone'       => 'nullable|string|max:20',
            'purpose'     => 'required|string|max:255',
            'message'     => 'nullable|string|max:500',
        ]);

        GuestBook::create([
            ...$request->only(['name','email','institution','phone','purpose','message']),
            'ip_address' => $request->ip(),
            'is_approved' => false,
        ]);

        return back()->with('success', 'Terima kasih! Pesan Anda telah dikirim.');
    }
}