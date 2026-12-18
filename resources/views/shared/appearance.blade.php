@php
$appearanceUser = Auth::user();
$appearanceConfig = ['theme'=>$appearanceUser?->getAttribute('appearance_theme') ?? 'light','wallpaper'=>$appearanceUser?->getAttribute('wallpaper_path') ? asset($appearanceUser->wallpaper_path) : null,'intensity'=>$appearanceUser?->getAttribute('wallpaper_intensity') ?? 100,'blur'=>$appearanceUser?->getAttribute('wallpaper_blur') ?? 0];
@endphp
<script type="application/json" id="kept-appearance-config">@json($appearanceConfig)</script>
<script src="{{ asset('assets/js/kept-appearance.js') }}?v={{ filemtime(public_path('assets/js/kept-appearance.js')) }}"></script>
