@extends('layouts.app')

@section('content')
    <div class="card">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Admin Dashboard</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Ringkasan data Playground Booking App.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;">
            <div class="card" style="box-shadow:none;border-style:dashed;">
                <div style="font-size:0.75rem;color:#6b7280;margin-bottom:0.25rem;">Total User</div>
                <div style="font-size:1.5rem;font-weight:600;">{{ $usersCount }}</div>
            </div>
            <div class="card" style="box-shadow:none;border-style:dashed;">
                <div style="font-size:0.75rem;color:#6b7280;margin-bottom:0.25rem;">Total Playground</div>
                <div style="font-size:1.5rem;font-weight:600;">{{ $playgroundsCount }}</div>
            </div>
            <div class="card" style="box-shadow:none;border-style:dashed;">
                <div style="font-size:0.75rem;color:#6b7280;margin-bottom:0.25rem;">Total Booking</div>
                <div style="font-size:1.5rem;font-weight:600;">{{ $bookingsCount }}</div>
            </div>
        </div>
    </div>
@endsection

