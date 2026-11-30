<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
    <span style="display:inline-flex;align-items:center;gap:8px;padding:8px 10px;border:1px solid #d7ded9;border-radius:8px;background:#fff">
        <img src="{{ app(\App\Services\FaviconSettings::class)->url('tab_16') }}" width="16" height="16" alt="">
        <strong>Top Halal</strong>
    </span>
    <details>
        <summary style="cursor:pointer">Voir les 6 fichiers</summary>
        <ul style="margin:8px 0 0;padding-left:18px">
            @foreach (\App\Services\FaviconSettings::SLOTS as $slot => $definition)
                <li>{{ $definition['default'] }} — {{ $definition['usage'] }} — {{ $definition['width'] ? $definition['width'].' × '.$definition['height'].' px' : 'ICO multi-résolutions' }}</li>
            @endforeach
        </ul>
    </details>
</div>
