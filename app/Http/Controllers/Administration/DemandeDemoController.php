<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\FiltreDataForm\DemandeDemoFiltreForm;
use App\Http\Requests\TraiterDemandeDemoRequest;
use App\Models\DemandeDemo;
use App\Services\DemandeDemoService;
use App\Services\ExcelExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Backoffice : suivi des demandes de démo déposées sur la page commerciale.
 */
class DemandeDemoController extends Controller implements HasMiddleware
{
    /**
     * Autorisation par action (spatie). Réf. catalogue : RolePermissionSeeder.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:DEMANDE_DEMO_CONSULTER', only: ['index', 'show', 'export']),
            new Middleware('can:DEMANDE_DEMO_TRAITER', only: ['update']),
        ];
    }

    private const COLONNES_TRI = ['numero', 'nom', 'collectivite', 'statut', 'created_at'];

    public function index(Request $request): View
    {
        $sortActuel  = in_array($request->query('sort'), self::COLONNES_TRI, true)
                       ? $request->query('sort') : 'created_at';
        $dirActuelle = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        $filtre = DemandeDemoFiltreForm::fromRequest($request);

        $demandes = $filtre->appliquer(DemandeDemo::query())
            ->orderBy($sortActuel, $dirActuelle)
            ->paginate(20)
            ->withQueryString();

        $compteurs = DemandeDemo::query()
            ->selectRaw('statut, count(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $statuts = DemandeDemo::libellesStatuts();

        return view('administration.demandes-demo.index', compact(
            'demandes', 'filtre', 'sortActuel', 'dirActuelle', 'compteurs', 'statuts',
        ));
    }

    public function show(DemandeDemo $demandeDemo): View
    {
        $demandeDemo->load('modifiePar');

        return view('administration.demandes-demo.show', [
            'demande' => $demandeDemo,
            'statuts' => DemandeDemo::libellesStatuts(),
        ]);
    }

    public function update(TraiterDemandeDemoRequest $request, DemandeDemo $demandeDemo, DemandeDemoService $service): RedirectResponse
    {
        $service->traiter($demandeDemo, $request->validated());

        return redirect()
            ->route('administration.demandes-demo.show', $demandeDemo)
            ->with('success', "Le suivi de la demande {$demandeDemo->numero} a été mis à jour.");
    }

    public function export(Request $request, ExcelExportService $excel): BinaryFileResponse
    {
        $filtre = DemandeDemoFiltreForm::fromRequest($request);

        return $excel->telecharger('demandes_demo', function (Writer $writer) use ($filtre): void {
            $writer->addRow(Row::fromValues([
                'Numéro', 'Reçue le', 'Nom', 'Collectivité', 'Fonction', 'Téléphone', 'E-mail',
                'Message', 'Statut', 'Note interne',
            ], (new Style())->setFontBold()));

            $filtre->appliquer(DemandeDemo::query())
                ->orderBy('created_at', 'desc')
                ->chunk(500, function ($liste) use ($writer): void {
                    foreach ($liste as $d) {
                        $writer->addRow(Row::fromValues([
                            $d->numero ?? '',
                            $d->created_at?->format('d/m/Y H:i') ?? '',
                            $d->nom,
                            $d->collectivite,
                            $d->fonction ?? '',
                            $d->telephone,
                            $d->email,
                            $d->message ?? '',
                            $d->statutLibelle(),
                            $d->note_interne ?? '',
                        ]));
                    }
                });
        });
    }
}
