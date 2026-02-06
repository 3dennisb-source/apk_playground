@php
    /** @var \App\Models\Playground $playground */
    $imgStyle = $imgStyle ?? 'width:80px;height:56px;object-fit:cover;border-radius:0.375rem;border:1px solid #e5e7eb;';
@endphp
@if($playground->image ?? null)
    <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="{{ $imgStyle }}" />
@else
    <div style="width:80px;height:56px;background:#e5e7eb;border-radius:0.375rem;display:flex;align-items:center;justify-content:center;font-size:0.65rem;color:#6b7280;">—</div>
@endif
