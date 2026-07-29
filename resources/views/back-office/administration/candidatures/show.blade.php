<x-administration-layout>
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('administration.candidatures.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-epf-purple hover:text-epf-red">
            <span aria-hidden="true">←</span> Retour aux candidatures
        </a>
        <div class="flex flex-wrap items-center gap-2">
            <span class="rounded-full bg-purple-100 px-4 py-2 text-sm font-bold text-epf-purple">Consultation en lecture seule</span>
            <span class="rounded-full bg-white px-4 py-2 text-sm font-bold text-epf-purple shadow-sm">{{ $candidature->statut->libelle() }}</span>
        </div>
    </div>

    <section class="rounded-3xl bg-epf-purple px-6 py-7 text-white shadow-[0_20px_60px_rgba(38,0,82,0.14)] sm:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.22em] text-red-200">{{ $candidature->code_suivi ?: 'Dossier #'.$candidature->id }}</p>
        <h1 class="mt-2 text-2xl font-bold sm:text-3xl">{{ $candidature->candidat->prenom }} {{ $candidature->candidat->nom }}</h1>
        <div class="mt-3 flex flex-wrap gap-x-5 gap-y-2 text-sm text-purple-100">
            <span>{{ $candidature->programme?->nom ?? 'Programme indisponible' }}</span>
            <span>{{ $candidature->programmeNiveau?->niveau?->libelle ?? 'Niveau non renseigné' }}</span>
            <span>{{ $candidature->documents->count() }} document(s)</span>
        </div>
    </section>

    <section class="mt-6 grid gap-5 xl:grid-cols-2">
        <article class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Candidat</p>
            <h2 class="mt-2 text-xl font-bold">Informations personnelles</h2>
            <dl class="mt-5 grid gap-x-5 gap-y-4 sm:grid-cols-2">
                @foreach ([
                    ['label' => 'Nom', 'valeur' => $candidature->candidat->nom],
                    ['label' => 'Prénom', 'valeur' => $candidature->candidat->prenom],
                    ['label' => 'Email', 'valeur' => $candidature->candidat->email],
                    ['label' => 'Téléphone', 'valeur' => $candidature->candidat->telephone],
                    ['label' => 'Date de naissance', 'valeur' => $candidature->candidat->date_naissance?->format('d/m/Y')],
                    ['label' => 'Pays', 'valeur' => $candidature->candidat->pays],
                    ['label' => 'Sexe', 'valeur' => $candidature->candidat->sexe],
                    ['label' => 'Adresse', 'valeur' => $candidature->candidat->adresse],
                ] as $information)
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-epf-muted">{{ $information['label'] }}</dt><dd class="mt-1 break-words text-sm font-semibold">{{ $information['valeur'] ?: 'Non renseigné' }}</dd></div>
                @endforeach
            </dl>
        </article>

        <article class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
            <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Formation</p>
            <h2 class="mt-2 text-xl font-bold">Parcours demandé</h2>
            <dl class="mt-5 grid gap-x-5 gap-y-4 sm:grid-cols-2">
                @foreach ([
                    ['label' => 'Programme', 'valeur' => $candidature->programme?->nom],
                    ['label' => 'Niveau', 'valeur' => $candidature->programmeNiveau?->niveau?->libelle],
                    ['label' => 'Dernière formation', 'valeur' => $candidature->derniere_formation],
                    ['label' => 'Établissement', 'valeur' => $candidature->etablissement_provenance],
                    ['label' => 'Soumission', 'valeur' => $candidature->submitted_at?->format('d/m/Y à H:i')],
                    ['label' => 'Agent d’admission', 'valeur' => $candidature->agentAdmission?->name ?? 'Non attribué'],
                    ['label' => 'Prise en charge', 'valeur' => $candidature->pris_en_charge_at?->format('d/m/Y à H:i')],
                ] as $information)
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-epf-muted">{{ $information['label'] }}</dt><dd class="mt-1 break-words text-sm font-semibold">{{ $information['valeur'] ?: 'Non renseigné' }}</dd></div>
                @endforeach
            </dl>
            @if ($candidature->motivation)
                <div class="mt-5 border-t border-purple-100 pt-5"><p class="text-xs font-bold uppercase tracking-wide text-epf-muted">Motivation</p><p class="mt-2 whitespace-pre-line text-sm leading-6">{{ $candidature->motivation }}</p></div>
            @endif
        </article>
    </section>

    <section class="mt-6 rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div><p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Pièces justificatives</p><h2 class="mt-2 text-xl font-bold">Documents transmis</h2></div>
            <p class="text-sm text-epf-muted">{{ $candidature->documents->count() }} document(s)</p>
        </div>
        <div class="mt-5 overflow-x-auto rounded-xl border border-purple-100">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-epf-lavender text-left text-xs font-bold uppercase tracking-wide text-epf-muted"><tr><th class="px-4 py-3">Document</th><th class="px-4 py-3">Fichier</th><th class="px-4 py-3">Validation</th><th class="px-4 py-3 text-right">Consultation</th></tr></thead>
                <tbody class="divide-y divide-purple-100">
                    @forelse ($candidature->documents as $document)
                        <tr>
                            <td class="px-4 py-4 font-semibold">{{ $document->typeDocument->libelle }}</td>
                            <td class="px-4 py-4 text-sm text-epf-muted">{{ $document->original_name }} · {{ number_format($document->size / 1024, 1, ',', ' ') }} Ko</td>
                            <td class="px-4 py-4"><span class="inline-flex rounded-full bg-purple-100 px-3 py-1 text-xs font-bold text-epf-purple">{{ $document->statut_validation?->libelle() ?? 'Non contrôlé' }}</span>@if ($document->commentaire_validation)<p class="mt-2 max-w-sm text-xs text-epf-muted">{{ $document->commentaire_validation }}</p>@endif</td>
                            <td class="px-4 py-4 text-right"><a href="{{ route('administration.candidature-documents.show', $document) }}" target="_blank" rel="noopener" class="inline-flex rounded-xl border border-purple-200 px-4 py-2 text-sm font-semibold text-epf-purple">Ouvrir</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-8 text-center text-epf-muted">Aucun document transmis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="mt-6 rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Traçabilité</p>
                <h2 class="mt-2 text-xl font-bold">Historique du dossier</h2>
            </div>
            <span class="rounded-full bg-epf-lavender px-3 py-1 text-xs font-bold text-epf-purple">
                {{ $candidature->historiques->count() }} {{ $candidature->historiques->count() > 1 ? 'actions enregistrées' : 'action enregistrée' }}
            </span>
        </div>

        <div class="mt-6">
            @forelse ($candidature->historiques as $historique)
                <article class="relative pb-6 pl-12 last:pb-0">
                    @unless ($loop->last)
                        <span class="absolute left-[1.125rem] top-9 h-[calc(100%-1.5rem)] w-px bg-purple-200" aria-hidden="true"></span>
                    @endunless

                    <span class="absolute left-0 top-0 flex size-9 items-center justify-center rounded-full bg-epf-purple text-white ring-4 ring-purple-100" aria-hidden="true">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    </span>

                    <div class="rounded-2xl border border-purple-100 bg-epf-lavender p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <p class="font-bold text-epf-purple">
                                    @if (($historique->metadata['action'] ?? null) === 'reorientation')
                                        Réorientation du dossier
                                    @else
                                        {{ \App\Enums\CandidatureStatut::tryFrom($historique->nouveau_statut)?->libelle() ?? $historique->nouveau_statut }}
                                    @endif
                                </p>

                                @if (($historique->metadata['action'] ?? null) === 'reorientation')
                                    <p class="mt-2 text-sm font-semibold">
                                        {{ $programmesHistorique->get($historique->metadata['ancien_programme_id'] ?? null, 'Programme précédent') }}
                                        <span class="mx-1 text-epf-red" aria-hidden="true">→</span>
                                        {{ $programmesHistorique->get($historique->metadata['nouveau_programme_id'] ?? null, 'Nouveau programme') }}
                                    </p>
                                @elseif ($historique->ancien_statut)
                                    <p class="mt-2 text-sm text-epf-muted">
                                        {{ \App\Enums\CandidatureStatut::tryFrom($historique->ancien_statut)?->libelle() ?? $historique->ancien_statut }}
                                        <span class="mx-1 text-epf-red" aria-hidden="true">→</span>
                                        {{ \App\Enums\CandidatureStatut::tryFrom($historique->nouveau_statut)?->libelle() ?? $historique->nouveau_statut }}
                                    </p>
                                @endif
                            </div>

                            <time class="shrink-0 text-xs font-semibold text-epf-muted" datetime="{{ $historique->created_at->toIso8601String() }}">
                                {{ $historique->created_at->format('d/m/Y à H:i') }}
                            </time>
                        </div>

                        @if ($historique->commentaire)
                            <p class="mt-3 border-l-2 border-purple-200 pl-3 text-sm leading-6 text-epf-muted">{{ $historique->commentaire }}</p>
                        @endif

                        <div class="mt-4 flex items-center gap-2 border-t border-purple-100 pt-3 text-xs text-epf-muted">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4" />
                                <path d="M4 21a8 8 0 0 1 16 0" />
                            </svg>
                            <span>Action réalisée par <strong class="text-epf-purple">{{ $acteursHistorique->get($historique->acteur_id, ucfirst($historique->acteur_type)) }}</strong></span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-purple-200 bg-epf-lavender px-5 py-8 text-center">
                    <p class="font-semibold text-epf-purple">Aucun événement enregistré</p>
                    <p class="mt-1 text-sm text-epf-muted">Les changements de statut et les actions importantes apparaîtront ici.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-administration-layout>
