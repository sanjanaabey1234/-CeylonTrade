@props(['pattern' => 'batik', 'label' => null, 'photo' => null, 'alt' => '', 'eager' => false])
@if ($photo)
@php $src = preg_match('/(^|\s)h-(5|6|8|10|12|14|16|20)(\s|$)/', $attributes->get('class', '')) ? \App\Support\ProductPhotos::small($photo) : $photo; @endphp
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-white']) }}>
    <img src="{{ $src }}" alt="{{ $alt }}" width="640" height="640" @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" class="photo absolute inset-0 h-full w-full object-cover">
    @if ($label)<span class="absolute bottom-2 left-2 rounded-md bg-black/60 px-2 py-1 text-[11px] font-medium text-white">{{ $label }}</span>@endif
    {{ $slot }}
</div>
@else
@php
    $id = 'p'.substr(md5($pattern.uniqid('', true)), 0, 8);
    // Product-photo stand-ins for general goods: a tinted backdrop with a large line icon.
    $tints = [
        'sky' => ['#e0f2fe', '#bae6fd', '#075985'], 'slate' => ['#f1f5f9', '#cbd5e1', '#1e293b'], 'indigo' => ['#e0e7ff', '#c7d2fe', '#3730a3'],
        'violet' => ['#ede9fe', '#ddd6fe', '#5b21b6'], 'rose' => ['#ffe4e6', '#fecdd3', '#9f1239'], 'pink' => ['#fce7f3', '#fbcfe8', '#9d174d'],
        'amber' => ['#fef3c7', '#fde68a', '#92400e'], 'orange' => ['#ffedd5', '#fed7aa', '#9a3412'], 'emerald' => ['#d1fae5', '#a7f3d0', '#065f46'],
        'lime' => ['#ecfccb', '#d9f99d', '#3f6212'], 'teal' => ['#ccfbf1', '#99f6e4', '#115e59'], 'stone' => ['#f5f5f4', '#e7e5e4', '#44403c'],
        'red' => ['#fee2e2', '#fecaca', '#991b1b'], 'cyan' => ['#cffafe', '#a5f3fc', '#155e75'],
    ];
    $glyphs = [
        'phone' => ['sky', '<rect x="7" y="2.5" width="10" height="19" rx="2"/><path d="M11 18.5h2"/>'],
        'tablet' => ['sky', '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M11 18h2"/>'],
        'laptop' => ['slate', '<rect x="5" y="5" width="14" height="10" rx="1"/><path d="M2 19h20l-2-4H4z"/>'],
        'monitor' => ['slate', '<rect x="3" y="4" width="18" height="12" rx="1"/><path d="M9 20h6M12 16v4"/>'],
        'mouse' => ['slate', '<rect x="6" y="3" width="12" height="18" rx="6"/><path d="M12 3v6"/>'],
        'keys' => ['stone', '<rect x="2" y="7" width="20" height="11" rx="1"/><path d="M6 7v7M10 7v7M14 7v7M18 7v7M2 14h20"/>'],
        'printer' => ['slate', '<path d="M7 9V3h10v6"/><rect x="3" y="9" width="18" height="8" rx="1"/><path d="M7 14h10v7H7z"/>'],
        'wifi' => ['indigo', '<path d="M5 12.5a10 10 0 0 1 14 0M8.5 15.5a5 5 0 0 1 7 0M2 9a15 15 0 0 1 20 0"/><circle cx="12" cy="19" r="1"/>'],
        'plug' => ['indigo', '<path d="M9 2v5M15 2v5M6 7h12v4a6 6 0 0 1-12 0zM12 17v5"/>'],
        'battery' => ['indigo', '<rect x="2" y="7" width="18" height="10" rx="2"/><path d="M22 10v4M6 10v4M10 10v4"/>'],
        'tv' => ['indigo', '<rect x="2" y="5" width="20" height="13" rx="1"/><path d="M8 21h8M9 2l3 3 3-3"/>'],
        'headphones' => ['violet', '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3" y="14" width="4" height="7" rx="1.5"/><rect x="17" y="14" width="4" height="7" rx="1.5"/>'],
        'speaker' => ['violet', '<rect x="6" y="2.5" width="12" height="19" rx="2"/><circle cx="12" cy="14" r="3.5"/><circle cx="12" cy="7" r="1.2"/>'],
        'mic' => ['violet', '<rect x="9" y="2" width="6" height="12" rx="3"/><path d="M5 11a7 7 0 0 0 14 0M12 18v4M8 22h8"/>'],
        'camera' => ['stone', '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>'],
        'watch' => ['amber', '<circle cx="12" cy="12" r="5.5"/><path d="M12 9.5V12l1.5 1.5M9 6.5L9.5 2h5l.5 4.5M9 17.5l.5 4.5h5l.5-4.5"/>'],
        'gamepad' => ['violet', '<path d="M6 8h12a4 4 0 0 1 4 4v1a3 3 0 0 1-5.5 1.7L15 13H9l-1.5 1.7A3 3 0 0 1 2 13v-1a4 4 0 0 1 4-4z"/><path d="M7 10v3M5.5 11.5h3M16 11h.01M18 12.5h.01"/>'],
        'chair' => ['stone', '<path d="M7 3h10v9H7zM5 12h14M12 12v6M7 21l5-3 5 3M5 9v3M19 9v3"/>'],
        'fridge' => ['cyan', '<rect x="5" y="2" width="14" height="20" rx="2"/><path d="M5 10h14M8 6v2M8 13v3"/>'],
        'washer' => ['sky', '<rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="13" r="5"/><path d="M7 5.5h2"/>'],
        'fan' => ['teal', '<circle cx="12" cy="9" r="6"/><path d="M12 9l3-3M12 9l-4-1M12 9l1 4M12 15v5M8 21h8"/>'],
        'blender' => ['orange', '<path d="M7 3h10l-1 11H8z"/><path d="M8 14h8l1 7H7z"/><circle cx="12" cy="18" r="1"/>'],
        'vacuum' => ['teal', '<path d="M15 3l-5 15"/><path d="M4 18h8a2 2 0 0 1 2 2v1H4z"/><rect x="13" y="2" width="5" height="7" rx="1.5"/>'],
        'iron' => ['stone', '<path d="M3 18h18v-3a6 6 0 0 0-6-6H9M9 9l1-3h6"/><path d="M3 18l3-6h15"/>'],
        'bottle' => ['teal', '<rect x="7" y="8" width="10" height="13" rx="3"/><path d="M10 8V5h4v3M9 3h6M7 13h10"/>'],
        'perfume' => ['pink', '<rect x="6" y="9" width="12" height="12" rx="3"/><path d="M10 9V6h4v3M9 4h6M15 2l2-1"/>'],
        'lipstick' => ['rose', '<rect x="8" y="12" width="8" height="10" rx="1"/><path d="M9 12V7l5-4v9"/>'],
        'pill' => ['emerald', '<rect x="3" y="8.5" width="18" height="7" rx="3.5" transform="rotate(-45 12 12)"/><path d="M9.5 9.5l5 5"/>'],
        'heart' => ['red', '<path d="M12 20s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 9c0 6-8 11-8 11z"/><path d="M5 12h4l1.5-2 2 4 1.5-2H19"/>'],
        'dress' => ['rose', '<path d="M9 2h6l-1 5 4 14H6l4-14z"/><path d="M10 7h4"/>'],
        'shirt' => ['cyan', '<path d="M8 3l-5 3 2 4 3-1.5V21h8V8.5L19 10l2-4-5-3c0 2-2 3-4 3s-4-1-4-3z"/>'],
        'kids' => ['pink', '<path d="M9 5l-4 2.5 1.5 3L9 9.5V19h6V9.5l2.5 1 1.5-3L15 5c0 1.5-1.3 2.5-3 2.5S9 6.5 9 5z"/><circle cx="12" cy="12.5" r="1"/>'],
        'shoe' => ['orange', '<path d="M2 18v-5l5-6 3 3 3-1 4 4 5 1v4z"/><path d="M2 15h20M9 11l1 1M11.5 10l1 1"/>'],
        'handbag' => ['pink', '<path d="M4 8h16l-1.5 13h-13z"/><path d="M8.5 8V6a3.5 3.5 0 0 1 7 0v2"/>'],
        'suitcase' => ['teal', '<rect x="4" y="7" width="16" height="13" rx="2"/><path d="M9 7V4h6v3M9 7v13M15 7v13"/>'],
        'ring' => ['amber', '<circle cx="12" cy="15" r="6"/><path d="M9 4h6l2 3-5 3-5-3z"/>'],
        'glasses' => ['slate', '<circle cx="6.5" cy="14" r="3.5"/><circle cx="17.5" cy="14" r="3.5"/><path d="M10 14h4M3 14l1-6M21 14l-1-6"/>'],
        'sofa' => ['amber', '<path d="M4 11V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"/><path d="M2 12a2 2 0 0 1 4 0v2h12v-2a2 2 0 0 1 4 0v5H2zM5 17v2M19 17v2"/>'],
        'bed' => ['indigo', '<path d="M3 7v12M3 14h18v5M21 14v-2a3 3 0 0 0-3-3h-7v5"/><circle cx="7" cy="11" r="2"/>'],
        'lamp' => ['amber', '<path d="M8 3h8l3 8H5z"/><path d="M12 11v8M8 21h8"/>'],
        'spray' => ['cyan', '<path d="M8 10h7v11H8z"/><path d="M9 10V6h5l2 2M14 6h4M19 4l1-1M19 8l1 1"/>'],
        'pot' => ['orange', '<path d="M4 10h16v7a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M2 10h20M9 7a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v.5H9z"/>'],
        'cup' => ['amber', '<path d="M4 8h12v7a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M16 10h2a2.5 2.5 0 0 1 0 5h-2M8 2.5v3M12 2.5v3"/>'],
        'wrench' => ['orange', '<path d="M15 4a5 5 0 0 0-4.6 6.9L3 18.3 5.7 21l7.4-7.4A5 5 0 0 0 20 9l-3 1-2-2 1-3z"/>'],
        'bulb' => ['amber', '<path d="M9 18h6M10 21h4M8 14a6 6 0 1 1 8 0c-1 1-1 2-1 4H9c0-2 0-3-1-4z"/>'],
        'plant' => ['emerald', '<path d="M7 14h10l-1.5 7h-7z"/><path d="M12 14V8M12 9c-3 0-5-2-5-5 3 0 5 2 5 5zM12 11c0-3 2-5 5-5 0 3-2 5-5 5z"/>'],
        'grocery' => ['lime', '<path d="M3 10h18l-2 10H5z"/><path d="M7 10l4-6M17 10l-4-6M9 14v3M15 14v3M12 14v3"/>'],
        'produce' => ['lime', '<path d="M12 7c-2-1.5-7-1.5-7 5 0 5 3 9 5 9 1 0 1.3-.5 2-.5s1 .5 2 .5c2 0 5-4 5-9 0-6.5-5-6.5-7-5z"/><path d="M12 7c0-2 1-4 3-4"/>'],
        'rice' => ['amber', '<path d="M12 21V6M12 8c-2-1-3-3-3-5 2 1 3 3 3 5zM12 8c2-1 3-3 3-5-2 1-3 3-3 5zM12 13c-2-1-4-2-4-5 2 0 4 2 4 5zM12 13c2-1 4-2 4-5-2 0-4 2-4 5zM12 18c-2-1-4-2-4-5 2 0 4 2 4 5zM12 18c2-1 4-2 4-5-2 0-4 2-4 5z"/>'],
        'babybottle' => ['pink', '<path d="M9 8h6v11a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2z"/><path d="M10 8V6h4v2M11 6V3h2v3M9 12h3M9 15h3"/>'],
        'stroller' => ['rose', '<path d="M4 4h2l2 9h11a7 7 0 0 0-7-7v7"/><circle cx="8" cy="19" r="2"/><circle cx="17" cy="19" r="2"/>'],
        'paw' => ['orange', '<circle cx="12" cy="16" r="4"/><circle cx="5.5" cy="10" r="2"/><circle cx="9.5" cy="5.5" r="2"/><circle cx="14.5" cy="5.5" r="2"/><circle cx="18.5" cy="10" r="2"/>'],
        'fish' => ['cyan', '<path d="M2 12c4-6 12-6 16 0-4 6-12 6-16 0zM18 12l4-4v8z"/><circle cx="7" cy="11" r=".8"/>'],
        'blocks' => ['amber', '<rect x="3" y="13" width="8" height="8"/><rect x="13" y="13" width="8" height="8"/><rect x="8" y="3" width="8" height="8"/>'],
        'car' => ['red', '<path d="M3 16v-4l2.5-5h13L21 12v4z"/><path d="M3 12h18"/><circle cx="7" cy="16.5" r="2"/><circle cx="17" cy="16.5" r="2"/>'],
        'helmet' => ['slate', '<path d="M3 16a9 9 0 0 1 18 0v2H3z"/><path d="M12 7v4h9"/>'],
        'ball' => ['emerald', '<circle cx="12" cy="12" r="9"/><path d="M12 7l4 3-1.5 4.5h-5L8 10zM12 3v4M21 11l-5-1M15 21l-.5-6.5M9 21l.5-6.5M3 11l5-1"/>'],
        'dumbbell' => ['slate', '<path d="M6.5 6.5v11M17.5 6.5v11M3 9v6M21 9v6M6.5 12h11"/>'],
        'bike' => ['teal', '<circle cx="6" cy="16" r="4"/><circle cx="18" cy="16" r="4"/><path d="M6 16l4-8h5l3 8M10 8l2 8h-6M13 5h3"/>'],
        'tent' => ['emerald', '<path d="M12 3L2 21h20zM12 3v18M8.5 21L12 14l3.5 7"/>'],
        'book' => ['indigo', '<path d="M4 19V5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M8 7h7M4 19a2 2 0 0 0 2 2h13v-2"/>'],
        'pen' => ['violet', '<path d="M16 3l5 5L9 20l-6 1 1-6z"/><path d="M14 5l5 5"/>'],
        'guitar' => ['amber', '<path d="M14 10l6-6M18.5 2.5l3 3"/><path d="M13 7a4 4 0 0 0-4 2 4 4 0 0 0-5 1.5c-2 2.5-1 7 2 9.5s7 4 9.5 2a4 4 0 0 0 1.5-5 4 4 0 0 0 2-4z"/><circle cx="10" cy="14" r="1.5"/>'],
        'drum' => ['red', '<ellipse cx="12" cy="8" rx="8" ry="3"/><path d="M4 8v8c0 1.7 3.6 3 8 3s8-1.3 8-3V8M5 3l5 5M19 3l-5 5"/>'],
    ];
    $defs = match ($pattern) {
        'batik' => ['#1e3a8a', '<circle cx="20" cy="20" r="9" fill="#d97706" opacity=".85"/><circle cx="20" cy="20" r="4" fill="#fde68a"/><path d="M0 40 Q10 30 20 40 T40 40" stroke="#93c5fd" stroke-width="1.5" fill="none"/><path d="M5 5l6 3M30 8l4 6M8 30l5-2" stroke="#bfdbfe" stroke-width=".8"/>', 40],
        'batik2' => ['#7f1d1d', '<path d="M20 6c4 6 4 10 0 14-4-4-4-8 0-14zM20 34c-4-6-4-10 0-14 4 4 4 8 0 14zM6 20c6-4 10-4 14 0-4 4-8 4-14 0zM34 20c-6 4-10 4-14 0 4-4 8-4 14 0z" fill="#fbbf24" opacity=".9"/><circle cx="20" cy="20" r="2.5" fill="#fff7ed"/>', 40],
        'stripes' => ['#f5efe1', '<rect width="40" height="6" fill="#1e3a8a"/><rect y="9" width="40" height="3" fill="#b91c1c"/><rect y="16" width="40" height="2" fill="#1e3a8a"/><rect y="24" width="40" height="7" fill="#1e3a8a"/><rect y="34" width="40" height="2" fill="#b91c1c"/>', 40],
        'stripes2' => ['#ecfdf5', '<rect width="14" height="40" fill="#047857" opacity=".55"/><rect width="40" height="14" fill="#047857" opacity=".55"/><rect x="20" width="3" height="40" fill="#f59e0b" opacity=".7"/>', 40],
        'lace' => ['#f3ead8', '<circle cx="20" cy="20" r="12" fill="none" stroke="#fff" stroke-width="2"/><circle cx="20" cy="20" r="7" fill="none" stroke="#fff" stroke-width="1.2" stroke-dasharray="2 2"/><circle cx="20" cy="20" r="2" fill="#fff"/><circle cx="0" cy="0" r="6" fill="none" stroke="#fff" stroke-width="1.2"/><circle cx="40" cy="40" r="6" fill="none" stroke="#fff" stroke-width="1.2"/>', 40],
        'brass' => ['#78350f', '<circle cx="20" cy="20" r="16" fill="#d4a017"/><circle cx="20" cy="20" r="11" fill="none" stroke="#fde68a" stroke-width="1.5"/><circle cx="20" cy="20" r="6" fill="#b45309"/><circle cx="20" cy="20" r="2.5" fill="#fef3c7"/>', 40],
        'clay' => ['#c2410c', '<rect y="16" width="40" height="8" fill="#7c2d12" opacity=".7"/><path d="M0 20l5-4 5 4 5-4 5 4 5-4 5 4 5-4 5 4" stroke="#fed7aa" stroke-width="1.2" fill="none"/>', 40],
        'fibre' => ['#f1e4c7', '<path d="M0 10l10-10 10 10 10-10 10 10" stroke="#991b1b" stroke-width="4" fill="none"/><path d="M0 26l10-10 10 10 10-10 10 10" stroke="#1c1917" stroke-width="3" fill="none"/><path d="M0 38l10-6 10 6 10-6 10 6" stroke="#991b1b" stroke-width="2" fill="none"/>', 40],
        'palm' => ['#e7cf8f', '<rect x="0" y="0" width="20" height="10" fill="#d6b56a"/><rect x="20" y="10" width="20" height="10" fill="#d6b56a"/><rect x="0" y="20" width="20" height="10" fill="#b45309" opacity=".55"/><rect x="20" y="30" width="20" height="10" fill="#d6b56a"/>', 40],
        'paper' => ['#faf7f0', '<path d="M0 8h40M0 18h40M0 28h40M0 38h40" stroke="#e7e2d5" stroke-width="1"/><path d="M6 0v40" stroke="#fca5a5" stroke-width=".8"/>', 40],
        'wood' => ['#57351f', '<path d="M0 10 Q20 4 40 10M0 20 Q20 14 40 20M0 30 Q20 24 40 30" stroke="#7c4a2a" stroke-width="2" fill="none"/>', 40],
        'gem' => ['#0c1e4a', '<path d="M20 6l10 8-10 20-10-20z" fill="#2563eb"/><path d="M20 6l10 8H10z" fill="#60a5fa"/><path d="M20 14l-3 0 3 20 3-20z" fill="#93c5fd" opacity=".6"/><circle cx="4" cy="4" r="1" fill="#dbeafe"/><circle cx="36" cy="34" r="1" fill="#dbeafe"/>', 40],
        'silver' => ['#475569', '<circle cx="20" cy="20" r="11" fill="none" stroke="#e2e8f0" stroke-width="1.2"/><path d="M20 9c3 4 3 7 0 11-3-4-3-7 0-11zM20 31c-3-4-3-7 0-11 3 4 3 7 0 11zM9 20c4-3 7-3 11 0-4 3-7 3-11 0zM31 20c-4 3-7 3-11 0 4-3 7-3 11 0z" fill="none" stroke="#cbd5e1" stroke-width="1"/><circle cx="0" cy="0" r="4" fill="none" stroke="#94a3b8"/><circle cx="40" cy="40" r="4" fill="none" stroke="#94a3b8"/>', 40],
        'moon' => ['#1e293b', '<circle cx="20" cy="20" r="12" fill="#e0e7ff" opacity=".9"/><circle cx="16" cy="16" r="6" fill="#a5b4fc" opacity=".6"/><circle cx="20" cy="20" r="12" fill="none" stroke="#c7d2fe" stroke-width="1.5"/>', 40],
        'leather' => ['#92400e', '<rect x="4" y="4" width="32" height="32" rx="3" fill="#b45309"/><rect x="7" y="7" width="26" height="26" rx="2" fill="none" stroke="#fde68a" stroke-width="1" stroke-dasharray="2 2"/>', 40],
        'coconut' => ['#44281a', '<circle cx="20" cy="20" r="13" fill="#7c4a2a"/><circle cx="20" cy="20" r="9" fill="none" stroke="#a16207" stroke-width="1.5"/><circle cx="20" cy="20" r="4" fill="#fef3c7"/><circle cx="0" cy="40" r="6" fill="#5b3a24"/>', 40],
        'coir' => ['#a16207', '<path d="M0 5h40M0 15h40M0 25h40M0 35h40" stroke="#713f12" stroke-width="3"/><path d="M5 0v40M15 0v40M25 0v40M35 0v40" stroke="#ca8a04" stroke-width="2" opacity=".7"/>', 40],
        'canvas' => ['#fef3c7', '<rect width="40" height="22" fill="#fb923c" opacity=".55"/><circle cx="28" cy="12" r="6" fill="#fde047"/><path d="M0 26 Q10 18 20 24 T40 22V40H0z" fill="#065f46" opacity=".8"/><path d="M0 32 Q14 28 24 33 T40 32" stroke="#0e7490" stroke-width="2" fill="none"/>', 40],
        'toy' => ['#fdf2f8', '<circle cx="10" cy="10" r="4" fill="#f9a8d4"/><circle cx="30" cy="10" r="4" fill="#a5f3fc"/><circle cx="10" cy="30" r="4" fill="#fde68a"/><circle cx="30" cy="30" r="4" fill="#bbf7d0"/><circle cx="20" cy="20" r="3" fill="#c4b5fd"/>', 40],
        'lantern' => ['#1e1b4b', '<path d="M20 4l8 8-8 8-8-8z" fill="#facc15"/><path d="M20 20l8 8-8 8-8-8z" fill="#f472b6"/><path d="M4 12l8 8-8 8z" fill="#38bdf8" opacity=".8"/><path d="M36 12l-8 8 8 8z" fill="#4ade80" opacity=".8"/>', 40],
        'reed' => ['#d9c08a', '<path d="M0 0l40 40M-10 10l40 40M10 -10l40 40" stroke="#a16207" stroke-width="4" opacity=".55"/><path d="M40 0L0 40M50 10L10 50M30 -10L-10 30" stroke="#7c2d12" stroke-width="2" opacity=".45"/>', 40],
        'gift' => ['#7f1d1d', '<rect x="16" width="8" height="40" fill="#fbbf24"/><rect y="16" width="40" height="8" fill="#fbbf24"/><circle cx="20" cy="20" r="5" fill="#fde68a"/>', 40],
        'tea' => ['#14532d', '<path d="M8 20c0-8 8-14 14-12-1 8-7 14-14 12z" fill="#22c55e"/><path d="M8 20c4-3 8-6 14-12" stroke="#bbf7d0" stroke-width=".8" fill="none"/><path d="M26 36c0-6 6-11 11-9-1 6-6 10-11 9z" fill="#4ade80" opacity=".8"/>', 40],
        'spice' => ['#7c2d12', '<rect x="4" y="6" width="32" height="5" rx="2.5" fill="#c2410c"/><rect x="4" y="17" width="32" height="5" rx="2.5" fill="#ea580c"/><rect x="4" y="28" width="32" height="5" rx="2.5" fill="#9a3412"/><circle cx="36" cy="36" r="2" fill="#facc15"/>', 40],
        'herbal' => ['#365314', '<circle cx="20" cy="20" r="9" fill="#84cc16" opacity=".5"/><path d="M20 8v24M12 14c4 2 6 4 8 8M28 14c-4 2-6 4-8 8" stroke="#ecfccb" stroke-width="1.3" fill="none"/>', 40],
        'soap' => ['#fdf4ff', '<rect x="6" y="10" width="28" height="18" rx="6" fill="#f5d0fe"/><rect x="10" y="14" width="20" height="10" rx="4" fill="#fae8ff"/><circle cx="34" cy="34" r="3" fill="#e9d5ff"/><circle cx="6" cy="34" r="2" fill="#e9d5ff"/>', 40],
        'ceramic' => ['#0e7490', '<circle cx="20" cy="20" r="14" fill="#22d3ee" opacity=".5"/><circle cx="20" cy="20" r="8" fill="#ecfeff" opacity=".7"/><path d="M0 40 Q20 28 40 40" stroke="#164e63" stroke-width="2" fill="none"/>', 40],
        default => ['#e7e5e4', '', 40],
    };
