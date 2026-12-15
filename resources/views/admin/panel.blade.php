@extends('layout')

@section('content')
@php $canEdit = Auth::guard('admin')->user()->canEdit(); @endphp

<div class="grid">
    <div class="card"><b>{{ $stats['members'] }}</b><span class="m">biedri</span></div>
    <div class="card"><b>{{ $stats['events'] }}</b><span class="m">pasākumi</span></div>
    <div class="card"><b>{{ $stats['registrations'] }}</b><span class="m">reģistrācijas</span></div>
</div>

@if($canEdit)
<div class="card">
    <h3>Jauns pasākums</h3>
    <form method="POST" action="{{ route('admin.events.store') }}">
        @csrf
        <div class="row">
            <input name="title" value="{{ old('title') }}" placeholder="Nosaukums" required>
            <input name="location" value="{{ old('location') }}" placeholder="Vieta">
            <input name="starts_at" type="datetime-local" value="{{ old('starts_at') }}" required>
            <input name="max_seats" type="number" min="1" value="{{ old('max_seats', 20) }}" style="width:80px" required>
            <button class="btn p">Pievienot</button>
        </div>
        <div class="row"><input name="description" value="{{ old('description') }}" placeholder="Apraksts (neobligāts)" style="width:100%"></div>
    </form>
</div>
@else
    <div class="hint" style="margin:0 0 12px">Skatītāja loma: tikai lasīšanas piekļuve.</div>
@endif

@foreach($events as $event)
    @include('events._card', ['event' => $event, 'kind' => 'admin', 'mine' => [], 'canEdit' => $canEdit])
@endforeach
@endsection
