<x-app-layout :title="'Demande ' . $demande->numero">

    <x-page-header :titre="'Demande de démo ' . $demande->numero"
        :sous-titre="'Reçue le ' . $demande->created_at?->format('d/m/Y à H:i')" />

    <div class="mb-3">
        <a href="{{ route('administration.demandes-demo.index') }}" class="btn btn-falcon-default btn-sm">
            <span class="fas fa-arrow-left me-1"></span>Retour à la liste
        </a>
    </div>

    <div class="row g-3">
        {{-- ===== Prospect ===== --}}
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="mb-0"><span class="fas fa-user-tie me-2 text-primary"></span>Prospect</h5>
                    <span class="badge bg-{{ $demande->statutCouleur() }}">{{ $demande->statutLibelle() }}</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-600">Nom et prénom</dt>
                        <dd class="col-sm-8">{{ $demande->nom }}</dd>

                        <dt class="col-sm-4 text-600">Collectivité</dt>
                        <dd class="col-sm-8">{{ $demande->collectivite }}</dd>

                        <dt class="col-sm-4 text-600">Fonction</dt>
                        <dd class="col-sm-8">{{ $demande->fonction ?? '—' }}</dd>

                        <dt class="col-sm-4 text-600">Téléphone</dt>
                        <dd class="col-sm-8">
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $demande->telephone) }}">{{ $demande->telephone }}</a>
                        </dd>

                        <dt class="col-sm-4 text-600">E-mail</dt>
                        <dd class="col-sm-8">
                            <a href="mailto:{{ $demande->email }}?subject={{ rawurlencode('Votre demande de démo ' . config('landing.nom_produit')) }}">{{ $demande->email }}</a>
                        </dd>

                        <dt class="col-sm-4 text-600">Besoin exprimé</dt>
                        <dd class="col-sm-8" style="white-space: pre-line">{{ $demande->message ?: '—' }}</dd>

                        <dt class="col-sm-4 text-600">Consentement</dt>
                        <dd class="col-sm-8 mb-0">
                            @if ($demande->consentement)
                                <span class="fas fa-check text-success me-1"></span>Donné le {{ $demande->consenti_le?->format('d/m/Y à H:i') }}
                            @else
                                —
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- ===== Suivi commercial ===== --}}
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0"><span class="fas fa-tasks me-2 text-primary"></span>Suivi</h5>
                </div>
                <div class="card-body">
                    @can('DEMANDE_DEMO_TRAITER')
                        <form method="POST" action="{{ route('administration.demandes-demo.update', $demande) }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut</label>
                                <select id="statut" name="statut" class="form-select @error('statut') is-invalid @enderror">
                                    @foreach ($statuts as $code => $libelle)
                                        <option value="{{ $code }}" @selected(old('statut', $demande->statut) === $code)>{{ $libelle }}</option>
                                    @endforeach
                                </select>
                                @error('statut') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="mb-3">
                                <label for="note_interne" class="form-label">Note interne</label>
                                <textarea id="note_interne" name="note_interne" rows="6"
                                          class="form-control @error('note_interne') is-invalid @enderror"
                                          placeholder="Appels passés, date de démo convenue, suites à donner…">{{ old('note_interne', $demande->note_interne) }}</textarea>
                                @error('note_interne') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Visible uniquement par l'équipe, jamais par le prospect.</div>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">
                                <span class="fas fa-save me-1"></span>Enregistrer le suivi
                            </button>
                        </form>
                    @else
                        <p class="mb-2"><span class="text-600">Note interne :</span></p>
                        <p class="mb-0" style="white-space: pre-line">{{ $demande->note_interne ?: '—' }}</p>
                    @endcan

                    @if ($demande->modifiePar)
                        <p class="text-500 fs-10 mt-3 mb-0">
                            Dernière mise à jour par {{ $demande->modifiePar->name }}
                            le {{ $demande->updated_at?->format('d/m/Y à H:i') }}.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
