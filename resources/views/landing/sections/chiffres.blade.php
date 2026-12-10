{{-- ============================== Bandeau de chiffres (données réelles) ============================== --}}
@php
    $items = array_filter([
        ['n' => $chiffres['modules'] ?? null,     'l1' => 'Modules',      'l2' => 'métier'],
        ['n' => $chiffres['communes'] ?? null,    'l1' => 'Communes',     'l2' => 'référencées'],
        ['n' => $chiffres['permissions'] ?? null, 'l1' => 'Permissions',  'l2' => 'par action'],
        ['n' => $chiffres['roles'] ?? null,       'l1' => "Profils",      'l2' => "d'agents"],
    ], fn ($i) => ! empty($i['n']));
@endphp
@if (count($items))
    <section class="lp-chiffres" aria-label="Chiffres clés">
        <div class="lp-container">
            <ul class="lp-chiffres__liste">
                @foreach ($items as $i)
                    <li class="lp-chiffres__item" data-lp-reveal style="--lp-delai: {{ $loop->index * 0.08 }}s">
                        <span class="lp-chiffres__n" data-lp-compteur="{{ $i['n'] }}">{{ number_format($i['n'], 0, ',', ' ') }}</span>
                        <span class="lp-chiffres__l">{{ $i['l1'] }}<br>{{ $i['l2'] }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
