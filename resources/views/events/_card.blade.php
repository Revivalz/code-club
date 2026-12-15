@php
    $taken = $event->registrations_count;
    $full = $taken >= $event->max_seats;
    $isMine = in_array($event->event_id, $mine ?? []);
    $pct = min(100, $taken / $event->max_seats * 100);
@endphp
<div class="card">
    <h3>{{ $event->title }}</h3>
    <div class="m">{{ $event->starts_at->timezone(config('app.timezone'))->format('Y-m-d H:i') }} · {{ $event->location ?: '—' }}</div>
    @if($event->description)<p style="margin:8px 0 0">{{ $event->description }}</p>@endif
    <div class="meter"><i class="{{ $full ? 'full' : '' }}" style="width:{{ $pct }}%"></i></div>
    <div class="m">{{ $full ? 'Vietu nav' : 'Brīvas vietas: '.($event->max_seats - $taken) }} ({{ $taken }}/{{ $event->max_seats }})</div>

    @if($kind === 'member')
        <div class="row">
            @if($isMine)
                <form method="POST" action="{{ route('events.unregister', $event) }}">@csrf @method('DELETE')
                    <button class="btn">Atcelt reģistrāciju</button></form>
                <span class="m ok">Jūs esat reģistrēts ✓</span>
            @else
                <form method="POST" action="{{ route('events.register', $event) }}">@csrf
                    <button class="btn p" {{ $full ? 'disabled' : '' }}>{{ $full ? 'Vietu nav' : 'Reģistrēties' }}</button></form>
            @endif
        </div>
    @elseif($kind === 'admin')
        <details>
            <summary>Reģistrētie ({{ $taken }})</summary>
            @forelse($event->registrations as $r)
                <div class="reg">
                    <span>{{ $r->member->name }} · {{ $r->member->email }}</span>
                    @if($canEdit)
                        <form method="POST" action="{{ route('admin.registrations.destroy', $r) }}">@csrf @method('DELETE')
                            <button>Dzēst</button></form>
                    @endif
                </div>
            @empty
                <div class="m">Nav</div>
            @endforelse
        </details>
    @endif
</div>
