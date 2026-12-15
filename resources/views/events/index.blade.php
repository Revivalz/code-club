@extends('layout')

@section('content')
    @forelse($events as $event)
        @include('events._card', ['event' => $event, 'kind' => $kind, 'mine' => $mine])
    @empty
        <div class="card m">Pašlaik nav pasākumu.</div>
    @endforelse
@endsection
