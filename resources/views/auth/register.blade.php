@extends('layouts.app')

@section('content')
    <div style="max-width:480px;margin:0 auto;">
        <h1 style="font-size:1.5rem;font-weight:600;margin-bottom:0.5rem;">Daftar Akun</h1>
        <p style="font-size:0.875rem;color:#6b7280;margin-bottom:1.5rem;">
            Daftar gratis dan temukan playground terbaik di sekitar Anda. Booking lapangan jadi lebih mudah — cukup pilih waktu, bayar, dan main.
        </p>

        <form method="POST" action="{{ route('register.post') }}" class="card" style="padding:1.5rem;">
            @csrf

            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <label class="form-label" for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus />
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required />
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
                    <div style="flex:1;min-width:140px;">
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required />
                        @error('password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="flex:1;min-width:140px;">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required />
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.75rem;">
                    Daftar
                </button>
            </div>
        </form>

        <p style="margin-top:1rem;font-size:0.8rem;text-align:center;color:#6b7280;">
            Sudah punya akun?
            <a href="{{ route('login') }}" style="color:#2563eb;text-decoration:underline;">Masuk</a>
        </p>
    </div>
@endsection

