<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $member = Auth::guard('member')->user();

        return view('events.index', [
            'events' => Event::withCount('registrations')->orderBy('starts_at')->get(),
            'mine'   => $member ? $member->registrations()->pluck('event_id')->all() : [],
            'kind'   => $member ? 'member' : 'readonly',
        ]);
    }
}
