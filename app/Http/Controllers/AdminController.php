<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $events = Event::withCount('registrations')
            ->with(['registrations' => fn ($q) => $q->orderBy('registered_at'), 'registrations.member'])
            ->orderBy('starts_at')
            ->get();

        return view('admin.panel', [
            'events' => $events,
            'stats'  => [
                'members'       => Member::count(),
                'events'        => $events->count(),
                'registrations' => $events->sum('registrations_count'),
            ],
        ]);
    }

    public function storeEvent(Request $request)
    {
        $admin = $this->editor();

        $data = $request->validate([
            'title'       => ['required', 'string', 'max:150'],
            'location'    => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'starts_at'   => ['required', 'date', 'after:now'],
            'max_seats'   => ['required', 'integer', 'min:1', 'max:10000'],
        ], [
            'title.required'     => 'Ievadiet pasākuma nosaukumu.',
            'starts_at.required' => 'Norādiet datumu un laiku.',
            'starts_at.after'    => 'Datumam jābūt nākotnē.',
            'max_seats.required' => 'Norādiet vietu skaitu.',
            'max_seats.min'      => 'Vietu skaitam jābūt lielākam par 0.',
        ]);

        Event::create([
            'title'       => trim($data['title']),
            'location'    => trim($data['location'] ?? '') ?: null,
            'description' => trim($data['description'] ?? '') ?: null,
            'starts_at'   => Carbon::parse($data['starts_at'], config('app.timezone')),
            'max_seats'   => $data['max_seats'],
            'created_by'  => $admin->admin_id,
        ]);

        return back()->with('status', 'Pasākums pievienots.');
    }

    public function destroyRegistration(Registration $registration)
    {
        $this->editor();
        $registration->delete();

        return back()->with('status', 'Reģistrācija dzēsta.');
    }

    /** Viewers are read-only: reject any change from them on the server. */
    private function editor()
    {
        $admin = Auth::guard('admin')->user();
        abort_unless($admin && $admin->canEdit(), 403, 'Skatītāja lomai ir tikai lasīšanas piekļuve.');

        return $admin;
    }
}
