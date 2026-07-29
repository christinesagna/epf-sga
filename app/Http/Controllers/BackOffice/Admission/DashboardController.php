<?php

namespace App\Http\Controllers\BackOffice\Admission;

use App\Enums\CandidatureStatut;
use App\Http\Controllers\Controller;
use App\Models\Candidature;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        Gate::authorize('viewAny', Candidature::class);

        $comptesParStatut = Candidature::query()
            ->where('statut', '!=', CandidatureStatut::BROUILLON)
            ->selectRaw('statut, COUNT(*) as total')
            ->groupBy('statut')
            ->pluck('total', 'statut');

        $nombre = fn (CandidatureStatut $statut): int => (int) $comptesParStatut->get($statut->value, 0);
        $candidaturesRecues = (int) $comptesParStatut->sum();
        $nouvellesCandidatures = $nombre(CandidatureStatut::SOUMISE);

        return view('back-office.admission.dashboard', [
            'candidaturesRecues' => $candidaturesRecues,
            'nouvellesCandidatures' => $nouvellesCandidatures,
            'dossiersEnTraitement' => $nombre(CandidatureStatut::EN_TRAITEMENT_ADMISSION),
            'complementsEnAttente' => $nombre(CandidatureStatut::COMPLEMENT_ADMISSION),
            'mesDossiers' => Candidature::query()
                ->where('agent_admission_id', auth()->id())
                ->count(),
            'nouvellesATraiter' => Candidature::query()
                ->where('statut', CandidatureStatut::SOUMISE)
                ->with(['candidat', 'programme', 'programmeNiveau.niveau'])
                ->orderByDesc('submitted_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
            'dossiersTransmisRecents' => Candidature::query()
                ->whereIn('statut', CandidatureStatut::valeursVisiblesParJury())
                ->with(['candidat', 'programme'])
                ->orderByDesc('updated_at')
                ->orderByDesc('id')
                ->limit(5)
                ->get(),
        ]);
    }
}
