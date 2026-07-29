<?php

namespace App\Http\Controllers\BackOffice\Jury;

use App\Enums\CandidatureStatut;
use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        Gate::authorize('viewAnyJury', Candidature::class);

        $comptesParStatut = Candidature::query()
            ->whereIn('statut', CandidatureStatut::valeursVisiblesParJury())
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $nombre = fn (CandidatureStatut $statut): int => (int) $comptesParStatut->get($statut->value, 0);
        $aEtudier = $nombre(CandidatureStatut::TRANSMISE_AU_JURY);
        $complementsEnAttente = $nombre(CandidatureStatut::COMPLEMENT_JURY);
        $decisionsRendues = $nombre(CandidatureStatut::ADMISE)
            + $nombre(CandidatureStatut::REFUSEE);

        return view('back-office.jury.dashboard', [
            'totalDossiers' => $aEtudier + $complementsEnAttente + $decisionsRendues,
            'aEtudier' => $aEtudier,
            'complementsEnAttente' => $complementsEnAttente,
            'decisionsRendues' => $decisionsRendues,
            'dossiersATraiter' => Candidature::query()
                ->where('statut', CandidatureStatut::TRANSMISE_AU_JURY)
                ->with(['candidat', 'programme', 'programmeNiveau.niveau'])
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
            'dossiersTraitesRecents' => Candidature::query()
                ->whereIn('statut', [
                    CandidatureStatut::ADMISE,
                    CandidatureStatut::REFUSEE,
                ])
                ->with(['candidat', 'programme'])
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
