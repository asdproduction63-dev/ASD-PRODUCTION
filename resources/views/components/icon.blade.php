@props(['name'])
<svg {{ $attributes->merge(['class' => 'size-6', 'stroke-width' => '1.8']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('book')
            <path d="M4 5a2 2 0 0 1 2-2h13v16H6a2 2 0 0 0-2 2z"/><path d="M4 21V5"/><path d="M8 7h7"/><path d="M8 11h5"/>
            @break
        @case('pen')
            <path d="m12 19 7-7 3 3-7 7z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18z"/><circle cx="11" cy="11" r="2"/>
            @break
        @case('code')
            <path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/>
            @break
        @case('camera')
            <path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3z"/><circle cx="12" cy="13" r="3.5"/>
            @break
        @case('arrow-right')
            <path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>
            @break
        @case('whatsapp')
            <path d="M3 21l1.6-4.6A8.5 8.5 0 1 1 8 20z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 1c-1-.5-2-1.5-2.5-2.5l1-1-1-2z"/>
            @break
        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
            @break
        @case('home')
            <path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M10 21v-6h4v6"/>
            @break
        @case('search')
            <circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>
            @break
        @case('check')
            <path d="m5 12 5 5 9-10"/>
            @break
        @case('menu')
            <path d="M4 7h16"/><path d="M4 12h16"/><path d="M4 17h16"/>
            @break
        @case('close')
            <path d="M6 6l12 12"/><path d="M18 6 6 18"/>
            @break
        @case('users')
            <circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><path d="M16 4.6a3.5 3.5 0 0 1 0 6.8"/><path d="M18.5 14a6.5 6.5 0 0 1 3 6"/>
            @break
        @case('chevron-left')
            <path d="m15 18-6-6 6-6"/>
            @break
        @case('logout')
            <path d="M14 4.5h3.5a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H14"/><path d="M10 16.5 5.5 12 10 7.5"/><path d="M5.5 12H15"/>
            @break
        @case('arrow-down')
            <path d="M12 4.5v12"/><path d="m6.5 11.5 5.5 5.5 5.5-5.5"/><path d="M5 20h14"/>
            @break
        @case('lock')
            <rect x="4.5" y="10.5" width="15" height="10" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/>
            @break
        @case('grid')
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
            @break
        @case('images')
            <rect x="6.5" y="3" width="14.5" height="14.5" rx="2"/><path d="M3 7.5v11.5a2 2 0 0 0 2 2h11.5"/><circle cx="11" cy="8" r="1.6"/><path d="m21 14-3.6-3.6a1.5 1.5 0 0 0-2.1 0L8.5 17.5"/>
            @break
        @case('quote')
            <path d="M4 18c2.5-1 4-3.2 4-6V7H4v5h4"/><path d="M14 18c2.5-1 4-3.2 4-6V7h-4v5h4"/>
            @break
        @case('chat')
            <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.8A8 8 0 1 1 21 12z"/><path d="M8.5 11h.01"/><path d="M12 11h.01"/><path d="M15.5 11h.01"/>
            @break
    @endswitch
</svg>
