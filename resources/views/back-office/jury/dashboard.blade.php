<x-jury-layout>
    <section class="overflow-hidden rounded-xl bg-epf-purple px-5 py-3 text-white shadow-[0_14px_40px_rgba(38,0,82,0.12)] sm:px-7 sm:py-4">
        <h1 class="text-xl font-bold sm:text-2xl">Bonjour {{ auth()->user()->name }}</h1>
    </section>

    <section class="mt-4 overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm" aria-labelledby="dossiers-a-traiter-title">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-purple-100 px-5 py-5 sm:px-6">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Priorité du jury</p>
                <h2 id="dossiers-a-traiter-title" class="mt-1 text-2xl font-bold">Nouveaux dossiers à étudier</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="rounded-full bg-red-50 px-3 py-1 text-sm font-bold text-epf-red">{{ $aEtudier }} à traiter</span>
                <a href="{{ route('jury.candidatures.index', ['statut' => \App\Enums\CandidatureStatut::TRANSMISE_AU_JURY->value]) }}" class="text-sm font-semibold text-epf-red hover:underline">
                    Voir tous les nouveaux dossiers
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-epf-lavender text-left text-xs font-bold uppercase tracking-wide text-epf-muted">
                    <tr>
                        <th class="px-5 py-3">Candidat</th>
                        <th class="px-5 py-3">Programme et niveau</th>
                        <th class="px-5 py-3">Transmission</th>
                        <th class="px-5 py-3">État</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($dossiersATraiter as $candidature)
                        <tr class="bg-red-50/30">
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $candidature->candidat->prenom }} {{ $candidature->candidat->nom }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->code_suivi ?: 'Dossier #'.$candidature->id }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm">
                                <p class="font-semibold">{{ $candidature->programme?->nom ?? 'Programme indisponible' }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->programmeNiveau?->niveau?->libelle ?? 'Niveau non renseigné' }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm text-epf-muted">{{ $candidature->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-epf-red">Nouveau · À étudier</span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('jury.candidatures.show', $candidature) }}" class="inline-flex rounded-xl bg-epf-purple px-4 py-2 text-sm font-semibold text-white focus:outline-none focus:ring-4 focus:ring-purple-200">
                                    Étudier
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center">
                                <p class="font-semibold text-epf-purple">Aucun nouveau dossier à étudier</p>
                                <p class="mt-1 text-sm text-epf-muted">Les prochains dossiers transmis par l’admission apparaîtront directement ici.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6" aria-labelledby="indicateurs-jury-title">
        <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Situation actuelle</p>
        <h2 id="indicateurs-jury-title" class="mt-1 text-2xl font-bold">Indicateurs du jury</h2>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['valeur' => $totalDossiers, 'libelle' => 'Dossiers du jury'],
                ['valeur' => $aEtudier, 'libelle' => 'À étudier'],
                ['valeur' => $complementsEnAttente, 'libelle' => 'Compléments attendus'],
                ['valeur' => $decisionsRendues, 'libelle' => 'Décisions rendues'],
            ] as $indicateur)
                <article class="rounded-2xl border border-purple-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-epf-muted">{{ $indicateur['libelle'] }}</p>
                    <p class="mt-2 text-3xl font-bold text-epf-purple">{{ $indicateur['valeur'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-6 overflow-hidden rounded-2xl border border-purple-100 bg-white shadow-sm" aria-labelledby="dossiers-traites-title">
        <div class="flex flex-wrap items-end justify-between gap-4 border-b border-purple-100 px-5 py-5 sm:px-6">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Suivi des décisions</p>
                <h2 id="dossiers-traites-title" class="mt-1 text-2xl font-bold">Dossiers traités récemment</h2>
            </div>
            <a href="{{ route('jury.candidatures.index') }}" class="text-sm font-semibold text-epf-red hover:underline">Consulter tous les dossiers</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-epf-lavender text-left text-xs font-bold uppercase tracking-wide text-epf-muted">
                    <tr>
                        <th class="px-5 py-3">Candidat</th>
                        <th class="px-5 py-3">Programme</th>
                        <th class="px-5 py-3">Décision</th>
                        <th class="px-5 py-3">Traitement</th>
                        <th class="px-5 py-3 text-right">Dossier</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($dossiersTraitesRecents as $candidature)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold">{{ $candidature->candidat->prenom }} {{ $candidature->candidat->nom }}</p>
                                <p class="mt-1 text-xs text-epf-muted">{{ $candidature->code_suivi ?: 'Dossier #'.$candidature->id }}</p>
                            </td>
                            <td class="px-5 py-4 text-sm font-semibold">{{ $candidature->programme?->nom ?? 'Programme indisponible' }}</td>
                            <td class="px-5 py-4">
                                <span @class([
                                    'inline-flex rounded-full px-3 py-1 text-xs font-bold',
                                    'bg-green-100 text-green-800' => $candidature->statut === \App\Enums\CandidatureStatut::ADMISE,
                                    'bg-red-100 text-red-800' => $candidature->statut === \App\Enums\CandidatureStatut::REFUSEE,
                                ])>{{ $candidature->statut->libelle() }}</span>
                            </td>
                            <td class="px-5 py-4 text-sm text-epf-muted">{{ $candidature->updated_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('jury.candidatures.show', $candidature) }}" class="inline-flex rounded-xl border border-purple-200 px-4 py-2 text-sm font-semibold text-epf-purple focus:outline-none focus:ring-4 focus:ring-purple-100">
                                    Consulter
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-epf-muted">Aucune décision n’a encore été rendue.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-jury-layout>
