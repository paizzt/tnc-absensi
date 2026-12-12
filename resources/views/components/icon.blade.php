@props([
    'name',
    'size' => 20,
])

<svg
    {{ $attributes->except('style')->merge([
        'width' => $size,
        'height' => $size,
        'viewBox' => '0 0 24 24',
        'fill' => 'none',
        'stroke' => 'currentColor',
        'stroke-width' => '1.85',
        'stroke-linecap' => 'round',
        'stroke-linejoin' => 'round',
        'aria-hidden' => 'true',
    ]) }}
    style="flex-shrink: 0; vertical-align: -0.15em;{{ $attributes->get('style') ? ' ' . $attributes->get('style') : '' }}"
>
    @switch($name)
        {{-- Core Sidebar & Navigation Icons --}}
        @case('dashboard')
            <rect x="3.5" y="3.5" width="7" height="7" rx="1.75"/>
            <rect x="13.5" y="3.5" width="7" height="7" rx="1.75"/>
            <rect x="3.5" y="13.5" width="7" height="7" rx="1.75"/>
            <rect x="13.5" y="13.5" width="7" height="7" rx="1.75"/>
            @break

        @case('camera')
            <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.3a1.5 1.5 0 0 0 1.25-.67l.65-.98A1.5 1.5 0 0 1 10.95 3.7h2.1a1.5 1.5 0 0 1 1.25.65l.65.98a1.5 1.5 0 0 0 1.25.67h1.3A2.5 2.5 0 0 1 20 8.5v8.5a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17V8.5Z"/>
            <circle cx="12" cy="12.5" r="3.25"/>
            @break

        @case('qr-scan')
            <path d="M4 8V6a2 2 0 0 1 2-2h2"/>
            <path d="M16 4h2a2 2 0 0 1 2 2v2"/>
            <path d="M20 16v2a2 2 0 0 1-2 2h-2"/>
            <path d="M8 20H6a2 2 0 0 1-2-2v-2"/>
            <rect x="7.5" y="7.5" width="3.5" height="3.5" rx="0.75"/>
            <rect x="13" y="7.5" width="3.5" height="3.5" rx="0.75"/>
            <rect x="7.5" y="13" width="3.5" height="3.5" rx="0.75"/>
            <path d="M13.5 13.5h3v3h-3z"/>
            @break

        @case('document')
            <path d="M14 3.5H7.5A2.5 2.5 0 0 0 5 6v12a2.5 2.5 0 0 0 2.5 2.5h9A2.5 2.5 0 0 0 19 18V8.5L14 3.5Z"/>
            <path d="M14 3.5V8.5h5"/>
            <path d="M9 12.5h6"/>
            <path d="M9 16h4"/>
            @break

        @case('spreadsheet')
            <path d="M14 3.5H7.5A2.5 2.5 0 0 0 5 6v12a2.5 2.5 0 0 0 2.5 2.5h9A2.5 2.5 0 0 0 19 18V8.5L14 3.5Z"/>
            <path d="M14 3.5V8.5h5"/>
            <path d="M8.5 12h7"/>
            <path d="M8.5 15.5h7"/>
            <path d="M11.5 12v5"/>
            @break

        @case('chart')
            <rect x="4" y="4" width="16" height="16" rx="2.5"/>
            <path d="M8.5 15.5v-3.5"/>
            <path d="M12 15.5v-7"/>
            <path d="M15.5 15.5v-5"/>
            @break

        @case('trend')
            <path d="M4 18.5h16"/>
            <path d="m5.5 14.5 4.2-4.2 3.3 3.2 5.5-6"/>
            <path d="M15 7.5h3.5V11"/>
            @break

        @case('pie-chart')
            <path d="M20 12a8 8 0 1 1-8-8v8h8Z"/>
            <path d="M15 4.5A8 8 0 0 1 19.5 9H15V4.5Z"/>
            @break

        @case('institution')
            <path d="M3.5 9.5 12 4l8.5 5.5H3.5Z"/>
            <path d="M6 10v7.5"/>
            <path d="M10 10v7.5"/>
            <path d="M14 10v7.5"/>
            <path d="M18 10v7.5"/>
            <path d="M3.5 19.5h17"/>
            @break

        @case('database')
            <ellipse cx="12" cy="6" rx="7.5" ry="2.75"/>
            <path d="M4.5 6v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75V6"/>
            <path d="M4.5 12v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75v-6"/>
            @break

        @case('chevron-down')
            <path d="m6 9 6 6 6-6"/>
            @break

        @case('chevron-right')
            <path d="m9 6 6 6-6 6"/>
            @break

        @case('arrow-left')
            <path d="M19 12H5"/>
            <path d="m11 6-6 6 6 6"/>
            @break

        @case('menu')
            <path d="M4 7h16"/>
            <path d="M4 12h16"/>
            <path d="M4 17h16"/>
            @break

        @case('close')
            <path d="M6 6l12 12"/>
            <path d="M18 6 6 18"/>
            @break

        @case('clock')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="M12 7.5V12l3 2"/>
            @break

        @case('stopwatch')
            <path d="M10 3h4"/>
            <path d="M12 14v-3.5"/>
            <circle cx="12" cy="13.5" r="7"/>
            <path d="m17.5 7.5 1.5-1.5"/>
            @break

        @case('logout')
            <path d="M9.5 4.5H6a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h3.5"/>
            <path d="M15.5 16.5 20 12l-4.5-4.5"/>
            <path d="M20 12H9.5"/>
            @break

        @case('login-return')
            <path d="M14.5 4.5H18a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-3.5"/>
            <path d="M10.5 16.5 6 12l4.5-4.5"/>
            <path d="M6 12h10.5"/>
            @break

        @case('refresh')
            <path d="M20 12a8 8 0 1 1-2.34-5.66L20 8.5"/>
            <path d="M20 4.5v4h-4"/>
            @break

        @case('swap')
            <path d="M7 7h13l-3-3"/>
            <path d="M17 17H4l3 3"/>
            @break

        {{-- Academic, School & People Icons --}}
        @case('clipboard-check')
            <rect x="8.5" y="3.5" width="7" height="3.25" rx="1.2"/>
            <path d="M8.5 5.25H6.5A2 2 0 0 0 4.5 7.25v11.25a2 2 0 0 0 2 2h11a2 2 0 0 0 2-2V7.25a2 2 0 0 0-2-2h-2"/>
            <path d="m9 13.5 2 2 4.25-4.25"/>
            @break

        @case('mail')
            <rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/>
            <path d="m5 7.5 7 5 7-5"/>
            @break

        @case('mail-check')
            <path d="M20 12.5V8a2.5 2.5 0 0 0-2.5-2.5h-11A2.5 2.5 0 0 0 4 8v8a2.5 2.5 0 0 0 2.5 2.5H13"/>
            <path d="m5 7.5 7 4.75 7-4.75"/>
            <path d="m15.5 17 1.75 1.75L20.5 15.5"/>
            @break

        @case('door')
            <path d="M5 20h14"/>
            <path d="M7 20V5.5A1.5 1.5 0 0 1 8.5 4h7A1.5 1.5 0 0 1 17 5.5V20"/>
            <path d="M14 12h.01"/>
            @break

        @case('classroom')
            <rect x="3.5" y="4.5" width="17" height="12" rx="2"/>
            <path d="M8 20h8"/>
            <path d="M12 16.5V20"/>
            <path d="M7.5 9.5h5"/>
            <path d="M7.5 12.5h3"/>
            @break

        @case('book')
            <path d="M4.5 5.5A2.5 2.5 0 0 1 7 3h12.5v16H7a2.5 2.5 0 0 0-2.5 2"/>
            <path d="M4.5 5.5V19a2 2 0 0 1 2-2h13"/>
            <path d="M9 7.5h6"/>
            @break

        @case('calendar')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/>
            <path d="M8 3.5V6.5"/>
            <path d="M16 3.5V6.5"/>
            <path d="M3.5 9.5h17"/>
            <path d="M8 13.5h2.5"/>
            <path d="M13.5 13.5H16"/>
            <path d="M8 17h2.5"/>
            @break

        @case('calendar-x')
            <rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/>
            <path d="M8 3.5V6.5"/>
            <path d="M16 3.5V6.5"/>
            <path d="M3.5 9.5h17"/>
            <path d="m10 13 4 4"/>
            <path d="m14 13-4 4"/>
            @break

        @case('id-card')
            <rect x="3.5" y="5" width="17" height="14" rx="2.5"/>
            <circle cx="9.25" cy="11" r="2"/>
            <path d="M6.5 15.75c.6-1.35 1.7-2 2.75-2s2.15.65 2.75 2"/>
            <path d="M14.5 10h3"/>
            <path d="M14.5 13.5h3"/>
            @break

        @case('graduation')
            <path d="M3 9.5 12 5l9 4.5-9 4.5-9-4.5Z"/>
            <path d="M6.5 11.5v4.5c0 1.4 2.5 2.5 5.5 2.5s5.5-1.1 5.5-2.5v-4.5"/>
            <path d="M21 9.5v5"/>
            @break

        @case('users')
            <circle cx="9.5" cy="8.5" r="3"/>
            <path d="M3.5 19c.6-2.9 2.9-4.5 6-4.5s5.4 1.6 6 4.5"/>
            <circle cx="16.5" cy="9.5" r="2.25"/>
            <path d="M17.5 14.75c1.8.4 3 1.7 3.5 4.25"/>
            @break

        @case('user')
            <circle cx="12" cy="8.5" r="3.25"/>
            <path d="M5 19.5c.8-3.2 3.4-5 7-5s6.2 1.8 7 5"/>
            @break

        @case('user-plus')
            <circle cx="9.5" cy="8.5" r="3"/>
            <path d="M3.5 19c.6-2.9 2.9-4.5 6-4.5s5.4 1.6 6 4.5"/>
            <path d="M18.5 8.5v5"/>
            <path d="M16 11h5"/>
            @break

        @case('user-gear')
            <circle cx="9.5" cy="8.5" r="3"/>
            <path d="M3.5 19c.6-2.9 2.9-4.5 6-4.5 1.3 0 2.45.3 3.4.85"/>
            <circle cx="17.5" cy="16.5" r="2.25"/>
            <path d="M17.5 13v1.25M17.5 18.75V20M14 16.5h1.25M19.75 16.5H21"/>
            @break

        @case('building')
            <path d="M4.5 20.5V5.5A1.5 1.5 0 0 1 6 4h8a1.5 1.5 0 0 1 1.5 1.5v15"/>
            <path d="M15.5 9.5H19a1.5 1.5 0 0 1 1.5 1.5v9.5"/>
            <path d="M3 20.5h18"/>
            <path d="M8.5 8h2"/>
            <path d="M8.5 12h2"/>
            <path d="M8.5 16h2"/>
            @break

        @case('image')
            <rect x="3.5" y="4.5" width="17" height="15" rx="2.5"/>
            <circle cx="9" cy="9.5" r="1.5"/>
            <path d="m20.5 15.5-4.5-4.5-6.5 6.5"/>
            <path d="m12.5 14.5-2.5-2.5-5.5 5.5"/>
            @break

        @case('sliders')
            <path d="M4 7h6"/>
            <path d="M14 7h6"/>
            <circle cx="12" cy="7" r="2"/>
            <path d="M4 12h11"/>
            <path d="M19 12h1"/>
            <circle cx="17" cy="12" r="2"/>
            <path d="M4 17h3"/>
            <path d="M11 17h9"/>
            <circle cx="9" cy="17" r="2"/>
            @break

        @case('shield-alert')
            <path d="M12 3.5 5 6.5v5.25c0 4.3 2.95 7.45 7 8.75 4.05-1.3 7-4.45 7-8.75V6.5l-7-3Z"/>
            <path d="M12 8.75v4"/>
            <path d="M12 15.75h.01"/>
            @break

        {{-- Status, Form & Action Icons --}}
        @case('lock')
            <rect x="5" y="10.5" width="14" height="9.5" rx="2.25"/>
            <path d="M8.5 10.5V7.5a3.5 3.5 0 0 1 7 0v3"/>
            @break

        @case('eye')
            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z"/>
            <circle cx="12" cy="12" r="2.75"/>
            @break

        @case('eye-off')
            <path d="M3 3l18 18"/>
            <path d="M10.58 10.58a2.75 2.75 0 0 0 3.84 3.84"/>
            <path d="M9.5 6.35A9.7 9.7 0 0 1 12 6c6 0 9.5 6 9.5 6a16.5 16.5 0 0 1-3.15 3.85"/>
            <path d="M6.4 8.2A16.5 16.5 0 0 0 2.5 12s3.5 6 9.5 6a9.6 9.6 0 0 0 3.7-.72"/>
            @break

        @case('capslock')
            <path d="M12 4.5 5.5 11h4v4h5v-4h4L12 4.5Z"/>
            <path d="M9.5 18.5h5"/>
            @break

        @case('check')
            <path d="m5 12.5 4.5 4.5L19 7.5"/>
            @break

        @case('check-all')
            <path d="m3.5 12.5 4 4 8.5-8.5"/>
            <path d="m11.5 16.5 9-9"/>
            @break

        @case('check-circle')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="m8.75 12.25 2.25 2.25 4.5-4.75"/>
            @break

        @case('alert-circle')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="M12 8.25v4.25"/>
            <path d="M12 15.75h.01"/>
            @break

        @case('alert-triangle')
            <path d="M10.3 4.6 3.5 16.5A2 2 0 0 0 5.25 19.5h13.5a2 2 0 0 0 1.75-3L13.7 4.6a2 2 0 0 0-3.4 0Z"/>
            <path d="M12 9.5v4"/>
            <path d="M12 16.5h.01"/>
            @break

        @case('info-circle')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="M12 11.25v4.5"/>
            <path d="M12 8.25h.01"/>
            @break

        @case('x-circle')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="m9.5 9.5 5 5"/>
            <path d="m14.5 9.5-5 5"/>
            @break

        @case('globe')
            <circle cx="12" cy="12" r="8.5"/>
            <path d="M3.5 12h17"/>
            <path d="M12 3.5a13 13 0 0 1 0 17"/>
            <path d="M12 3.5a13 13 0 0 0 0 17"/>
            @break

        @case('printer')
            <path d="M7 8.5V4.5h10v4"/>
            <rect x="4" y="8.5" width="16" height="8" rx="2"/>
            <path d="M7 14.5h10v5H7v-5Z"/>
            @break

        @case('download')
            <path d="M12 4.5v10.5"/>
            <path d="m8 11.5 4 4 4-4"/>
            <path d="M4.5 18.5h15"/>
            @break

        @case('search')
            <circle cx="11" cy="11" r="6.5"/>
            <path d="m20 20-4.2-4.2"/>
            @break

        @case('send')
            <path d="M20.5 3.5 10 14"/>
            <path d="m20.5 3.5-6.5 17-4-6.5-6.5-4 17-6.5Z"/>
            @break

        @case('edit')
            <path d="M15.5 5.5 18.5 8.5"/>
            <path d="M5 19h3.25L19 8.25a2.12 2.12 0 0 0-3-3L5 16v3Z"/>
            @break

        @case('trash')
            <path d="M4.5 6.5h15"/>
            <path d="M9.5 4h5"/>
            <path d="M6.5 6.5 7.5 19a1.5 1.5 0 0 0 1.5 1.5h6a1.5 1.5 0 0 0 1.5-1.5l1-12.5"/>
            <path d="M10.25 10.5v6"/>
            <path d="M13.75 10.5v6"/>
            @break

        @case('phone')
            <path d="M6.5 4.5h3l1.5 4-2 1.5a11.5 11.5 0 0 0 5 5l1.5-2 4 1.5v3a2 2 0 0 1-2 2A14.5 14.5 0 0 1 4.5 6.5a2 2 0 0 1 2-2Z"/>
            @break

        @case('link')
            <path d="M10 14a4.25 4.25 0 0 0 6 0l2.5-2.5a4.25 4.25 0 0 0-6-6L11 7"/>
            <path d="M14 10a4.25 4.25 0 0 0-6 0L5.5 12.5a4.25 4.25 0 0 0 6 6L13 17"/>
            @break

        @case('inbox')
            <path d="M4.5 12.5 6.5 5h11l2 7.5v5a2 2 0 0 1-2 2h-11a2 2 0 0 1-2-2v-5Z"/>
            <path d="M4.5 12.5h4.5l1.25 2h3.5l1.25-2h4.5"/>
            @break

        @case('map-pin')
            <path d="M12 20.5s6.5-5.6 6.5-10.5a6.5 6.5 0 1 0-13 0c0 4.9 6.5 10.5 6.5 10.5Z"/>
            <circle cx="12" cy="10" r="2.25"/>
            @break

        @case('instagram')
            <rect x="4" y="4" width="16" height="16" rx="4.5"/>
            <circle cx="12" cy="12" r="3.5"/>
            <path d="M16.75 7.25h.01"/>
            @break

        @case('tiktok')
            <path d="M14 4v11a3.5 3.5 0 1 1-2.5-3.35"/>
            <path d="M14 4c.8 2.3 2.5 3.8 5 4"/>
            @break

        @case('youtube')
            <rect x="3.5" y="6" width="17" height="12" rx="3.5"/>
            <path d="m10.5 9.5 5 2.5-5 2.5v-5Z"/>
            @break

        @case('walk-out')
            <circle cx="12.5" cy="5.5" r="1.75"/>
            <path d="M9.5 19.5 11.5 14l2.5 2v3.5"/>
            <path d="m8 11 2.5-2.5 3 1.5 2.5 2"/>
            <path d="M18.5 8h2.5m-1.5-1.5L21 8l-1.5 1.5"/>
            @break

        @default
            <circle cx="12" cy="12" r="8"/>
    @endswitch
</svg>
