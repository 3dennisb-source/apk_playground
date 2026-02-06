@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Playground Saya</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Kelola playground yang Anda miliki.</p>
        </div>
        <a href="{{ route('owner.playgrounds.create') }}" class="btn btn-primary">Tambah Playground</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Harga / Jam</th>
                    <th>Booking</th>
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
                        <td>{{ $playground->bookings_count }}</td>
                        <td style="text-align:right;display:flex;gap:0.25rem;justify-content:flex-end;">
                            <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-outline" style="font-size:0.8rem;">Lihat</a>
                            <a href="{{ route('owner.playgrounds.edit', $playground) }}" class="btn btn-outline" style="font-size:0.8rem;">Edit</a>
                            <form method="POST" action="{{ route('owner.playgrounds.destroy', $playground) }}" onsubmit="return confirm('Hapus playground ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="font-size:0.8rem;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="font-size:0.85rem;color:#6b7280;">Anda belum menambahkan playground.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection

