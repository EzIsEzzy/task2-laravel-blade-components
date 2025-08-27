@props(['link', 'sublistName', 'active'])
<li class="menu-item @if($active) active @endif">
    <a href="{{ route($link) }}" class="menu-link">
    <div data-i18n="Without menu">{{ $sublistName }}</div>
    </a>
</li>