{{-- ============================== Démo vidéo + frise « vibe coding » ============================== --}}
@php
    $realisation = config('landing.realisation');
    $video = is_file(public_path('assets/landing/video/demo.mp4')) ? asset('assets/landing/video/demo.mp4') : null;
    $poster = $landing->image('demo-poster.webp');
    $illustration = $landing->image('dev-agents-ia.png');
@endphp
<section class="lp-section lp-section--teinte" id="demo" aria-labelledby="demo-titre">
    <div class="lp-container">
        <div class="lp-entete" data-lp-reveal>
            <h2 id="demo-titre" class="lp-titre-l">Construit à la vitesse de l'IA, avec la rigueur d'un architecte.</h2>
            <p>Une application métier complète, conçue avec des agents IA pilotés par des conventions strictes&nbsp;: c'est ça, le <strong>vibe coding</strong> maîtrisé.</p>
        </div>

        <div class="lp-video" data-lp-reveal>
            @if ($video)
                <video controls preload="none" playsinline @if ($poster) poster="{{ $poster }}" @endif>
                    <source src="{{ $video }}" type="video/mp4">
                </video>
            @else
                <div class="lp-video__attente">
                    @if ($poster)
                        <img src="{{ $poster }}" alt="Aperçu du tableau de bord de {{ $produit }}" loading="lazy">
                    @endif
                    <span class="lp-video__badge">Vidéo de démonstration bientôt disponible</span>
                </div>
            @endif
        </div>

        <div class="lp-vibe">
            <div class="lp-vibe__chiffres" data-lp-reveal>
                @if ($illustration)
                    <img src="{{ $illustration }}" alt="" class="lp-vibe__illu" width="480" height="480" loading="lazy">
                @endif
                <ul>
                    @foreach ($realisation['chiffres'] as $c)
                        <li><strong>{{ $c['valeur'] }}</strong><span>{{ $c['libelle'] }}</span></li>
                    @endforeach
                </ul>
            </div>

            <ol class="lp-frise" data-lp-reveal style="--lp-delai:.1s">
                @foreach ($realisation['jalons'] as $j)
                    <li class="lp-frise__jalon">
                        <span class="lp-frise__date">{{ $j['date'] }}</span>
                        <div>
                            <h3>{{ $j['titre'] }}</h3>
                            <p>{{ $j['desc'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>
