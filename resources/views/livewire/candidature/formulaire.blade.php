<div class="livewire-root" style="width:100%;">

    {{-- ============================ ÉCRAN DE SUCCÈS ============================ --}}
    @if ($submitted)
        <div style="background:#fff; border:1px solid #bbf7d0; border-radius:24px; padding:32px; max-width:48rem; margin:0 auto; text-align:center; box-shadow:0 20px 50px rgba(15,23,42,0.06);">
            <div style="margin:0 auto; display:flex; align-items:center; justify-content:center; height:80px; width:80px; border-radius:50%; background:#d1fae5; color:#047857; box-shadow:inset 0 2px 4px rgba(0,0,0,0.06);">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:40px; width:40px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m4.5 12.75 6 6 9-13.5" />
                </svg>
            </div>
            <h3 style="margin-top:24px; font-size:1.5rem; font-weight:600; color:#0f172a;">Candidature enregistrée avec succès</h3>
            <p style="margin-top:12px; color:#475569; line-height:1.7;">Votre dossier a bien été soumis.</p>
            @if ($emailSent)
                <p style="margin-top:8px; font-size:0.875rem; color:#64748b;">Un e-mail contenant votre lien personnel de suivi vient de vous être envoyé.</p>
            @else
                <p style="margin-top:8px; border-radius:12px; background:#fff7ed; padding:12px; font-size:0.875rem; color:#9a3412;">
                    Votre candidature est enregistrée, mais l’e-mail de suivi n’a pas pu être envoyé. Contactez le service d’admission.
                </p>
            @endif
            <div style="margin-top:32px;">
                <button type="button" wire:click="startNewApplication"
                        style="display:inline-flex; align-items:center; justify-content:center; border-radius:16px; background:#0f172a; color:#fff; padding:12px 24px; font-size:0.875rem; font-weight:600; border:none; cursor:pointer; transition:background 0.2s ease;"
                        onmouseover="this.style.background='#1e293b'" onmouseout="this.style.background='#0f172a'">
                    Déposer une autre candidature
                </button>
            </div>
        </div>

    {{-- ============================ FORMULAIRE ============================ --}}
    @else
        <div class="application-grid">

            {{-- ===== COLONNE PRINCIPALE ===== --}}
            <div class="application-main">

                {{-- Titre --}}
                <div class="application-header">
                    <span class="application-badge">Nouvelle candidature</span>
                    <h2 class="application-title">{{ $stepsMeta[$step - 1]['label'] }}</h2>
                    <p class="application-subtitle">Veuillez renseigner vos informations pour soumettre votre candidature.</p>
                </div>

                {{-- Stepper 4 étapes --}}
                <div class="application-stepper">
                    <div class="application-bubbles">
                        @foreach ($stepsMeta as $stepMeta)
                            @php
                                $isCompleted = $step > $stepMeta['number'];
                                $isActive    = $step === $stepMeta['number'];
                            @endphp
                            <div class="application-bubble {{ $isActive ? 'is-active' : '' }} {{ $isCompleted ? 'is-completed' : '' }}">
                                <div class="bubble">
                                    @if ($isCompleted)
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:18px; width:18px; color:#fff;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4.5 12.75 6 6 9-13.5" />
                                        </svg>
                                    @else
                                        {{ $stepMeta['number'] }}
                                    @endif
                                </div>
                                <div class="label">{{ $stepMeta['label'] }}</div>
                            </div>
                        @endforeach
                    </div>

                    <div class="application-stepper-info">
                        <div class="application-stepper-progress">
                            <span class="application-stepper-progress-fill" style="width: {{ $progressPercent }}%;"></span>
                        </div>
                        <div class="application-stepper-meta">
                            
                            <span class="application-stepper-status">{{ $progressPercent }}% complété</span>
                        </div>
                    </div>
                </div>

                <form wire:submit.prevent="save" onsubmit="window.itiSync && window.itiSync()" class="application-stepper" style="background:#fff; border-radius:24px; border:1px solid #e2e8f0; padding:32px; box-shadow:0 20px 50px rgba(15,23,42,0.06);">

                    {{-- ============================ ÉTAPE 1 ============================ --}}
                    @if ($step === 1)
                        <div style="display:grid; gap:24px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Nom <span style="color:#e11d48;">*</span></label>
                                <div style="position:relative;">
                                    <span style="pointer-events:none; position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#94a3b8;">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:20px; width:20px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.935 17.935 0 0 1 12 21.75a17.935 17.935 0 0 1-7.5-1.632Z"/></svg>
                                    </span>
                                    <input id="nom" type="text" wire:model.live="nom" placeholder="Votre nom"
                                           style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('nom') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding-left:48px; padding-right:16px; color:#0f172a; outline:none; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                </div>
                                @error('nom') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Prénom <span style="color:#e11d48;">*</span></label>
                                <div style="position:relative;">
                                    <span style="pointer-events:none; position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#94a3b8;">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:20px; width:20px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.118a7.5 7.5 0 0 1 15 0A17.935 17.935 0 0 1 12 21.75a17.935 17.935 0 0 1-7.5-1.632Z"/></svg>
                                    </span>
                                    <input id="prenom" type="text" wire:model.live="prenom" placeholder="Votre prénom"
                                           style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('prenom') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding-left:48px; padding-right:16px; color:#0f172a; outline:none; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                </div>
                                @error('prenom') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Numéro de téléphone <span style="color:#e11d48;">*</span></label>
                                <div style="position:relative;">
                                    
                                    <div wire:ignore>
                                        <input id="phone-intl" type="tel" placeholder="+221 77 000 00 00"
                                               style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('telephone') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding-left:48px; padding-right:16px; color:#0f172a; outline:none; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                    </div>
                                    <input id="telephone" type="hidden" wire:model="telephone">
                                </div>
                                @error('telephone') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Adresse e-mail <span style="color:#e11d48;">*</span></label>
                                <div style="position:relative;">
                                    <span style="pointer-events:none; position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#94a3b8;">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:20px; width:20px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21.75 7.5v9A2.25 2.25 0 0 1 19.5 18.75h-15A2.25 2.25 0 0 1 2.25 16.5v-9m19.5 0A2.25 2.25 0 0 0 19.5 5.25h-15A2.25 2.25 0 0 0 2.25 7.5m19.5 0-8.69 5.213a2.25 2.25 0 0 1-2.12 0L2.25 7.5"/></svg>
                                    </span>
                                    <input id="email" type="email" wire:model.live="email" placeholder="prenom.nom@email.com"
                                           style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('email') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding-left:48px; padding-right:16px; color:#0f172a; outline:none; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                                </div>
                                @error('email') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            

                            

                            
                        </div>
                    @endif

                    {{-- ============================ ÉTAPE 2 ============================ --}}
                    @if ($step === 2)
                        <div style="display:grid; gap:24px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Dernier diplôme obtenu <span style="color:#e11d48;">*</span></label>
                                <select id="dernier_diplome" wire:model.live="dernier_diplome"
                                        style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('dernier_diplome') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding:0 16px; color:#0f172a; outline:none; appearance:none;">
                                    <option value="">Sélectionner</option>
                                    <option value="bac">Bac</option>
                                    <option value="bac+1">Bac+1</option>
                                    <option value="bac+2">Bac+2</option>
                                    <option value="bac+3">Bac+3</option>
                                    <option value="bac+4">Bac+4</option>
                                    <option value="bac+5">Bac+5</option>
                                </select>
                                @error('dernier_diplome') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Série du Baccalauréat</label>
                                <select id="serie_baccalaureat" wire:model.live="serie_baccalaureat"
                                        style="height:48px; width:100%; border-radius:16px; border:1px solid #e2e8f0; background:#fff; padding:0 16px; color:#0f172a; outline:none; appearance:none;">
                                    <option value="">Sélectionner une série</option>
                                    <option value="S">Série scientifique et technique</option>
                                    <option value="L">Série littéraire</option>
                                    <option value="G">Série Gestion</option>
                                </select>
                                @error('serie_baccalaureat') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- ============================ ÉTAPE 3 ============================ --}}
                    @if ($step === 3)
                        <div style="display:grid; gap:24px; grid-template-columns:repeat(auto-fit,minmax(260px,1fr));">
                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Formation visée <span style="color:#e11d48;">*</span></label>
                                <select id="programme_id" wire:model.live="programme_id" {{ blank($serie_baccalaureat) ? 'disabled' : '' }}
                                        style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('programme_id') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding:0 16px; color:#0f172a; outline:none; appearance:none; {{ blank($serie_baccalaureat) ? 'cursor:not-allowed; background:#f8fafc;' : '' }}">
                                    <option value="">{{ blank($serie_baccalaureat) ? "Choisir d'abord une série à l'étape 2" : 'Sélectionner une formation' }}</option>
                                    @foreach ($availableProgrammes as $group)
                                        <optgroup label="{{ $group['label'] }}">
                                            @foreach ($group['options'] as $programme)
                                                <option value="{{ $programme['id'] }}">{{ $programme['nom'] }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('programme_id') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label style="display:block; margin-bottom:8px; font-size:0.875rem; font-weight:600; color:#334155;">Niveau demandé <span style="color:#e11d48;">*</span></label>
                                <select id="programme_niveau_id" wire:model.live="programme_niveau_id" {{ $selectedProgramme ? '' : 'disabled' }}
                                        style="height:48px; width:100%; border-radius:16px; border:1px solid {{ $errors->has('programme_niveau_id') ? '#fb7185' : '#e2e8f0' }}; background:#fff; padding:0 16px; color:#0f172a; outline:none; appearance:none; {{ $selectedProgramme ? '' : 'cursor:not-allowed; background:#f8fafc;' }}">
                                    <option value="">{{ $selectedProgramme ? 'Sélectionner un niveau' : "Choisir d'abord une formation" }}</option>
                                    @foreach (($selectedProgramme['niveaux'] ?? []) as $niveau)
                                        <option value="{{ $niveau['id'] }}">{{ $niveau['libelle'] }}</option>
                                    @endforeach
                                </select>
                                @error('programme_niveau_id') <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                            </div>

                            @if ($selectedProgramme)
                                <div style="border-radius:20px; border:1px solid #e2e8f0; background:#ffffff; padding:20px; box-shadow:0 4px 12px rgba(15,23,42,0.04);">
                                    <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.2em; color:#94a3b8;">Formation sélectionnée</p>
                                    <h3 style="margin-top:8px; font-size:1.125rem; font-weight:600; color:#0f172a;">{{ $selectedProgramme['nom'] }}</h3>
                                    @if ($selectedProgrammeNiveau)
                                        <span style="margin-top:8px; display:inline-flex; align-items:center; border-radius:999px; border:1px solid #bfdbfe; background:#eff6ff; padding:6px 14px; font-size:0.7rem; font-weight:700; text-transform:uppercase; letter-spacing:0.15em; color:#1e40af;">
                                            {{ $selectedProgrammeNiveau['libelle'] }}
                                        </span>
                                    @endif
                                    <p style="margin-top:12px; font-size:0.875rem; line-height:1.6; color:#475569;">{{ $selectedProgramme['description'] ?? '' }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- ============================ ÉTAPE 4 — Documents selon la formation ============================ --}}
                    @if ($step === 4)
                        @if (! $selectedProgramme)
                            <div style="border-radius:16px; border:1px solid #fde68a; background:#fffbeb; padding:24px; color:#92400e;">
                                <p style="font-weight:600;">Aucune formation sélectionnée.</p>
                                <p style="font-size:0.875rem; margin-top:4px;">Veuillez revenir à l'étape 3 pour choisir une formation.</p>
                            </div>
                        @elseif (count($requiredDocuments) === 0)
                            <div style="border-radius:16px; border:1px solid #fde68a; background:#fffbeb; padding:24px; color:#92400e;">
                                <p style="font-weight:600;">Aucun document requis pour cette formation.</p>
                                <p style="font-size:0.875rem; margin-top:4px;">Exécutez : <code>php artisan db:seed --class=TypesDocumentsSeeder && php artisan db:seed --class=ProgrammesSeeder</code>.</p>
                            </div>
                        @else
                            <div style="margin-bottom:24px; border-radius:16px; border:1px solid #bfdbfe; background:#eff6ff; padding:20px;">
                                <p style="font-size:0.7rem; text-transform:uppercase; letter-spacing:0.2em; color:#1e40af;">Formation</p>
                                <h3 style="margin-top:6px; font-size:1.125rem; font-weight:600; color:#0f172a;">
                                    {{ $selectedProgramme['nom'] }} @if ($selectedProgrammeNiveau) — {{ $selectedProgrammeNiveau['libelle'] }} @endif
                                </h3>
                                <p style="margin-top:6px; font-size:0.875rem; color:#475569;">
                                    {{ count($requiredDocuments) }} document(s) à soumettre — configurés par <code>ProgrammesSeeder.php</code> selon la formation visée.
                                </p>
                            </div>

                            <div style="display:grid; gap:20px; grid-template-columns:repeat(auto-fit,minmax(280px,1fr));">
                                @foreach ($requiredDocuments as $doc)
                                    <div class="file-drop">
                                        <label style="display:block; font-size:0.875rem; font-weight:600; color:#334155;">
                                            {{ $doc['libelle'] }}
                                            @if ($doc['obligatoire'])
                                                <span style="color:#e11d48;">*</span>
                                            @else
                                                <span style="color:#94a3b8; font-size:0.75rem; font-weight:400;">(facultatif)</span>
                                            @endif
                                        </label>
                                        <input type="file" wire:model="documents.{{ $doc['code'] }}">
                                        @if (! empty($doc['extensions_autorisees']))
                                            <p style="margin-top:8px; font-size:0.75rem; color:#64748b;">
                                                Formats : {{ implode(', ', $doc['extensions_autorisees']) }}
                                                @if (! empty($doc['taille_max_mb'])) · max {{ $doc['taille_max_mb'] }} MB @endif
                                            </p>
                                        @endif
                                        @error('documents.'.$doc['code']) <p style="margin-top:8px; font-size:0.875rem; font-weight:500; color:#e11d48;">{{ $message }}</p> @enderror
                                    </div>
                                @endforeach
                            </div>

                            <div style="margin-top:32px; padding-top:24px; border-top:1px solid #e2e8f0;">
                                <h3 style="font-size:1.125rem; font-weight:600; color:#0f172a; margin-bottom:16px;">Récapitulatif</h3>
                                <div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
                                    <div><p style="font-size:0.75rem; color:#64748b; text-transform:uppercase;">Nom</p><p style="font-weight:600;">{{ $nom }} {{ $prenom }}</p></div>
                                    <div><p style="font-size:0.75rem; color:#64748b; text-transform:uppercase;">E-mail</p><p style="font-weight:600;">{{ $email }}</p></div>
                                    <div><p style="font-size:0.75rem; color:#64748b; text-transform:uppercase;">Téléphone</p><p style="font-weight:600;">{{ $telephone }}</p></div>
                                    <div><p style="font-size:0.75rem; color:#64748b; text-transform:uppercase;">Formation</p><p style="font-weight:600;">{{ $selectedProgramme['nom'] }} @if($selectedProgrammeNiveau) ({{ $selectedProgrammeNiveau['libelle'] }}) @endif</p></div>
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- ============================ BOUTONS ============================ --}}
                    <div style="margin-top:32px; padding-top:24px; border-top:1px solid #e2e8f0; display:flex; flex-wrap:wrap; gap:12px; align-items:center; justify-content:space-between;">
                        <button type="button" wire:click="previousStep" {{ $step === 1 ? 'disabled' : '' }}
                                style="display:inline-flex; align-items:center; justify-content:center; gap:8px; border-radius:16px; border:1px solid #e2e8f0; background:#fff; color:#334155; padding:12px 20px; font-size:0.875rem; font-weight:600; cursor:pointer; transition:all .2s ease; {{ $step === 1 ? 'opacity:0.5; cursor:not-allowed;' : '' }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:16px; width:16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.75 19.5 8.25 12l7.5-7.5"/></svg>
                            Précédent
                        </button>

                        @if ($step < count($stepsMeta))
                            <button type="button" wire:click="nextStep" onclick="window.itiSync && window.itiSync()"
                                    style="display:inline-flex; align-items:center; justify-content:center; gap:8px; border-radius:16px; background:#2563eb; color:#fff; padding:12px 20px; font-size:0.875rem; font-weight:600; border:none; cursor:pointer; box-shadow:0 8px 20px rgba(37,99,235,0.25); transition:background .2s ease;"
                                    onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                                Suivant
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:16px; width:16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.25 4.5 15.75 12l-7.5 7.5"/></svg>
                            </button>
                        @else
                            <button type="submit" {{ $canSubmit ? '' : 'disabled' }}
                                    style="display:inline-flex; align-items:center; justify-content:center; gap:8px; border-radius:16px; background:linear-gradient(90deg,#2563eb,#1d4ed8); color:#fff; padding:12px 24px; font-size:0.875rem; font-weight:700; border:none; cursor:pointer; box-shadow:0 8px 20px rgba(37,99,235,0.3); transition:all .2s ease; {{ $canSubmit ? '' : 'opacity:0.5; cursor:not-allowed; background:#cbd5e1;' }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="height:16px; width:16px;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.5 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25h12A2.25 2.25 0 0 0 20.25 18V7.5L16.5 3.75ZM16.5 3.75V7.5h3.75M8.25 12h7.5m-7.5 3h7.5"/></svg>
                                Enregistrer la candidature
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            {{-- ============================ SIDEBAR (récap visuel) ============================ --}}
            <aside class="application-aside">
                <div class="sidebar-card">
                    <p class="sidebar-card-title">Votre progression</p>
                    <div class="sidebar-progress-meta">
                        <span class="sidebar-progress-percent">{{ $progressPercent }}%</span>
                        <span style="color:#64748b; font-size:0.875rem;">complété</span>
                    </div>
                    <div class="sidebar-progress-bar">
                        <div class="application-stepper-progress-fill" style="width: {{ $progressPercent }}%;"></div>
                    </div>
                    <ul class="sidebar-progress-list">
                        @foreach ($stepsMeta as $stepMeta)
                            <li class="sidebar-progress-step {{ $step === $stepMeta['number'] ? 'active' : '' }} {{ $step > $stepMeta['number'] ? 'completed' : '' }}">
                                <span class="step-number">{{ $step > $stepMeta['number'] ? '✓' : $stepMeta['number'] }}</span>
                                <span>{{ $stepMeta['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="sidebar-card">
                    <p class="sidebar-card-title">Besoin d'aide ?</p>
                    <p class="help-card-text">Notre équipe est disponible pour répondre à vos questions sur la candidature.</p>
                    <div class="help-card-contact">
                        <div><span> contact@epf-africa.com</span></div>
                        <div><span> +221 33 000 0000</span></div>
                    </div>
                </div>
            </aside>
        </div>
    @endif

<!-- intl-tel-input CSS is bundled via Vite (imported in resources/js/app.js) -->
<script>
    (function () {
        // "livewire:load" n'existe pas en Livewire 3/4 (=> ce bloc ne se déclenchait jamais).
        // De plus, app.js est un <script type="module"> donc différé : il peut s'exécuter
        // APRES un script inline placé plus bas dans le HTML. On attend donc DOMContentLoaded
        // (qui se déclenche après les scripts différés), avec un petit polling de secours
        // si jamais window.intlTelInput n'est toujours pas prêt.
        function whenReady(fn) {
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', fn);
            } else {
                fn();
            }
        }

        function initPhoneField() {
            const input = document.querySelector('#phone-intl');
            const hidden = document.querySelector('#telephone');

            if (! input || ! hidden) {
                return; // pas sur l'étape 1
            }

            if (! window.intlTelInput) {
                // app.js pas encore prêt : on réessaie un peu plus tard
                setTimeout(initPhoneField, 50);
                return;
            }

            if (input.dataset.itiInit === '1') {
                return; // déjà initialisé pour cet élément
            }
            input.dataset.itiInit = '1';

            const itiOptions = {
                separateDialCode: true,
                preferredCountries: ['sn', 'fr', 'us', 'ca', 'ma'],
                initialCountry: 'sn',
            };

            if (window.intlTelInputUtilsUrl) {
                itiOptions.utilsScript = window.intlTelInputUtilsUrl;
            }

            const iti = window.intlTelInput(input, itiOptions);

            function sync() {
                try {
                    const number = iti.getNumber();
                    hidden.value = number;
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                } catch (e) {
                    // ignore
                }
            }

            // expose sync pour forcer une synchro de dernière seconde avant l'envoi Livewire
            window.itiSync = sync;

            input.addEventListener('countrychange', sync);

            input.addEventListener('blur', function () {
                if (input.value.trim() === '') {
                    hidden.value = '';
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                    return;
                }

                if (! iti.isValidNumber()) {
                    input.style.borderColor = '#fb7185';
                } else {
                    input.style.borderColor = '{{ $errors->has('telephone') ? '#fb7185' : '#e2e8f0' }}';
                    hidden.value = iti.getNumber();
                    hidden.dispatchEvent(new Event('input', { bubbles: true }));
                    hidden.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            input.addEventListener('change', sync);
            input.addEventListener('input', sync);

            // synchro immédiate si un numéro était déjà tapé avant l'init (ex: retour arrière navigateur)
            sync();
        }

        whenReady(initPhoneField);

        // Quand on quitte l'étape 1 puis qu'on y revient, Livewire recrée un TOUT NOUVEAU
        // <div wire:ignore> (il n'est pas "préservé" puisque le bloc conditionnel de l'étape 1
        // est entièrement retiré du DOM, pas juste masqué) => il faut réinitialiser à chaque
        // rendu Livewire, sans recharger la page.
        document.addEventListener('livewire:init', function () {
            Livewire.hook('morph.updated', () => initPhoneField());
        });
        document.addEventListener('livewire:navigated', initPhoneField);
    })();
</script>
</div>