@extends('layouts.app')

@section('content')
    <div style="max-width:640px;margin:0 auto;">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Booking Playground</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Pilih tanggal dan jam booking untuk <strong>{{ $playground->name }}</strong>.
        </p>

        <div class="card" style="margin-bottom:1rem;">
            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.25rem;">Ringkasan</h2>
            <p style="font-size:0.85rem;color:#4b5563;margin-bottom:0.25rem;">{{ $playground->address }}</p>
            <p style="font-size:0.85rem;color:#4b5563;margin-bottom:0;">
                Harga: <strong>Rp {{ number_format($playground->price_per_hour,0,',','.') }} / jam</strong><br>
                Jam operasional: {{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}
            </p>
        </div>

        <form method="POST" action="{{ route('customer.playgrounds.book.store', $playground) }}" class="card">
            @csrf

            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <label class="form-label" for="booking_date">Tanggal Booking</label>
                    <input id="booking_date" type="date" name="booking_date" class="form-control" value="{{ old('booking_date') }}" required />
                    @error('booking_date')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:140px;">
                        <label class="form-label" for="start_time">Jam Mulai</label>
                        <input id="start_time" type="time" name="start_time" class="form-control" value="{{ old('start_time') }}" required />
                        @error('start_time')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="flex:1;min-width:140px;">
                        <label class="form-label" for="end_time">Jam Selesai</label>
                        <input id="end_time" type="time" name="end_time" class="form-control" value="{{ old('end_time') }}" required />
                        @error('end_time')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div style="margin-top:1rem;display:flex;justify-content:space-between;gap:0.5rem;">
                <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-outline">Kembali</a>
                <button type="submit" class="btn btn-primary">Konfirmasi Booking</button>
            </div>
        </form>
    </div>
@endsection

