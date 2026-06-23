<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class GuestBookController extends Controller
{
    public function index(Request $request)
    {
        $query = GuestBook::latest();

        if ($request->filled('status')) {
            $query->where('is_approved', $request->status === 'approved');
        }

        $guestBooks = $query->paginate(20)->withQueryString();
        return view('admin.guest-books.index', compact('guestBooks'));
    }

    public function show(GuestBook $e_tamu)
    {
        return view('admin.guest-books.show', ['eTamu' => $e_tamu]);
    }

    public function approve(GuestBook $guestBook)
    {
        $guestBook->update(['is_approved' => !$guestBook->is_approved]);
        Cache::forget('admin.layout.badge_counts');

        $status = $guestBook->is_approved ? 'disetujui' : 'ditolak';
        return back()->with('success', "Buku tamu berhasil {$status}.");
    }

    public function destroy(GuestBook $e_tamu)
    {
        $e_tamu->delete();
        Cache::forget('admin.layout.badge_counts');

        return redirect()->route('admin.e-tamu.index')
            ->with('success', 'Data buku tamu dihapus.');
    }
}
