<header class="border-b border-white/20 bg-white/10 backdrop-blur-xl shadow-lg">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:2rem;">
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:0.75rem;text-decoration:none;color:white;transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="width:40px;height:40px;border-radius:1rem;background:linear-gradient(135deg,#667eea,#764ba2);display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:1rem;box-shadow:0 8px 16px rgba(102,126,234,0.3);">
                PB
            </div>
            <div>
                <div style="font-weight:700;font-size:1.1rem;text-shadow:0 2px 4px rgba(0,0,0,0.1);">Playground Booking</div>
                <div style="font-size:0.75rem;color:rgba(255,255,255,0.8);text-shadow:0 1px 2px rgba(0,0,0,0.1);">Marketplace Playground Berbasis Lokasi</div>
            </div>
        </a>

        <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
            ☰
        </button>

        <nav id="main-nav" style="display:flex;align-items:center;gap:0.5rem;flex-wrap:wrap;">
            <a href="{{ route('playgrounds.index') }}" class="nav-link {{ request()->routeIs('playgrounds.*') && !request()->routeIs('owner.*') ? 'nav-link-active' : '' }}" style="color:white;">Playground</a>

            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.bookings.index') }}" class="nav-link {{ request()->routeIs('customer.bookings.*') ? 'nav-link-active' : '' }}" style="color:white;">Booking Saya</a>
                @elseif(auth()->user()->isOwner())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link {{ request()->routeIs('owner.playgrounds.*') ? 'nav-link-active' : '' }}" style="color:white;">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'nav-link-active' : '' }}" style="color:white;">Booking Masuk</a>
                    <a href="{{ route('owner.payments.edit') }}" class="nav-link {{ request()->routeIs('owner.payments.*') ? 'nav-link-active' : '' }}" style="color:white;">Pengaturan Pembayaran</a>
                @elseif(auth()->user()->isSuperadmin())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link {{ request()->routeIs('owner.playgrounds.*') && !request()->routeIs('superadmin.*') ? 'nav-link-active' : '' }}" style="color:white;">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'nav-link-active' : '' }}" style="color:white;">Booking Masuk</a>
                    <a href="{{ route('superadmin.users.index') }}" class="nav-link {{ request()->routeIs('superadmin.users.*') ? 'nav-link-active' : '' }}" style="color:white;">Manajemen User</a>
                    <a href="{{ route('superadmin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('superadmin.activity-logs.*') ? 'nav-link-active' : '' }}" style="color:white;">Log Aktivitas</a>
                    <div class="nav-dropdown" style="position:relative;display:inline-block;">
                        <a href="{{ route('superadmin.soft-delete.index') }}" class="nav-link {{ request()->routeIs('superadmin.soft-delete.*') || request()->routeIs('superadmin.playgrounds.trashed') || request()->routeIs('superadmin.users.trashed') ? 'nav-link-active' : '' }}" style="color:white;">Soft Delete ▾</a>
                        <div class="nav-dropdown-menu" style="position:absolute;top:100%;left:0;min-width:220px;background:rgba(255,255,255,0.95);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.2);border-radius:1rem;box-shadow:0 20px 25px -5px rgba(0,0,0,0.15);padding:0.5rem;margin-top:0.5rem;display:none;z-index:50;">
                            <a href="{{ route('superadmin.playgrounds.trashed') }}" class="nav-dropdown-item" style="display:block;padding:0.75rem 1rem;color:#4a5568;text-decoration:none;font-size:0.875rem;border-radius:0.5rem;transition:all 0.3s ease;">Soft Delete Playground</a>
                            <a href="{{ route('superadmin.users.trashed') }}" class="nav-dropdown-item" style="display:block;padding:0.75rem 1rem;color:#4a5568;text-decoration:none;font-size:0.875rem;border-radius:0.5rem;transition:all 0.3s ease;">Soft Delete User</a>
                        </div>
                    </div>
                @elseif(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}" style="color:white;">Admin</a>
                @endif
            @endauth
        </nav>

        <div style="display:flex;align-items:center;gap:1rem;">
            @auth
                <div style="display:flex;align-items:center;gap:0.5rem;">
                    <div style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,rgba(255,255,255,0.2),rgba(255,255,255,0.1));backdrop-filter:blur(10px);display:flex;align-items:center;justify-content:center;color:white;font-weight:600;font-size:0.8rem;">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div>
                        <div style="font-size:0.85rem;color:white;font-weight:500;">{{ auth()->user()->name }}</div>
                        <span class="badge" style="margin-top:0.25rem;display:inline-block;">{{ auth()->user()->role }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="color:white;border-color:rgba(255,255,255,0.3);">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline" style="color:white;border-color:rgba(255,255,255,0.3);">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            @endauth
        </div>
    </div>
</header>

<script>
function toggleMobileMenu() {
    const nav = document.getElementById('main-nav');
    nav.classList.toggle('mobile-active');
}

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const nav = document.getElementById('main-nav');
    const toggle = document.querySelector('.mobile-menu-toggle');
    
    if (!nav.contains(event.target) && !toggle.contains(event.target)) {
        nav.classList.remove('mobile-active');
    }
});
</script>
