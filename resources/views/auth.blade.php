@extends('layout')

@section('content')
@php $up = $mode === 'up'; @endphp
<div class="card" style="max-width:420px;margin:0 auto">
    <div class="seg">
        <a class="tab {{ $up ? '' : 'on' }}" href="{{ route('login') }}">Ieiet</a>
        <a class="tab {{ $up ? 'on' : '' }}" href="{{ route('register') }}">Reģistrēties</a>
    </div>

    <form method="POST" action="{{ $up ? route('register') : route('login') }}">
        @csrf
        <div class="col">
            @if($up)
                <input name="first_name" value="{{ old('first_name') }}" placeholder="Vārds" autocomplete="given-name" required>
                <input name="last_name" value="{{ old('last_name') }}" placeholder="Uzvārds" autocomplete="family-name" required>
            @endif
            <input name="email" type="email" inputmode="email" value="{{ old('email') }}" placeholder="E-pasts" autocomplete="email" required>
            <input name="password" type="password" placeholder="Parole{{ $up ? ' (vismaz 6 simboli)' : '' }}" autocomplete="{{ $up ? 'new-password' : 'current-password' }}" required>
            @if($up)
                <input name="password_confirmation" type="password" placeholder="Atkārtojiet paroli" autocomplete="new-password" required>
            @endif
        </div>
        <button class="btn p" style="width:100%;margin-top:12px">{{ $up ? 'Izveidot kontu' : 'Ieiet' }}</button>
        <div class="msg err">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
    </form>

    @if(config('app.debug'))
        <div class="hint">Demo konti: biedrs – biedrs7@codeclub.lv / parole123; administrators – ilze@codeclub.lv / admin123</div>
    @endif
</div>
@endsection
