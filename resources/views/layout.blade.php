<!DOCTYPE html>
<html lang="lv">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>@yield('title', 'Programmēšanas kluba biedru portāls')</title>
<style>
:root{--bg:#f4f6f9;--card:#fff;--ink:#14213a;--mut:#6b7587;--line:#e1e5ec;--hd:#0b1426;--ac:#1fa38f;--warn:#d9534f;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
@media(prefers-color-scheme:dark){:root{--bg:#0f1624;--card:#18223a;--ink:#e8ecf4;--mut:#93a0b8;--line:#2a3550;--hd:#060b16}}
*{box-sizing:border-box}html{scroll-padding-top:env(safe-area-inset-top,0px)}
body{margin:0;background:var(--bg);color:var(--ink);font:15px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif}
header{position:relative;background:var(--hd);color:#fff;padding:24px 16px;text-align:center}
header h1{margin:0;font-size:26px}
#who{position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:13px;color:#b9c4d8}
#who form{display:inline}
#who .btn{margin-left:10px;padding:5px 14px;font-size:13px;background:transparent;color:#fff;border-color:#3a4a6a}#who .btn:hover{border-color:var(--ac);color:#8ff0dd}
@media(max-width:700px){#who{position:static;transform:none;margin-top:6px}}
.w{max-width:860px;margin:0 auto}
nav.tabs{background:var(--card);border-bottom:1px solid var(--line);padding:0 16px;min-height:56px}
nav.tabs .w{display:flex;gap:28px;justify-content:center;align-items:stretch;min-height:56px}
.tab{display:flex;align-items:center;padding:0 6px;font-size:16px;font-weight:600;color:var(--ink);opacity:.6;cursor:pointer;border-bottom:3px solid transparent;text-decoration:none}
.tab:hover{opacity:.9}.tab.on{opacity:1;border-bottom-color:var(--ac)}
.seg{display:flex;gap:20px;justify-content:center;border-bottom:1px solid var(--line);margin-bottom:14px}.seg .tab{padding:10px 6px;font-size:15px}
.btn{font:inherit;border:1px solid var(--line);background:var(--card);color:var(--ink);border-radius:10px;padding:8px 14px;cursor:pointer}
.btn.p{background:var(--ac);border-color:var(--ac);color:#fff}.btn:disabled{opacity:.45;cursor:not-allowed}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:16px;margin-bottom:12px}
.card h3{margin:0 0 2px}.m{color:var(--mut);font-size:13px}
.meter{height:8px;background:var(--line);border-radius:9px;margin:10px 0 4px;overflow:hidden}.meter i{display:block;height:100%;background:var(--ac)}.meter i.full{background:var(--warn)}
input,select,textarea{font:inherit;color:var(--ink);background:var(--bg);border:1px solid var(--line);border-radius:8px;padding:8px 10px;max-width:100%}
.col{display:flex;flex-direction:column;gap:8px}.col input{width:100%}
.row{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-top:10px}
.msg{font-size:13px;margin-top:6px}.ok{color:var(--ac)}.err{color:var(--warn)}
.flash{border-radius:10px;padding:10px 12px;font-size:14px;margin-bottom:12px}
.flash.ok{background:rgba(31,163,143,.12)}.flash.err{background:rgba(217,83,79,.12)}
.hint{background:var(--bg);border-radius:10px;padding:10px 12px;color:var(--mut);font-size:13px;margin-top:10px}
.reg{display:flex;justify-content:space-between;gap:8px;border-top:1px solid var(--line);padding:5px 0;font-size:13px}
.reg form{display:inline}.reg button{border:0;background:none;color:var(--warn);cursor:pointer}
details summary{cursor:pointer;color:var(--ac);margin-top:8px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin-bottom:12px}.grid .card{margin:0}.grid b{font-size:22px;display:block}
</style>
</head>
<body>
@php
    $admin = Auth::guard('admin')->user();
    $member = Auth::guard('member')->user();
    $user = $admin ?? $member;
@endphp
<header>
    <h1>Programmēšanas kluba biedru portāls</h1>
    @if($user)
        <div id="who">
            {{ $user->name }}@if($admin) ({{ $admin->role }})@endif
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Iziet</button></form>
        </div>
    @endif
</header>

@if($user)
<nav class="tabs"><div class="w">
    <a class="tab {{ request()->routeIs('events.*') ? 'on' : '' }}" href="{{ route('events.index') }}">Pasākumi</a>
    @if($admin)
        <a class="tab {{ request()->routeIs('admin.*') ? 'on' : '' }}" href="{{ route('admin.panel') }}">Administrators</a>
    @endif
</div></nav>
@endif

<main class="w" style="padding:16px 16px 40px">
    @if(session('status'))<div class="flash ok">{{ session('status') }}</div>@endif
    @if(session('error'))<div class="flash err">{{ session('error') }}</div>@endif
    @if($user && $errors->any())
        <div class="flash err">@foreach($errors->all() as $e){{ $e }}<br>@endforeach</div>
    @endif
    @yield('content')
</main>
</body>
</html>