@endphp
@if (isset($glyphs[$pattern]))
@php [$t1, $t2, $ink] = $tints[$glyphs[$pattern][0]]; @endphp
<div {{ $attributes->merge(['class' => 'relative overflow-hidden']) }} style="background: radial-gradient(circle at 50% 42%, {{ $t1 }} 0%, {{ $t2 }} 100%)">
    <svg class="absolute inset-0 h-full w-full opacity-40" aria-hidden="true"><defs><pattern id="{{ $id }}" width="14" height="14" patternUnits="userSpaceOnUse"><circle cx="2" cy="2" r="1" fill="{{ $ink }}" opacity=".25"/></pattern></defs><rect width="100%" height="100%" fill="url(#{{ $id }})"/></svg>
    <svg class="absolute left-1/2 top-1/2 h-[52%] w-[52%] -translate-x-1/2 -translate-y-1/2 drop-shadow-sm" viewBox="0 0 24 24" fill="none" stroke="{{ $ink }}" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $glyphs[$pattern][1] !!}</svg>
    <div class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"></div>
    @if ($label)<span class="absolute bottom-2 left-2 rounded bg-black/50 px-1.5 py-0.5 text-[10px] font-medium text-white">{{ $label }}</span>@endif
    {{ $slot }}
</div>
@else
<div {{ $attributes->merge(['class' => 'relative overflow-hidden']) }}>
    <svg class="absolute inset-0 h-full w-full" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <defs><pattern id="{{ $id }}" width="{{ $defs[2] }}" height="{{ $defs[2] }}" patternUnits="userSpaceOnUse"><rect width="100%" height="100%" fill="{{ $defs[0] }}"/>{!! $defs[1] !!}</pattern></defs>
        <rect width="100%" height="100%" fill="url(#{{ $id }})"/>
    </svg>
    <div class="absolute inset-0 bg-gradient-to-t from-black/25 to-transparent"></div>
    @if ($label)<span class="absolute bottom-2 left-2 rounded bg-black/50 px-1.5 py-0.5 text-[10px] font-medium text-white">{{ $label }}</span>@endif
    {{ $slot }}
</div>
@endif
@endif
