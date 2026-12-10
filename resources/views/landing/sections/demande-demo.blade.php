{{-- ============================== Demander une démo (formulaire) ============================== --}}
@php
    $envoye = session('demande_demo_ok');
    $engagements = [
        'Présentation sur des données d\'exemple',
        'Adaptée au contexte de votre commune',
        'Sans engagement',
    ];
@endphp
<section class="lp-section lp-section--serre" id="demander-demo" aria-labelledby="demo-cta-titre">
    <div class="lp-container">
        <div class="lp-cta" data-lp-reveal>
            <div class="lp-cta__texte">
                <h2 id="demo-cta-titre">Voyons ensemble ce que {{ $produit }} peut faire pour votre commune.</h2>
                <p>Laissez-nous vos coordonnées&nbsp;: nous vous recontactons pour convenir d'une démonstration.</p>
                <ul class="lp-cta__liste">
                    @foreach ($engagements as $e)
                        <li>@include('landing.partials.icone', ['nom' => 'valide', 'classe' => 'lp-icone lp-icone--s']) {{ $e }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="lp-form-carte">
                @if ($envoye)
                    <div class="lp-form-succes" role="status" tabindex="-1" data-lp-focus>
                        <span class="lp-tuile lp-tuile--vert">@include('landing.partials.icone', ['nom' => 'valide'])</span>
                        <h3>Merci, votre demande est bien reçue&nbsp;!</h3>
                        <p>Nous vous recontactons très vite pour convenir d'un créneau de démonstration.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('demande-demo.store') }}" class="lp-form" novalidate>
                        @csrf

                        {{-- Anti-robot : champ invisible pour les humains + horodatage chiffré de l'affichage --}}
                        <div class="lp-form__piege" aria-hidden="true">
                            <label for="dd-site-web">Site web</label>
                            <input type="text" id="dd-site-web" name="site_web" tabindex="-1" autocomplete="off">
                        </div>
                        <input type="hidden" name="jeton" value="{{ \Illuminate\Support\Facades\Crypt::encryptString((string) now()->timestamp) }}">

                        @if ($errors->any())
                            <p class="lp-form__alerte" role="alert" tabindex="-1" data-lp-focus>
                                Merci de corriger les champs signalés ci-dessous.
                            </p>
                        @endif

                        <div class="lp-form__grille">
                            @foreach ([
                                ['nom', 'Nom et prénom', 'text', 'name', true],
                                ['collectivite', 'Collectivité', 'text', 'organization', true],
                                ['fonction', 'Fonction', 'text', 'organization-title', false],
                                ['telephone', 'Téléphone', 'tel', 'tel', true],
                            ] as [$champ, $libelle, $type, $auto, $requis])
                                <div class="lp-champ @error($champ) lp-champ--erreur @enderror">
                                    <label for="dd-{{ $champ }}">{{ $libelle }}@if ($requis)<span aria-hidden="true"> *</span>@endif</label>
                                    <input type="{{ $type }}" id="dd-{{ $champ }}" name="{{ $champ }}" value="{{ old($champ) }}"
                                           autocomplete="{{ $auto }}" @if ($requis) required aria-required="true" @endif
                                           @error($champ) aria-invalid="true" aria-describedby="dd-{{ $champ }}-erreur" @enderror>
                                    @error($champ)<span class="lp-champ__erreur" id="dd-{{ $champ }}-erreur">{{ $message }}</span>@enderror
                                </div>
                            @endforeach

                            <div class="lp-champ lp-champ--large @error('email') lp-champ--erreur @enderror">
                                <label for="dd-email">E-mail<span aria-hidden="true"> *</span></label>
                                <input type="email" id="dd-email" name="email" value="{{ old('email') }}" autocomplete="email"
                                       required aria-required="true"
                                       @error('email') aria-invalid="true" aria-describedby="dd-email-erreur" @enderror>
                                @error('email')<span class="lp-champ__erreur" id="dd-email-erreur">{{ $message }}</span>@enderror
                            </div>

                            <div class="lp-champ lp-champ--large @error('message') lp-champ--erreur @enderror">
                                <label for="dd-message">Votre besoin <span class="lp-champ__option">(facultatif)</span></label>
                                <textarea id="dd-message" name="message" rows="3" maxlength="2000"
                                          @error('message') aria-invalid="true" aria-describedby="dd-message-erreur" @enderror>{{ old('message') }}</textarea>
                                @error('message')<span class="lp-champ__erreur" id="dd-message-erreur">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="lp-consent @error('consentement') lp-champ--erreur @enderror">
                            <input type="checkbox" id="dd-consentement" name="consentement" value="1" @checked(old('consentement'))
                                   required aria-required="true"
                                   @error('consentement') aria-invalid="true" aria-describedby="dd-consentement-erreur" @enderror>
                            <label for="dd-consentement">
                                J'accepte que mes coordonnées soient utilisées uniquement pour me recontacter au sujet de cette démonstration.
                            </label>
                            @error('consentement')<span class="lp-champ__erreur" id="dd-consentement-erreur">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="lp-btn lp-btn--plein lp-btn--lg lp-form__envoyer">
                            Demander ma démo
                            @include('landing.partials.icone', ['nom' => 'fleche', 'classe' => 'lp-icone lp-icone--s'])
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</section>
