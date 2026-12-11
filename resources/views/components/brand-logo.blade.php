@props([
    'variant' => 'light', // 'light' (for white/light backgrounds) or 'dark' (for maroon/red dark backgrounds)
    'size' => 'md',       // 'sm', 'md', 'lg'
    'showTagline' => true,
])

@php
    $iconWidths = [
        'sm' => 36,
        'md' => 44,
        'lg' => 54,
    ];
    $titleSizes = [
        'sm' => '1.05rem',
        'md' => '1.25rem',
        'lg' => '1.5rem',
    ];
    $taglineSizes = [
        'sm' => '0.52rem',
        'md' => '0.58rem',
        'lg' => '0.66rem',
    ];

    $w = $iconWidths[$size] ?? 44;
    $tSize = $titleSizes[$size] ?? '1.25rem';
    $tagSize = $taglineSizes[$size] ?? '0.58rem';

    $isDark = ($variant === 'dark');
    $serverTextColor = $isDark ? '#FFFFFF' : '#1E2024';
    $oneTextColor = $isDark ? '#FFB3C1' : '#C8102E';
    $taglineColor = $isDark ? 'rgba(255, 224, 230, 0.85)' : '#475569';
    $dividerColor = $isDark ? 'rgba(255, 179, 193, 0.45)' : '#C8102E';
@endphp

<div class="d-inline-flex align-items-center gap-2 so-brand-logo-wrap" style="user-select: none;">
    <!-- Cloud Server Icon (Sharp Vector SVG) -->
    @if($isDark)
        <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
             style="background: rgba(255, 255, 255, 0.96); padding: 4px 5px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);">
            <img src="{{ asset('images/server-one-icon.svg') }}" alt="SERVER ONE Logo" style="width: {{ $w }}px; height: auto; display: block;">
        </div>
    @else
        <img src="{{ asset('images/server-one-icon.svg') }}" alt="SERVER ONE Logo" class="flex-shrink-0" style="width: {{ $w }}px; height: auto; display: block;">
    @endif

    <!-- Vertical Divider -->
    <div style="width: 1.5px; height: {{ $showTagline ? '28px' : '20px' }}; background-color: {{ $dividerColor }}; opacity: 0.7; flex-shrink: 0;"></div>

    <!-- Brand Wordmark & Tagline -->
    <div class="d-flex flex-column justify-content-center" style="line-height: 1;">
        <div style="font-size: {{ $tSize }}; font-weight: 800; letter-spacing: -0.4px; font-style: italic; white-space: nowrap;">
            <span style="color: {{ $serverTextColor }};">SERVER</span><span style="color: {{ $oneTextColor }};"> ONE</span>
        </div>
        @if($showTagline)
            <div class="d-flex align-items-center gap-1 mt-1" style="font-size: {{ $tagSize }}; font-weight: 700; letter-spacing: 1.1px; color: {{ $taglineColor }}; white-space: nowrap;">
                <span style="display: inline-block; width: 10px; height: 1.5px; background-color: {{ $dividerColor }};"></span>
                <span>TELEKOMUNIKASI DIGITAL</span>
                <span style="display: inline-block; width: 10px; height: 1.5px; background-color: {{ $dividerColor }};"></span>
            </div>
        @endif
    </div>
</div>
