@props([
    'image',
    'tint' => 'rgba(15, 23, 42, 0.68)',
])

<div aria-hidden="true" style="position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden;background-color:#ffffff;">
    <img src="{{ $image }}" alt="" style="width:100%;height:100%;object-fit:contain;object-position:center;padding:3.5rem 2rem 1.5rem;opacity:0.95;display:block;">
    <div style="position:absolute;inset:0;background:linear-gradient(180deg, rgba(15,23,42,0.74) 0%, {{ $tint }} 52%, rgba(15,23,42,0.80) 100%);"></div>
</div>
