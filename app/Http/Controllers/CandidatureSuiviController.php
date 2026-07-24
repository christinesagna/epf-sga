<?php

namespace App\Http\Controllers;

use App\Enums\CandidatureStatut;
use App\Models\Candidature;
use Illuminate\View\View;

class CandidatureSuiviController extends Controller
{
    public function __invoke(string $candidature, string $token): View
    {
        $candidatureModel = Candidature::query()->find($candidature);

        if (! $candidatureModel || ! hash_equals((string) $candidatureModel->edit_token, $token)) {
            $candidatureModel = Candidature::query()
                ->where('edit_token', $token)
                ->firstOrFail();
        }

        abort_unless(
            hash_equals((string) $candidatureModel->edit_token, $token),
            404,
        );

        $candidatureModel->load([
            'candidat',
            'programme',
            'programmeOrigine',
            'programmeNiveau.niveau',
            'historiques' => fn ($query) => $query->latest(),
        ]);

        return view('candidatures.suivi', [
            'candidature' => $candidatureModel,
            'token' => $token,
            'estReorientee' => $candidatureModel->programme_origine_id !== null
                && $candidatureModel->statut === CandidatureStatut::TRANSMISE_AU_JURY,
            'complementAttendu' => in_array($candidatureModel->statut, [
                CandidatureStatut::COMPLEMENT_ADMISSION,
                CandidatureStatut::COMPLEMENT_JURY,
            ], true),
        ]);
    }
}
