{{-- ============================== FAQ ============================== --}}
@php
    $questions = [
        ['q' => "Faut-il installer un logiciel sur les postes de la mairie ?",
         'r' => "Non. L'application s'utilise depuis un simple navigateur web, sur ordinateur comme sur tablette. Il n'y a rien à installer poste par poste."],
        ['q' => "Nos données sont-elles en sécurité ?",
         'r' => "Chaque agent se connecte avec son propre compte et n'accède qu'aux actions autorisées par son rôle. Les opérations sensibles sont tracées dans une piste d'audit, et les mots de passe sont chiffrés."],
        ['q' => "Peut-on l'adapter aux taxes et barèmes de notre commune ?",
         'r' => "Oui. Natures de taxe, barèmes par tranche de chiffre d'affaires, taxe foncière par zone et périodicités se paramètrent sans développement."],
        ['q' => "Les montants sont-ils fiables ?",
         'r' => "Les montants sont stockés et calculés en précision décimale, jamais en nombres approximatifs : pas d'écart d'arrondi entre l'émission, le règlement et la quittance."],
        ['q' => "Peut-on gérer plusieurs collectivités ?",
         'r' => "L'application fonctionne aujourd'hui pour une collectivité, et son architecture est prête pour en gérer plusieurs : chaque donnée est rattachée à sa collectivité."],
        ['q' => "Comment se passe une démonstration ?",
         'r' => "Vous remplissez le formulaire de demande de démo : nous convenons d'un créneau et vous présentons l'application sur des données d'exemple, adaptées au contexte de votre commune."],
    ];
@endphp
<section class="lp-section" id="faq" aria-labelledby="faq-titre">
    <div class="lp-container lp-faq">
        <div class="lp-faq__intro" data-lp-reveal>
            <h2 id="faq-titre" class="lp-titre-l">
                Une question sur {{ $produit }}&nbsp;?
                <svg class="lp-trait lp-trait--orange" viewBox="0 0 40 30" aria-hidden="true"><path d="M6 22 2 10M16 16 18 2M26 20l10-10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
            </h2>
            <p>Voici les réponses aux questions que nous posent le plus souvent les maires et les services financiers.</p>
            <a href="#demander-demo" class="lp-btn lp-btn--plein">Poser ma question</a>
        </div>

        <div class="lp-faq__liste" data-lp-reveal style="--lp-delai:.1s">
            @foreach ($questions as $item)
                <details class="lp-faq__item" @if ($loop->first) open @endif>
                    <summary>
                        <span>{{ $item['q'] }}</span>
                        @include('landing.partials.icone', ['nom' => 'plus', 'classe' => 'lp-icone lp-faq__signe'])
                    </summary>
                    <p>{{ $item['r'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
