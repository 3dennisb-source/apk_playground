@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.5rem;">Dashboard Superadmin</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Anda login sebagai <strong>Superadmin</strong>. Anda dapat mengelola playground seperti Owner, tetapi tidak dapat mengakses Pengaturan Pembayaran.
        </p>
        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.5rem;">
            <li><a href="{{ route('owner.playgrounds.index') }}" style="color:#2563eb;">Playground Saya</a> — Kelola playground</li>
            <li><a href="{{ route('owner.bookings.index') }}" style="color:#2563eb;">Booking Masuk</a> — Lihat dan konfirmasi booking</li>
            <li><a href="{{ route('superadmin.activity-logs.index') }}" style="color:#2563eb;">Log Aktivitas</a> — Riwayat aksi Superadmin</li>
            <li><a href="{{ route('superadmin.playgrounds.trashed') }}" style="color:#2563eb;">Playground Terhapus</a> — Lihat dan pulihkan data soft-deleted</li>
        </ul>
    </div>
@endsection
