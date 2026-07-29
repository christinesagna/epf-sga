<x-administration-layout>
    <section class="overflow-hidden rounded-xl bg-epf-purple px-5 py-3 text-white shadow-[0_14px_40px_rgba(38,0,82,0.12)] sm:px-7 sm:py-4">
        <h1 class="text-xl font-bold sm:text-2xl">Bonjour {{ auth()->user()->name }}</h1>
    </section>

    <section class="mt-4" aria-labelledby="candidatures-title">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Activité des dossiers</p>
                <h2 id="candidatures-title" class="mt-2 text-2xl font-bold">Suivi des candidatures</h2>
            </div>
            <p class="text-sm text-epf-muted">Les brouillons ne sont pas comptabilisés</p>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ([
                ['valeur' => $indicateursCandidatures['total'], 'libelle' => 'Dossiers soumis', 'detail' => 'Toutes les candidatures entrées dans le workflow', 'couleur' => 'purple'],
                ['valeur' => $indicateursCandidatures['nouvelles'], 'libelle' => 'Nouvelles candidatures', 'detail' => 'En attente de prise en charge par l’admission', 'couleur' => 'red'],
                ['valeur' => $indicateursCandidatures['admission'], 'libelle' => 'En traitement admission', 'detail' => 'Dossiers actuellement étudiés par l’admission', 'couleur' => 'purple'],
                [
                    'valeur' => $indicateursCandidatures['complements'],
                    'libelle' => 'Compléments demandés',
                    'detail' => "Admission : {$indicateursCandidatures['complements_admission']} · Jury : {$indicateursCandidatures['complements_jury']}",
                    'couleur' => 'red',
                ],
                ['valeur' => $indicateursCandidatures['jury'], 'libelle' => 'Transmises au jury', 'detail' => 'Dossiers disponibles pour la délibération', 'couleur' => 'purple'],
                [
                    'valeur' => $indicateursCandidatures['decisions'],
                    'libelle' => 'Décisions rendues',
                    'detail' => "Admises : {$indicateursCandidatures['admises']} · Refusées : {$indicateursCandidatures['refusees']}",
                    'couleur' => 'red',
                ],
            ] as $indicateur)
                <article class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-epf-muted">{{ $indicateur['libelle'] }}</p>
                            <p class="mt-2 text-4xl font-bold text-epf-purple">{{ $indicateur['valeur'] }}</p>
                        </div>
                        <span @class([
                            'size-3 rounded-full',
                            'bg-epf-purple' => $indicateur['couleur'] === 'purple',
                            'bg-epf-red' => $indicateur['couleur'] === 'red',
                        ])></span>
                    </div>
                    <p class="mt-4 text-sm leading-6 text-epf-muted">{{ $indicateur['detail'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="mt-10" aria-labelledby="configuration-title">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.16em] text-epf-red">Paramétrage</p>
                <h2 id="configuration-title" class="mt-2 text-2xl font-bold">Configuration du back-office</h2>
            </div>
            <p class="text-sm text-epf-muted">Données actualisées à l’ouverture de la page</p>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ([
                ['valeur' => $utilisateursInternes, 'libelle' => 'Comptes internes', 'detail' => 'Tous les rôles du back-office', 'couleur' => 'purple'],
                ['valeur' => $utilisateursActifs, 'libelle' => 'Comptes actifs', 'detail' => 'Connexion actuellement autorisée', 'couleur' => 'red'],
                ['valeur' => $invitationsEnAttente, 'libelle' => 'Invitations en attente', 'detail' => 'Comptes qui doivent définir leur mot de passe', 'couleur' => 'purple'],
                ['valeur' => $programmesActifs, 'libelle' => 'Programmes actifs', 'detail' => 'Programmes actuellement disponibles', 'couleur' => 'red'],
                ['valeur' => $niveauxConfigures, 'libelle' => 'Niveaux configurés', 'detail' => 'Niveaux de formation du catalogue', 'couleur' => 'purple'],
                ['valeur' => $typesDocumentsActifs, 'libelle' => 'Types de documents', 'detail' => 'Documents actifs configurés', 'couleur' => 'red'],
            ] as $indicateur)
                <article class="rounded-2xl border border-purple-100 bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-epf-muted">{{ $indicateur['libelle'] }}</p>
                            <p class="mt-2 text-3xl font-bold text-epf-purple">{{ $indicateur['valeur'] }}</p>
                        </div>
                        <span @class([
                            'size-3 rounded-full',
                            'bg-epf-purple' => $indicateur['couleur'] === 'purple',
                            'bg-epf-red' => $indicateur['couleur'] === 'red',
                        ])></span>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-epf-muted">{{ $indicateur['detail'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

</x-administration-layout>
