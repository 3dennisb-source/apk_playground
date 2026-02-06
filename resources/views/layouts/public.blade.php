<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Playground Booking App' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <style>
            body { font-family: var(--font-sans, system-ui, sans-serif); background-color: #f3f4f6; color: #111827; }
            .container { max-width: 1200px; margin: 0 auto; padding: 1.5rem; }
            .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.5rem 1rem; border-radius: 0.375rem; font-size: 0.875rem; font-weight: 500; border: 1px solid; cursor: pointer; text-decoration: none; }
            .btn-primary { background-color: #2563eb; border-color: #2563eb; color: white; }
            .btn-primary:hover { background-color: #1d4ed8; }
            .btn-outline { background-color: white; border-color: #d1d5db; color: #111827; }
            .btn-outline:hover { border-color: #4b5563; }
            .card { background: white; border-radius: 0.75rem; padding: 1.25rem; box-shadow: 0 10px 15px -3px rgba(15,23,42,0.15); border: 1px solid #e5e7eb; }
            .badge { display: inline-flex; padding: 0.125rem 0.5rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; background: #eff6ff; color: #1d4ed8; }
            .form-control { width: 100%; border-radius: 0.5rem; border: 1px solid #d1d5db; padding: 0.5rem 0.75rem; font-size: 0.875rem; }
            .form-label { font-size: 0.75rem; font-weight: 500; color: #4b5563; margin-bottom: 0.25rem; display: block; }
            .alert { border-radius: 0.75rem; padding: 0.75rem 1rem; font-size: 0.875rem; margin-bottom: 1rem; }
            .alert-success { background: #ecfdf3; border: 1px solid #4ade80; color: #166534; }
            .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        </style>
        @stack('head')
    </head>
    <body>
        <header style="border-bottom:1px solid #e5e7eb;background:white;">
            <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:0.5rem;text-decoration:none;color:inherit;">
                    <div style="width:32px;height:32px;border-radius:9999px;background:linear-gradient(135deg,#2563eb,#fb923c);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:0.875rem;">PB</div>
                    <span style="font-weight:600;">Playground Booking</span>
                </a>
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    @auth
                        <span style="font-size:0.85rem;">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">@csrf<button type="submit" class="btn btn-outline">Logout</button></form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endauth
                </div>
            </div>
        </header>
        <main class="container" style="padding-top:1.5rem;padding-bottom:2rem;">
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
            @yield('content')
        </main>
        @stack('scripts')
    </body>
</html>
