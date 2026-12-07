@props([
    'code' => '500',
    'frame' => '#2F7D4E',
    'dial' => '#2F7D4E',
    'bands' => [],
    'icon' => null,
    'alt' => null,
])

@php
    // Glyph pixel 3x5 untuk angka pada layar terminal.
    $glyphs = [
        '0' => [[0, 0, 14, 4], [0, 18, 14, 4], [0, 0, 4, 22], [10, 0, 4, 22]],
        '1' => [[2, 3, 4, 4], [6, 0, 4, 22], [1, 18, 13, 4]],
        '2' => [[0, 0, 14, 4], [10, 0, 4, 12], [0, 9, 14, 4], [0, 9, 4, 13], [0, 18, 14, 4]],
        '3' => [[0, 0, 14, 4], [2, 9, 12, 4], [0, 18, 14, 4], [10, 0, 4, 22]],
        '4' => [[0, 0, 4, 12], [10, 0, 4, 22], [0, 9, 14, 4]],
        '5' => [[0, 0, 14, 4], [0, 0, 4, 12], [0, 9, 14, 4], [10, 9, 4, 13], [0, 18, 14, 4]],
        '6' => [[0, 0, 14, 4], [0, 0, 4, 22], [0, 9, 14, 4], [10, 9, 4, 13], [0, 18, 14, 4]],
        '7' => [[0, 0, 14, 4], [10, 0, 4, 22]],
        '8' => [[0, 0, 14, 4], [0, 9, 14, 4], [0, 18, 14, 4], [0, 0, 4, 22], [10, 0, 4, 22]],
        '9' => [[0, 0, 14, 4], [0, 0, 4, 12], [10, 0, 4, 22], [0, 9, 14, 4], [0, 18, 14, 4]],
    ];

    // Geometri pita warna layar, disesuaikan dengan jumlah warna yang diminta.
    $bandSets = [
        3 => [
            [160, 164, 198, 146, 206, 218, 166, 236],
            [198, 146, 238, 127, 246, 199, 206, 218],
            [238, 127, 278, 107, 286, 179, 246, 199],
        ],
        4 => [
            [160, 164, 190, 149, 198, 221, 166, 236],
            [190, 149, 220, 135, 228, 207, 198, 221],
            [220, 135, 250, 121, 258, 193, 228, 207],
            [250, 121, 278, 107, 286, 179, 258, 193],
        ],
        5 => [
            [160, 164, 184, 152, 192, 224, 166, 236],
            [184, 152, 207, 141, 215, 213, 192, 224],
            [207, 141, 230, 130, 238, 202, 215, 213],
            [230, 130, 253, 119, 261, 191, 238, 202],
            [253, 119, 278, 107, 286, 179, 261, 191],
        ],
    ];

    $bands = array_values((array) $bands);
    $bands = $bands === [] ? ['#52B788', '#D9B65A', '#E07A5F', '#1B3B2B', '#52B788'] : $bands;
    $bandPoints = $bandSets[count($bands)] ?? $bandSets[5];
    $label = $alt ?: 'Ilustrasi terminal bank sampah menampilkan kode '.$code;
@endphp

<svg {{ $attributes->merge([
    'class' => 'select-none',
    'viewBox' => '0 0 360 300',
    'fill' => 'none',
    'xmlns' => 'http://www.w3.org/2000/svg',
    'role' => 'img',
    'aria-label' => $label,
]) }}>
    <polygon points="48,225 142,272 308,195 212,150" fill="#123A2A"/>

    <polygon points="62,118 148,158 148,246 62,202" fill="#F6EFE2" stroke="#16271E" stroke-width="3.5" stroke-linejoin="round"/>
    <polygon points="62,118 206,56 286,92 148,158" fill="#FAF5EC" stroke="#16271E" stroke-width="3.5" stroke-linejoin="round"/>
    <polygon points="144,92 184,75 194,80 154,97" fill="#16271E"/>

    <polygon points="148,158 286,92 296,184 156,250" fill="{{ $frame }}" stroke="#16271E" stroke-width="3.5" stroke-linejoin="round"/>
    <polygon points="162,166 274,112 282,176 168,232" fill="#16271E" stroke="#16271E" stroke-width="2.5" stroke-linejoin="round"/>

    <g clip-path="url(#error-screen-clip)">
        <defs>
            <clipPath id="error-screen-clip">
                <polygon points="162,166 274,112 282,176 168,232"/>
            </clipPath>
        </defs>

        @foreach ($bandPoints as $index => $points)
            <polygon points="{{ implode(',', $points) }}" fill="{{ $bands[$index] ?? '#1B3B2B' }}"/>
        @endforeach

        <polygon points="166,204 280,148 284,180 168,236" fill="#12261C"/>
    </g>

    @if ($icon === 'lock')
        <g transform="matrix(0.89, -0.43, 0.12, 0.99, 207, 152)" stroke="#16271E" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="0" y="9" width="18" height="13" rx="2.5" fill="#FAF5EC"/>
            <path d="M4 9V5.5a5 5 0 0 1 10 0V9" fill="none"/>
            <circle cx="9" cy="15.5" r="1.3" fill="#16271E" stroke="none"/>
        </g>
    @elseif ($icon === 'clock')
        <g transform="matrix(0.89, -0.43, 0.12, 0.99, 207, 151)" stroke="#16271E" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="11" r="9.5" fill="#FAF5EC"/>
            <path d="M9 6v5l3.5 2"/>
        </g>
    @endif

    <g transform="matrix(0.89, -0.43, 0.12, 0.99, 178, 198)" fill="#FFFFFF">
        @foreach (str_split((string) $code) as $index => $digit)
            @foreach ($glyphs[$digit] ?? [] as [$x, $y, $width, $height])
                <rect x="{{ $index * 24 + $x }}" y="{{ $y }}" width="{{ $width }}" height="{{ $height }}"/>
            @endforeach
        @endforeach
    </g>

    <ellipse cx="95" cy="154" rx="13" ry="17" transform="rotate(-18 95 154)" fill="{{ $dial }}" stroke="#16271E" stroke-width="3"/>
    <ellipse cx="98" cy="153" rx="9.5" ry="13" transform="rotate(-18 98 153)" fill="#FFFFFF" stroke="#16271E" stroke-width="2.5"/>
    <line x1="98" y1="153" x2="103" y2="145" stroke="#16271E" stroke-width="2.5" stroke-linecap="round"/>

    <g stroke="#16271E" stroke-width="3" stroke-linecap="round">
        <line x1="80" y1="184" x2="128" y2="206"/>
        <line x1="80" y1="192" x2="128" y2="214"/>
        <line x1="80" y1="200" x2="128" y2="222"/>
    </g>
</svg>
