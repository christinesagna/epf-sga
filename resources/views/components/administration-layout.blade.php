<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Administration — EPF Africa</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-epf-lavender font-sans text-epf-purple antialiased">
        <div class="min-h-screen lg:grid lg:grid-cols-[18rem_1fr]">
            <aside class="hidden border-r border-purple-100 bg-epf-purple-dark text-white lg:flex lg:min-h-screen lg:flex-col">
                <a href="{{ route('administration.dashboard') }}" class="flex items-center gap-3 border-b border-white/10 px-6 py-6 focus:outline-none focus:ring-4 focus:ring-inset focus:ring-white/20">
                    <x-application-logo class="h-14 w-14 rounded-xl bg-white object-contain p-1" />
                    <div>
                        <p class="text-lg font-bold">Administration</p>
                        <p class="text-xs text-purple-200">EPF Africa</p>
                    </div>
                </a>

                <nav class="flex-1 space-y-2 px-4 py-6" aria-label="Navigation de l'administration">
                    <a href="{{ route('administration.dashboard') }}" @if (request()->routeIs('administration.dashboard')) aria-current="page" @endif @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 font-semibold focus:outline-none focus:ring-4 focus:ring-white/20',
                        'bg-white text-epf-purple shadow-sm' => request()->routeIs('administration.dashboard'),
                        'text-purple-100 hover:bg-white/10' => ! request()->routeIs('administration.dashboard'),
                    ])>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-lg',
                            'bg-purple-100 text-epf-purple' => request()->routeIs('administration.dashboard'),
                            'bg-white/10 text-white' => ! request()->routeIs('administration.dashboard'),
                        ]) aria-hidden="true">
                            <svg data-navigation-icon="dashboard" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            </svg>
                        </span>
                        Tableau de bord
                    </a>

                    <a href="{{ route('administration.utilisateurs.index') }}" @if (request()->routeIs('administration.utilisateurs.*')) aria-current="page" @endif @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 font-semibold focus:outline-none focus:ring-4 focus:ring-white/20',
                        'bg-white text-epf-purple shadow-sm' => request()->routeIs('administration.utilisateurs.*'),
                        'text-purple-100 hover:bg-white/10' => ! request()->routeIs('administration.utilisateurs.*'),
                    ])>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-lg',
                            'bg-purple-100 text-epf-purple' => request()->routeIs('administration.utilisateurs.*'),
                            'bg-white/10 text-white' => ! request()->routeIs('administration.utilisateurs.*'),
                        ]) aria-hidden="true">
                            <svg data-navigation-icon="utilisateurs" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </span>
                        Utilisateurs
                    </a>

                    <a href="{{ route('administration.programmes.index') }}" @if (request()->routeIs('administration.programmes.*') || request()->routeIs('administration.programme-niveaux.update')) aria-current="page" @endif @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 font-semibold focus:outline-none focus:ring-4 focus:ring-white/20',
                        'bg-white text-epf-purple shadow-sm' => request()->routeIs('administration.programmes.*') || request()->routeIs('administration.programme-niveaux.update'),
                        'text-purple-100 hover:bg-white/10' => ! request()->routeIs('administration.programmes.*') && ! request()->routeIs('administration.programme-niveaux.update'),
                    ])>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-lg',
                            'bg-purple-100 text-epf-purple' => request()->routeIs('administration.programmes.*') || request()->routeIs('administration.programme-niveaux.update'),
                            'bg-white/10 text-white' => ! request()->routeIs('administration.programmes.*') && ! request()->routeIs('administration.programme-niveaux.update'),
                        ]) aria-hidden="true">
                            <svg data-navigation-icon="programmes" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 5.5A2.5 2.5 0 0 1 5.5 3H11v17H5.5A2.5 2.5 0 0 0 3 22V5.5Z" />
                                <path d="M21 5.5A2.5 2.5 0 0 0 18.5 3H13v17h5.5A2.5 2.5 0 0 1 21 22V5.5Z" />
                            </svg>
                        </span>
                        Programmes
                    </a>

                    <a href="{{ route('administration.documents.index') }}" @if (request()->routeIs('administration.documents.*') || request()->routeIs('administration.programme-niveaux.documents.*')) aria-current="page" @endif @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 font-semibold focus:outline-none focus:ring-4 focus:ring-white/20',
                        'bg-white text-epf-purple shadow-sm' => request()->routeIs('administration.documents.*') || request()->routeIs('administration.programme-niveaux.documents.*'),
                        'text-purple-100 hover:bg-white/10' => ! request()->routeIs('administration.documents.*') && ! request()->routeIs('administration.programme-niveaux.documents.*'),
                    ])>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-lg',
                            'bg-purple-100 text-epf-purple' => request()->routeIs('administration.documents.*') || request()->routeIs('administration.programme-niveaux.documents.*'),
                            'bg-white/10 text-white' => ! request()->routeIs('administration.documents.*') && ! request()->routeIs('administration.programme-niveaux.documents.*'),
                        ]) aria-hidden="true">
                            <svg data-navigation-icon="documents" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                                <path d="M14 2v6h6" />
                                <path d="M8 13h8M8 17h8" />
                            </svg>
                        </span>
                        Documents
                    </a>

                    <a href="{{ route('administration.candidatures.index') }}" @if (request()->routeIs('administration.candidatures.*') || request()->routeIs('administration.candidature-documents.*')) aria-current="page" @endif @class([
                        'flex items-center gap-3 rounded-xl px-4 py-3 font-semibold focus:outline-none focus:ring-4 focus:ring-white/20',
                        'bg-white text-epf-purple shadow-sm' => request()->routeIs('administration.candidatures.*') || request()->routeIs('administration.candidature-documents.*'),
                        'text-purple-100 hover:bg-white/10' => ! request()->routeIs('administration.candidatures.*') && ! request()->routeIs('administration.candidature-documents.*'),
                    ])>
                        <span @class([
                            'flex size-8 items-center justify-center rounded-lg',
                            'bg-purple-100 text-epf-purple' => request()->routeIs('administration.candidatures.*') || request()->routeIs('administration.candidature-documents.*'),
                            'bg-white/10 text-white' => ! request()->routeIs('administration.candidatures.*') && ! request()->routeIs('administration.candidature-documents.*'),
                        ]) aria-hidden="true">
                            <svg data-navigation-icon="candidatures" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 7a2 2 0 0 1 2-2h4l2 2h6a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </span>
                        Candidatures
                    </a>
                </nav>

                <div class="border-t border-white/10 px-6 py-5 text-sm">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="mt-1 text-xs text-purple-200">{{ auth()->user()->role->libelle() }}</p>
                </div>
            </aside>

            <div class="min-w-0">
                <header class="border-b border-purple-100 bg-white">
                    <div class="flex items-center justify-between gap-4 px-5 py-4 sm:px-8 lg:px-10">
                        <div class="flex items-center gap-3 lg:hidden">
                            <x-application-logo class="h-12 w-12 rounded-lg object-contain" />
                            <div>
                                <p class="font-bold">Administration</p>
                                <p class="text-xs text-epf-muted">EPF Africa</p>
                            </div>
                        </div>

                        <div class="hidden lg:block">
                            <p class="text-sm font-semibold text-epf-purple">Espace sécurisé</p>
                            <p class="text-xs text-epf-muted">Pilotage du back-office</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-xl border border-purple-200 px-4 py-2 text-sm font-semibold text-epf-purple transition hover:border-epf-red hover:text-epf-red focus:outline-none focus:ring-4 focus:ring-purple-100">
                                Déconnexion
                            </button>
                        </form>
                    </div>

                    <details class="border-t border-purple-100 lg:hidden">
                        <summary class="cursor-pointer px-5 py-3 text-sm font-semibold focus:outline-none focus:ring-4 focus:ring-inset focus:ring-purple-100">
                            Ouvrir la navigation
                        </summary>
                        <nav class="grid gap-2 border-t border-purple-100 bg-epf-lavender p-4" aria-label="Navigation mobile de l'administration">
                            <a href="{{ route('administration.dashboard') }}" @class([
                                'rounded-xl px-4 py-3 font-semibold',
                                'bg-epf-purple text-white' => request()->routeIs('administration.dashboard'),
                                'border border-purple-100 bg-white text-epf-purple' => ! request()->routeIs('administration.dashboard'),
                            ])>Tableau de bord</a>
                            <a href="{{ route('administration.utilisateurs.index') }}" @class([
                                'rounded-xl px-4 py-3 font-semibold',
                                'bg-epf-purple text-white' => request()->routeIs('administration.utilisateurs.*'),
                                'border border-purple-100 bg-white text-epf-purple' => ! request()->routeIs('administration.utilisateurs.*'),
                            ])>Utilisateurs</a>
                            <a href="{{ route('administration.programmes.index') }}" @class([
                                'rounded-xl px-4 py-3 font-semibold',
                                'bg-epf-purple text-white' => request()->routeIs('administration.programmes.*') || request()->routeIs('administration.programme-niveaux.update'),
                                'border border-purple-100 bg-white text-epf-purple' => ! request()->routeIs('administration.programmes.*') && ! request()->routeIs('administration.programme-niveaux.update'),
                            ])>Programmes</a>
                            <a href="{{ route('administration.documents.index') }}" @class([
                                'rounded-xl px-4 py-3 font-semibold',
                                'bg-epf-purple text-white' => request()->routeIs('administration.documents.*') || request()->routeIs('administration.programme-niveaux.documents.*'),
                                'border border-purple-100 bg-white text-epf-purple' => ! request()->routeIs('administration.documents.*') && ! request()->routeIs('administration.programme-niveaux.documents.*'),
                            ])>Documents</a>
                            <a href="{{ route('administration.candidatures.index') }}" @class([
                                'rounded-xl px-4 py-3 font-semibold',
                                'bg-epf-purple text-white' => request()->routeIs('administration.candidatures.*') || request()->routeIs('administration.candidature-documents.*'),
                                'border border-purple-100 bg-white text-epf-purple' => ! request()->routeIs('administration.candidatures.*') && ! request()->routeIs('administration.candidature-documents.*'),
                            ])>Candidatures</a>
                        </nav>
                    </details>
                </header>

                <main class="px-5 py-8 sm:px-8 sm:py-10 lg:px-10 lg:py-12">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
