@extends('layouts.app')

@section('content')
    <div>
        <h1 style="font-size:1.5rem;font-weight:600;margin-bottom:0.5rem;">Daftar Playground</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Playground yang tersedia. Klik Detail untuk informasi lengkap.
        </p>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1rem;">
            @forelse ($playgrounds as $playground)
                <div class="card" style="display:flex;flex-direction:column;gap:0.5rem;">
                    @if($playground->image)
                        <a href="{{ route('playgrounds.show', $playground) }}" style="display:block;border-radius:0.5rem;overflow:hidden;aspect-ratio:16/10;background:#e5e7eb;">
                            <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="width:100%;height:100%;object-fit:cover;" />
                        </a>
                    @endif
                    <div>
                        <h3 style="font-weight:600;font-size:1rem;">
                            <a href="{{ route('playgrounds.show', $playground) }}" style="text-decoration:none;color:#111827;">
                                {{ $playground->name }}
                            </a>
                        </h3>
                        <p style="font-size:0.8rem;color:#6b7280;">{{ Str::limit($playground->address, 50) }}</p>
                    </div>
                    <p style="font-size:0.9rem;font-weight:500;color:#111827;">
                        Rp {{ number_format($playground->price_per_hour, 0, ',', '.') }} / jam
                    </p>
                    <div style="margin-top:0.25rem;">
                        <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-primary" style="font-size:0.85rem;">Detail</a>
                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('customer.playgrounds.book', $playground) }}" class="btn btn-outline" style="font-size:0.85rem;">Booking</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline" style="font-size:0.85rem;">Login untuk Booking</a>
                        @endauth
                    </div>
                </div>
            @empty
                <p style="font-size:0.9rem;color:#6b7280;">Belum ada playground.</p>
            @endforelse
        </div>

        <div style="margin-top:1rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection
