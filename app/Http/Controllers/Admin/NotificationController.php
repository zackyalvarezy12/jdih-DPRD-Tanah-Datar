<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestBook;
use App\Models\Document;
use App\Models\PageView;
use App\Models\Notification;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    /**
     * Get all notifications for admin dashboard
     * Includes pending guest books and unpublished documents
     */
    public function index()
    {
        $notifications = collect();
        
        // Get unread database notifications (agenda alerts)
        $notifications = $notifications->concat($this->getDatabaseNotifications());
        
        // Get pending guest books
        $notifications = $notifications->concat($this->getPendingGuestBooks());
        
        // Get unread contact messages
        $notifications = $notifications->concat($this->getUnreadContactMessages());
        
        // Get unpublished documents
        $notifications = $notifications->concat($this->getDraftDocuments());
        
        // Get recent statistics if needed
        $notifications = $notifications->concat($this->getRecentStats());

        return response()->json([
            'notifications' => $notifications->values()->all(),
            'total_unread' => $this->getTotalUnread(),
        ]);
    }

    /**
     * Get unread database notifications (agenda alerts)
     */
    private function getDatabaseNotifications()
    {
        return Notification::unread()
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($notif) {
                $color = match($notif->type) {
                    'agenda_starting' => '#2E7D32',
                    'agenda_failed' => '#C62828',
                    default => '#1976D2',
                };
                
                return [
                    'type'    => 'alert',
                    'title'   => $notif->title,
                    'message' => $notif->message,
                    'time'    => $notif->created_at->diffForHumans(),
                    'url'     => route('admin.alerts.index'),
                    'color'   => $color,
                    'read'    => false,
                    'icon'    => 'bell',
                ];
            });
    }
    private function getPendingGuestBooks()
    {
        return GuestBook::query()
            ->where('is_approved', false)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($guest) {
                return [
                    'type'    => 'guest',
                    'title'   => 'Buku tamu baru',
                    'message' => $guest->name . ' dari ' . ($guest->institution ?? 'perseorangan'),
                    'time'    => $guest->created_at->diffForHumans(),
                    'url'     => route('admin.e-tamu.show', $guest),
                    'color'   => '#C62828',
                    'read'    => false,
                    'icon'    => 'guest-book',
                ];
            });
    }

    /**
     * Get unread contact messages
     */
    private function getUnreadContactMessages()
    {
        return ContactMessage::query()
            ->where('is_read', false)
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($contact) {
                return [
                    'type'    => 'contact',
                    'title'   => 'Pesan kontak baru',
                    'message' => $contact->name . ' - ' . \Str::limit($contact->subject, 50),
                    'time'    => $contact->created_at->diffForHumans(),
                    'url'     => route('admin.contact-messages.index'),
                    'color'   => '#1976D2',
                    'read'    => false,
                    'icon'    => 'message',
                ];
            });
    }

    /**
     * Get documents that are still in draft status
     */
    private function getDraftDocuments()
    {
        return Document::query()
            ->where('is_published', false)
            ->latest()
            ->limit(3)
            ->get()
            ->map(function ($doc) {
                return [
                    'type'    => 'document',
                    'title'   => 'Dokumen masih draft',
                    'message' => \Str::limit($doc->title, 50),
                    'time'    => $doc->created_at->diffForHumans(),
                    'url'     => route('admin.dokumen.edit', ['dokumen' => $doc]),
                    'color'   => '#F57F17',
                    'read'    => true,
                    'icon'    => 'document',
                ];
            });
    }

    /**
     * Get recent statistics for dashboard
     */
    private function getRecentStats()
    {
        $notifications = collect();
        
        // Check today's page views
        $todayViews = PageView::whereDate('view_date', today())->count();
        if ($todayViews > 100) {
            $notifications->push([
                'type'    => 'statistic',
                'title'   => 'Peningkatan kunjungan',
                'message' => $todayViews . ' kunjungan hari ini',
                'time'    => now()->diffForHumans(),
                'url'     => route('admin.statistics'),
                'color'   => '#2E7D32',
                'read'    => true,
                'icon'    => 'chart',
            ]);
        }

        return $notifications;
    }

    /**
     * Get total unread notifications count
     */
    private function getTotalUnread()
    {
        return Notification::unread()->count() + 
               GuestBook::where('is_approved', false)->count() + 
               ContactMessage::where('is_read', false)->count();
    }
}