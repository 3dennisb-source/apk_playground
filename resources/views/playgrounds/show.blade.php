@extends('layouts.app')

@section('content')
    <div style="display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:1.5rem;align-items:flex-start;">
        <section class="card">
            @if($playground->image)
                <div style="margin-bottom:1rem;border-radius:0.5rem;overflow:hidden;aspect-ratio:16/9;background:#e5e7eb;">
                    <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="width:100%;height:100%;object-fit:cover;" />
                </div>
            @endif
            <h1 style="font-size:1.5rem;font-weight:600;margin-bottom:0.25rem;">{{ $playground->name }}</h1>
            <p style="font-size:0.85rem;color:#6b7280;margin-bottom:0.75rem;">
                {{ $playground->address }}
            </p>

            <div style="display:flex;flex-wrap:wrap;gap:0.75rem;font-size:0.85rem;margin-bottom:1rem;">
                <span class="badge">Rp {{ number_format($playground->price_per_hour,0,',','.') }} / jam</span>
                <span class="badge">Jam: {{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}</span>
                @if($playground->type)
                    <span class="badge">{{ $playground->type }}</span>
                @endif
                @if($playground->is_featured)
                    <span class="badge">Highlight</span>
                @endif
                @php $avg = $playground->reviews->avg('rating'); @endphp
                @if($avg)
                    <span class="badge">⭐ {{ number_format($avg,1) }}</span>
                @endif
            </div>

            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.25rem;">Deskripsi</h2>
            <p style="font-size:0.9rem;color:#4b5563;margin-bottom:1rem;">
                {{ $playground->description ?: 'Belum ada deskripsi.' }}
            </p>

            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Review Pengunjung</h2>
            @if($playground->reviews->isEmpty())
                <p style="font-size:0.85rem;color:#6b7280;">Belum ada review.</p>
            @else
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:0.5rem;">
                    @foreach($playground->reviews as $review)
                        <li style="border-radius:0.75rem;border:1px solid #e5e7eb;padding:0.5rem 0.75rem;font-size:0.85rem;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.25rem;">
                                <strong>{{ $review->user->name }}</strong>
                                <span>⭐ {{ $review->rating }}</span>
                            </div>
                            @if($review->comment)
                                <p style="margin:0;color:#4b5563;">{{ $review->comment }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            @auth
                @if($canReview && auth()->user()->isCustomer())
                    <div style="margin-top:1rem;border-top:1px solid #e5e7eb;padding-top:0.75rem;">
                        <h3 style="font-size:0.95rem;font-weight:600;margin-bottom:0.5rem;">Tulis Review</h3>
                        <form method="POST" action="{{ route('customer.playgrounds.reviews.store', $playground) }}" style="display:flex;flex-direction:column;gap:0.5rem;">
                            @csrf
                            <div style="display:flex;gap:0.75rem;align-items:center;">
                                <label class="form-label" style="margin-bottom:0;">Rating</label>
                                <select name="rating" class="form-control" style="max-width:120px;">
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                                @error('rating')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="form-label" for="comment">Komentar (opsional)</label>
                                <textarea id="comment" name="comment" rows="3" class="form-control">{{ old('comment') }}</textarea>
                                @error('comment')
                                    <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary" style="align-self:flex-end;">Kirim Review</button>
                        </form>
                    </div>
                @endif
            @endauth
        </section>

        <aside>
            <div class="card" style="margin-bottom:1rem;">
                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Lokasi</h2>
                <div id="playground-map" style="width:100%;height:260px;border-radius:0.75rem;overflow:hidden;border:1px solid #e5e7eb;"></div>
                <p style="font-size:0.8rem;color:#6b7280;margin-top:0.5rem;">
                    Titik lokasi didasarkan pada koordinat latitude/longitude yang diisi owner.
                </p>
            </div>

            <div class="card">
                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Booking</h2>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.playgrounds.book', $playground) }}" class="btn btn-primary" style="width:100%;">Pilih Tanggal & Jam</a>
                    @else
                        <p style="font-size:0.85rem;color:#6b7280;">Login sebagai customer untuk melakukan booking.</p>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">Login untuk Booking</a>
                @endauth
            </div>
        </aside>
    </div>
@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const container = document.getElementById('playground-map');
        if (container) {
            const lat = {{ $playground->latitude ?? 'null' }};
            const lng = {{ $playground->longitude ?? 'null' }};
            const map = L.map('playground-map').setView([lat || -2.5489, lng || 118.0149], lat && lng ? 14 : 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            if (lat && lng) {
                const marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup(`<strong>{{ $playground->name }}</strong><br>{{ $playground->address }}`);
            }
        }
    </script>
@endpush

