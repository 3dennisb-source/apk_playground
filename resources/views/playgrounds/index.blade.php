@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Semua Playground</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Daftar playground yang tersedia di sistem.</p>
        </div>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Harga / Jam</th>
                    <th>Jam Operasional</th>
                    <th>Rating</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($playgrounds as $playground)
                    <tr>
                        <td>@include('playgrounds._thumbnail', ['playground' => $playground])</td>
                        <td>{{ $playground->name }}</td>
                        <td style="font-size:0.8rem;color:#6b7280;">{{ $playground->address }}</td>
                        <td>Rp {{ number_format($playground->price_per_hour,0,',','.') }}</td>
                        <td>{{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}</td>
                        <td>
                            @if($playground->avg_rating)
                                ⭐ {{ number_format($playground->avg_rating,1) }}
                            @else
                                <span style="font-size:0.8rem;color:#9ca3af;">Belum ada</span>
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-outline" style="font-size:0.8rem;">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="font-size:0.85rem;color:#6b7280;">Belum ada playground.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection

