<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $member = Auth::guard('member')->user();

        if ($event->starts_at->isPast()) {
            return back()->with('error', 'Šis pasākums jau ir noticis.');
        }

        try {
            // The seat limit is enforced by the PostgreSQL trigger (row lock + count),
            // the UNIQUE constraint blocks double registration.
            Registration::firstOrCreate([
                'member_id' => $member->member_id,
                'event_id'  => $event->event_id,
            ]);
        } catch (QueryException $e) {
            if (str_contains($e->getMessage(), 'is full')) {
                return back()->with('error', 'Diemžēl vietu vairs nav.');
            }
            if ($e->getCode() === '23505') { // double click / parallel request
                return back();
            }
            throw $e;
        }

        return back()->with('status', 'Jūs esat veiksmīgi reģistrēts pasākumam „' . $event->title . '”.');
    }

    public function destroy(Event $event)
    {
        Registration::where('member_id', Auth::guard('member')->id())
            ->where('event_id', $event->event_id)
            ->delete();

        return back()->with('status', 'Reģistrācija atcelta.');
    }
}
