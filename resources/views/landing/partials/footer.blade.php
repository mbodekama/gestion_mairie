{{-- Pied de page bleu de la page commerciale --}}
@php
    $email = config('landing.contact_email');
    $whatsapp = config('landing.contact_whatsapp');
@endphp
<footer class="lp-footer">
    <div class="lp-container">
        <div class="lp-footer__grille">
            <div class="lp-footer__marque">
                @include('landing.partials.logo', ['clair' => true])
                <p>{{ config('landing.accroche') }}</p>
            </div>

            <div>
                <h2 class="lp-footer__titre">Produit</h2>
                <ul class="lp-footer__liens">
                    <li><a href="#fonctionnalites">Fonctionnalités</a></li>
                    <li><a href="#modules">Modules</a></li>
                    <li><a href="#demo">Démo vidéo</a></li>
                </ul>
            </div>

            <div>
                <h2 class="lp-footer__titre">Ressources</h2>
                <ul class="lp-footer__liens">
                    <li><a href="#developpeur">Le développeur</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="{{ route('login') }}">Espace agent</a></li>
                </ul>
            </div>

            <div>
                <h2 class="lp-footer__titre">Contact</h2>
                <ul class="lp-footer__liens">
                    <li><a href="#demander-demo">Demander une démo</a></li>
                    @if ($email)
                        <li><a href="mailto:{{ $email }}">{{ $email }}</a></li>
                    @endif
                    @if ($whatsapp)
                        <li><a href="https://wa.me/{{ preg_replace('/\D/', '', $whatsapp) }}" rel="noopener" target="_blank">WhatsApp</a></li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="lp-footer__bas">
            <p>&copy; {{ now()->year }} {{ config('landing.nom_produit') }}. Tous droits réservés.</p>
            <p>Conçu en Côte d'Ivoire</p>
        </div>
    </div>
</footer>
