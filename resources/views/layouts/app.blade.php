<!doctype html>
@use('App\Enums\PortalRole')
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Faculty Directory') · Northstar Institute</title>
    <meta name="description" content="@yield('description', 'Browse and manage the Northstar Institute faculty directory.')">
    @hasSection('canonical')<link rel="canonical" href="@yield('canonical')">@endif
    @vite(['resources/css/app.css','resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-sand text-ink antialiased">
<a href="#main-content" class="skip-link">Skip to content</a>
<header class="site-header">
    <div class="shell flex items-center justify-between gap-6 py-4">
        <a href="{{ route('faculty-directory.index') }}" class="brand"><span aria-hidden="true">N</span><strong>Northstar Institute</strong></a>
        <nav aria-label="Primary" class="flex items-center gap-3 text-sm font-semibold">
            <a href="{{ route('faculty-directory.index') }}">Faculty directory</a>
            @auth
                @role(PortalRole::Admin)<a href="{{ route('admin.faculty.index') }}">Administration</a>@else<a href="{{ route('portal.dashboard') }}">My profile</a>@endrole
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button">Sign out</button></form>
            @else<a href="{{ route('login') }}">Staff sign in</a>@endauth
        </nav>
    </div>
</header>
<main id="main-content" tabindex="-1">
    @if(session('status'))<div class="shell mt-6 notice success" role="status">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="shell mt-6 notice error" role="alert"><strong>Please correct the following:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="shell border-t border-slate-200 py-8 text-sm text-slate-600">Northstar Institute · Faculty Directory Management Portal</footer>
</body>
</html>
