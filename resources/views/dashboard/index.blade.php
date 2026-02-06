@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.5rem;">Dashboard</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Selamat datang kembali di Playground Booking App.
        </p>

        @if(auth()->user()->isCustomer())
            <p style="font-size:0.9rem;">
                Anda login sebagai <strong>customer</strong>. Mulai dengan mencari playground di
                <a href="{{ route('home') }}" style="color:#2563eb;">dashboard publik</a> atau kelola
                <a href="{{ route('customer.bookings.index') }}" style="color:#2563eb;">booking Anda</a>.
            </p>
        @elseif(auth()->user()->isOwner())
            <p style="font-size:0.9rem;">
                Anda login sebagai <strong>owner playground</strong>. Kelola
                <a href="{{ route('owner.playgrounds.index') }}" style="color:#2563eb;">playground milik Anda</a>
                dan pantau
                <a href="{{ route('owner.bookings.index') }}" style="color:#2563eb;">booking yang masuk</a>.
            </p>
        @elseif(auth()->user()->isSuperadmin())
            <p style="font-size:0.9rem;">
                Anda login sebagai <strong>Superadmin</strong>. Buka
                <a href="{{ route('superadmin.dashboard') }}" style="color:#2563eb;">dashboard Superadmin</a>
                untuk mengelola playground, log aktivitas, dan data terhapus.
            </p>
        @elseif(auth()->user()->isAdmin())
            <p style="font-size:0.9rem;">
                Anda login sebagai <strong>admin</strong>. Buka
                <a href="{{ route('admin.dashboard') }}" style="color:#2563eb;">dashboard admin</a>
                untuk mengelola user, playground, dan booking.
            </p>
        @endif
    </div>
@endsection

