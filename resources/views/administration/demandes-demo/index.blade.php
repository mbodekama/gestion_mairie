<x-app-layout :title="__('Demandes de démo')">

    <x-page-header titre="Demandes de démo"
        sous-titre="Prospects ayant demandé une démonstration depuis la page commerciale." />

    {{-- ===== Compteurs par statut ===== --}}
    <div class="row g-3 mb-3">
        @foreach ($statuts as $code => $libelle)
            <div class="col-6 col-md-3">
                <div class="card h-100">
                    <div class="card-body py-3">
                        <h6 class="text-600 mb-1">{{ $libelle }}</h6>
                        <p class="fs-5 fw-bold mb-0 text-{{ \App\Models\DemandeDemo::couleurStatut($code) }}">{{ $compteurs[$code] ?? 0 }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ===== Card Filtres ===== --}}
    <x-filtre.card :action="route('administration.demandes-demo.filtre')" :reset="route('administration.demandes-demo.index')"
        titre="Filtrer les demandes selon vos critères">
        <x-filtre.input name="recherche" label="Recherche" placeholder="Nom, collectivité, e-mail, numéro…" />
        <x-filtre.select name="statut" label="Statut">
            @foreach ($statuts as $code => $libelle)
                <option value="{{ $code }}" @selected(request('statut') === $code)>{{ $libelle }}</option>
            @endforeach
        </x-filtre.select>
        <x-filtre.date name="date_du" label="Reçue du" />
        <x-filtre.date name="date_au" label="Reçue au" />
    </x-filtre.card>

    {{-- ===== Card Tableau ===== --}}
    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="mb-0">
                <span class="fas fa-handshake me-2 text-primary"></span>
                Liste des demandes
                <span class="badge bg-secondary ms-2">{{ $demandes->total() }}</span>
            </h5>
            <button type="submit" form="formFiltres" formaction="{{ route('administration.demandes-demo.export') }}"
                    class="btn btn-success btn-sm" title="Exporter les données filtrées en Excel">
                <span class="fas fa-file-excel me-1"></span>Exporter Excel
            </button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover table-striped mb-0 fs-9">
                    <thead class="table-light">
                        <tr>
                            <x-datatable.th-tri colonne="numero" label="Numéro"
                                :sort-actuel="$sortActuel" :dir-actuelle="$dirActuelle" />
                            <x-datatable.th-tri colonne="created_at" label="Reçue le"
                                :sort-actuel="$sortActuel" :dir-actuelle="$dirActuelle" />
                            <x-datatable.th-tri colonne="nom" label="Contact"
                                :sort-actuel="$sortActuel" :dir-actuelle="$dirActuelle" />
                            <x-datatable.th-tri colonne="collectivite" label="Collectivité"
                                :sort-actuel="$sortActuel" :dir-actuelle="$dirActuelle" />
                            <th>Téléphone</th>
                            <th>E-mail</th>
                            <x-datatable.th-tri colonne="statut" label="Statut" class="text-center"
                                :sort-actuel="$sortActuel" :dir-actuelle="$dirActuelle" />
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($demandes as $demande)
                            <tr>
                                <td class="text-nowrap fw-semi-bold">{{ $demande->numero ?? '—' }}</td>
                                <td class="text-nowrap">{{ $demande->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    {{ $demande->nom }}
                                    @if ($demande->fonction)
                                        <div class="text-500">{{ $demande->fonction }}</div>
                                    @endif
                                </td>
                                <td>{{ $demande->collectivite }}</td>
                                <td class="text-nowrap"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $demande->telephone) }}">{{ $demande->telephone }}</a></td>
                                <td><a href="mailto:{{ $demande->email }}">{{ $demande->email }}</a></td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $demande->statutCouleur() }}">{{ $demande->statutLibelle() }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('administration.demandes-demo.show', $demande) }}"
                                       class="btn btn-sm btn-outline-info" title="Voir la demande">
                                        <span class="fas fa-eye"></span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <span class="fas fa-inbox fa-2x d-block mb-2"></span>
                                    Aucune demande de démo pour ces critères.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($demandes->hasPages())
            <div class="card-footer d-flex justify-content-between align-items-center">
                <small class="text-muted">
                    Affichage de {{ $demandes->firstItem() }} à {{ $demandes->lastItem() }}
                    sur {{ $demandes->total() }} demande(s)
                </small>
                {{ $demandes->links() }}
            </div>
        @endif
    </div>

</x-app-layout>
