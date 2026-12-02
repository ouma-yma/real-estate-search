<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Listing;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::query()->orderByDesc('created_at');

        if ($request->query('filter') === 'unread') {
            $query->where('is_read', false);
        } elseif ($request->query('filter') === 'visits') {
            $query->where('topic', 'visite');
        }

        $messages    = $query->paginate(20)->withQueryString();
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.reservations.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        $listing = $message->listing_slug
            ? Listing::where('slug', $message->listing_slug)->first()
            : null;

        return view('admin.reservations.show', compact('message', 'listing'));
    }

    public function markRead(ContactMessage $message)
    {
        $message->update(['is_read' => ! $message->is_read]);
        return back();
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.reservations.index')
            ->with('status', 'Message supprimé.');
    }
}