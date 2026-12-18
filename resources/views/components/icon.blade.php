@props(['name'])
<svg {{ $attributes->merge(['class' => 'size-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
@case('logo')<path d="M13 2 4 14h7l-1 8 9-12h-7z"/>@break
@case('dashboard')<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>@break
@case('list')<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>@break
@case('chart')<path d="M3 3v16a2 2 0 0 0 2 2h16"/><path d="M18 17V9M13 17V5M8 17v-3"/>@break
@case('target')<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>@break
@case('clock')<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>@break
@case('settings')<path d="M21 4h-7M10 4H3M21 12h-9M8 12H3M21 20h-5M12 20H3M14 2v4M8 10v4M16 18v4"/>@break
@case('plus')<path d="M5 12h14M12 5v14"/>@break
@case('up')<path d="m22 7-8.5 8.5-5-5L2 17"/><path d="M16 7h6v6"/>@break
@case('down')<path d="m22 17-8.5-8.5-5 5L2 7"/><path d="M16 17h6v-6"/>@break
@case('receipt')<path d="M4 2v20l3-2 3 2 3-2 3 2 3-2V2l-3 2-3-2-3 2-3-2z"/><path d="M8 8h8M8 12h8"/>@break
@case('logout')<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>@break
@case('pencil')<path d="M12 20h9"/><path d="M16.4 3.6a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>@break
@case('trash')<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>@break
@case('calendar')<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>@break
@case('check')<path d="M20 6 9 17l-5-5"/>@break
@case('menu')<path d="M4 6h16M4 12h16M4 18h16"/>@break
@endswitch
</svg>
