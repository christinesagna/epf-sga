<x-admission-layout>
    <section class="overflow-hidden rounded-xl bg-epf-purple px-5 py-3 text-white shadow-[0_14px_40px_rgba(38,0,82,0.12)] sm:px-7 sm:py-4">
        <h1 class="text-xl font-bold sm:text-2xl">Bonjour {{ auth()->user()->name }}</h1>
    </section>

    <section class="mt-4 overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm" aria-labelledby="nouvelles-candidatures-title">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-purple-100 px-5 py-5 sm:px-6">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Priorité de l’admission</p>
                <h2 id="nouvelles-candidatures-title" class="mt-1 text-2xl font-bold">Nouvelles candidatures à prendre en charge</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="rounded-full bg-red-50 px-3 py-1 text-sm font-bold text-epf-red">{{ $nouvellesCandidatures }} nouvelle(s)</span>
                <a href="{{ route('admission.candidatures.index', ['statut' => \App\Enums\CandidatureStatut::SOUMISE->value]) }}" class="text-sm font-semibold text-epf-red hover:underline">
                    Voir toutes les nouvelles
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-epf-lavender text-left text-xs font-bold uppercase tracking-wide text-epf-muted">
                    <tr>
                        <th class="px-5 py-3">Candidat</th>
                        <th class="px-5 py-3">Programme et niveau</th>
                        <th class="px-5 py-3">Soumission</th>
                        <th class="px-5 py-3">État</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($nouvellesATraiter as $candidature)
                        <tr class="bg-red-50/30">
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $candidature->candidat->prenom }} {{ $candidature->candidat->nom }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->code_suivi ?: 'Dossier #'.$candidature->id }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm">
                                <p class="font-semibold">{{ $candidature->programme?->nom ?? 'Programme indisponible' }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->programmeNiveau?->niveau?->libelle ?? 'Niveau non renseigné' }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm text-epf-muted">{{ $candidature->submitted_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-epf-red">Nouveau · À prendre en charge</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admission.candidatures.show', $candidature) }}" class="inline-flex rounded-xl bg-epf-purple px-4 py-2 text-sm font-semibold text-white focus:outline-none focus:ring-4 focus:ring-purple-200">
                                    Ouvrir
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-semibold text-epf-purple">Aucune nouvelle candidature</p>
                                <p class="mt-1 text-sm text-epf-muted">Les prochaines candidatures soumises apparaîtront directement ici.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6" aria-labelledby="indicateurs-admission-title">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Situation actuelle</p>
        <h2 id="indicateurs-admission-title" class="mt-1 text-2xl font-bold">Indicateurs des dossiers</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            @foreach ([
                ['valeur' => $candidaturesRecues, 'libelle' => 'Dossiers reçus'],
                ['valeur' => $nouvellesCandidatures, 'libelle' => 'Nouvelles'],
                ['valeur' => $dossiersEnTraitement, 'libelle' => 'En traitement'],
                ['valeur' => $complementsEnAttente, 'libelle' => 'Compléments attendus'],
                ['valeur' => $mesDossiers, 'libelle' => 'Mes dossiers'],
            ] as $indicateur)
                <article class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-epf-muted">{{ $indicateur['libelle'] }}</p>
                    <p class="mt-2 text-3xl font-bold text-epf-purple">{{ $indicateur['valeur'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm" aria-labelledby="dossiers-transmis-title">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-purple-100 px-5 py-5 sm:px-6">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Traitement terminé</p>
                <h2 id="dossiers-transmis-title" class="mt-1 text-2xl font-bold">Dossiers transmis au jury récemment</h2>
            </div>
            <a href="{{ route('admission.candidatures.index') }}" class="text-sm font-semibold text-epf-red hover:underline">Consulter tous les dossiers</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-epf-lavender text-left text-xs font-bold uppercase tracking-wide text-epf-muted">
                    <tr>
                        <th class="px-5 py-3">Candidat</th>
                        <th class="px-5 py-3">Programme</th>
                        <th class="px-5 py-3">Statut actuel</th>
                        <th class="px-5 py-3">Mise à jour</th>
                        <th class="px-5 py-3 text-right">Dossier</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($dossiersTransmisRecents as $candidature)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $candidature->candidat->prenom }} {{ $candidature->candidat->nom }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->code_suivi ?: 'Dossier #'.$candidature->id }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold">{{ $candidature->programme?->nom ?? 'Programme indisponible' }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-purple-100 px-3 py-1 text-xs font-bold text-epf-purple">{{ $candidature->statut->libelle() }}</span>
                            </td>
                            <td class="px-5 py-4 text-sm text-epf-muted">{{ $candidature->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admission.candidatures.show', $candidature) }}" class="inline-flex rounded-xl border border-purple-200 px-4 py-2 text-sm font-semibold text-epf-purple focus:outline-none focus:ring-4 focus:ring-purple-100">
                                    Consulter
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-epf-muted">Aucun dossier n’a encore été transmis au jury.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-admission-layout>
