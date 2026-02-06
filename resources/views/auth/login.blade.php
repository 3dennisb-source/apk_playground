@extends('layouts.app')

@section('content')
    <div style="max-width:420px;margin:0 auto;">
        <h1 style="font-size:1.5rem;font-weight:600;margin-bottom:0.5rem;">Masuk</h1>
        <p style="font-size:0.875rem;color:#6b7280;margin-bottom:1.5rem;">
            Masuk untuk mulai melakukan booking playground favorit Anda.
        </p>

        <form method="POST" action="{{ route('login.post') }}" class="card" style="padding:1.5rem;">
            @csrf

            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus />
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required />
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex;align-items:center;justify-content:space-between;font-size:0.8rem;">
                    <label style="display:flex;align-items:center;gap:0.35rem;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:0.75rem;">
                    Masuk
                </button>
            </div>
        </form>

        <p style="margin-top:1rem;font-size:0.8rem;text-align:center;color:#6b7280;">
            Belum punya akun?
            <a href="{{ route('register') }}" style="color:#2563eb;text-decoration:underline;">Daftar sekarang</a>
        </p>
    </div>
@endsection

