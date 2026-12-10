{{-- Keeps the icon out of the tab's accessible name; add `mirror` for icons that point a direction --}}
<ui-tabs-tab-icon {{ $attributes->class('flex shrink-0 data-mirror:rtl:-scale-x-100') }}>
    {{ $slot }}
</ui-tabs-tab-icon>
