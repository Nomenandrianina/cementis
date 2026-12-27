@extends('layouts.app')

@push('third_party_stylesheets')
    <link rel="stylesheet" href="{{ asset('css/process-workflow.css') }}">
@endpush

@section('content')
@php
    $ringRadius = 52;
    $ringLength = 2 * M_PI * $ringRadius;
    $ringOffset = $ringLength * (1 - $stats['percent'] / 100);
@endphp

<div class="content px-3 pt-3 pb-4 wf-page" data-process-page>

    @include('flash::message')

    {{-- ===================== EN-TÊTE : progression globale ===================== --}}
    <section class="wf-hero">
        <div class="wf-hero-main">
            <div class="wf-ring" role="img" aria-label="{{ $stats['percent'] }} % des étapes terminées">
                <svg viewBox="0 0 120 120">
                    <circle class="wf-ring-track" cx="60" cy="60" r="{{ $ringRadius }}"></circle>
                    <circle class="wf-ring-bar" cx="60" cy="60" r="{{ $ringRadius }}"
                            stroke-dasharray="{{ $ringLength }}"
                            stroke-dashoffset="{{ $ringOffset }}"></circle>
                </svg>
                <div class="wf-ring-label">
                    <strong>{{ $stats['percent'] }}%</strong>
                    <span>{{ $stats['completed'] }}/{{ $stats['total'] }}</span>
                </div>
            </div>

            <div class="wf-hero-text">
                <span class="wf-eyebrow"><i class="far fa-calendar-alt mr-1"></i> {{ $monthLabel }}</span>
                <h1>Workflow du Scoring Card</h1>
                <p>Exécutez les étapes dans l'ordre : chaque étape se débloque quand la précédente est terminée.</p>

                <div class="wf-hero-actions">
                    @if ($nextStep && !$isRunning)
                        @php $nextStatus = optional($progressions->get($nextStep->id))->status ?? 'pending'; @endphp
                        @if ($nextStatus === 'error')
                            <button class="wf-btn wf-btn-danger retry-step" data-step="{{ $nextStep->id }}" data-step-name="{{ $nextStep->name }}">
                                <i class="fas fa-redo"></i> Reprendre l'étape {{ $nextStep->order }}
                            </button>
                        @elseif ($nextStatus === 'pending')
                            <button class="wf-btn wf-btn-primary start-step" data-step="{{ $nextStep->id }}" data-step-name="{{ $nextStep->name }}">
                                <i class="fas fa-play"></i> Lancer l'étape {{ $nextStep->order }}
                            </button>
                        @endif
                    @endif

                    <a class="wf-btn wf-btn-ghost" href="{{ route('process.create') }}">
                        <i class="fas fa-plus"></i> Nouveau processus
                    </a>
                </div>
            </div>
        </div>

        <div class="wf-stats">
            <div class="wf-stat wf-stat-success">
                <i class="fas fa-check-circle"></i>
                <div><strong>{{ $stats['completed'] }}</strong><span>Terminées</span></div>
            </div>
            <div class="wf-stat wf-stat-warning">
                <i class="fas fa-sync-alt {{ $stats['in_progress'] ? 'fa-spin' : '' }}"></i>
                <div><strong>{{ $stats['in_progress'] }}</strong><span>En cours</span></div>
            </div>
            <div class="wf-stat wf-stat-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <div><strong>{{ $stats['error'] }}</strong><span>En erreur</span></div>
            </div>
            <div class="wf-stat wf-stat-muted">
                <i class="fas fa-hourglass-half"></i>
                <div><strong>{{ $stats['remaining'] }}</strong><span>Restantes</span></div>
            </div>
        </div>
    </section>

    {{-- ===================== BANDEAUX D'INFORMATION ===================== --}}
    @if ($isRunning)
        <div class="wf-banner wf-banner-running">
            <span class="wf-pulse"></span>
            <div>
                <strong>Une étape est en cours d'exécution en arrière-plan.</strong>
                Vous serez notifié dès qu'elle sera terminée, même si vous quittez cette page.
            </div>
        </div>
    @elseif ($stats['total'] > 0 && $stats['completed'] === $stats['total'])
        <div class="wf-banner wf-banner-done">
            <i class="fas fa-trophy"></i>
            <div>
                <strong>Toutes les étapes de {{ $monthLabel }} sont terminées.</strong>
                Les scores des chauffeurs sont à jour.
            </div>
        </div>
    @endif

    {{-- ===================== ÉTAPES ===================== --}}
    <section class="wf-timeline">
        @php $canStartNext = true; @endphp

        @forelse ($steps as $step)
            @php
                $progression = $progressions->get($step->id);
                $status      = $progression->status ?? 'pending';
                $isBlocked   = !$canStartNext && $status === 'pending';
                $isCurrent   = $nextStep && $nextStep->id === $step->id;
                $state       = $isBlocked ? 'blocked' : $status;

                $logLines = $progression && $progression->log
                    ? array_values(array_filter(array_map('trim', explode("\n", $progression->log))))
                    : [];
                $lastLog = end($logLines) ?: null;

                $labels = [
                    'completed'   => ['Terminé', 'fa-check-circle'],
                    'in_progress' => ['En cours', 'fa-sync-alt fa-spin'],
                    'error'       => ['Erreur', 'fa-times-circle'],
                    'blocked'     => ['Verrouillé', 'fa-lock'],
                    'pending'     => ['Prêt', 'fa-circle-notch'],
                ];
                [$label, $labelIcon] = $labels[$state];
            @endphp

            <article class="wf-step wf-{{ $state }} {{ $isCurrent ? 'is-current' : '' }}"
                     data-step-id="{{ $step->id }}"
                     data-step-name="{{ $step->name }}"
                     data-step-status="{{ $status }}">

                {{-- Rail : pastille + trait vers l'étape suivante --}}
                <div class="wf-rail">
                    <div class="wf-node">
                        @if ($state === 'completed')
                            <i class="fas fa-check"></i>
                        @elseif ($state === 'in_progress')
                            <i class="fas fa-spinner fa-spin"></i>
                        @elseif ($state === 'error')
                            <i class="fas fa-exclamation"></i>
                        @elseif ($state === 'blocked')
                            <i class="fas fa-lock"></i>
                        @else
                            <span>{{ $step->order }}</span>
                        @endif
                    </div>
                    @unless ($loop->last)
                        <div class="wf-line"></div>
                    @endunless
                </div>

                {{-- Carte de l'étape --}}
                <div class="wf-card">
                    @if ($isCurrent && in_array($state, ['pending', 'error']))
                        <span class="wf-ribbon">{{ $state === 'error' ? 'À reprendre' : 'À faire maintenant' }}</span>
                    @endif

                    <div class="wf-card-body">
                        <div class="wf-card-info">
                            <div class="wf-card-top">
                                <span class="wf-order">Étape {{ str_pad($step->order, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="wf-status"><i class="fas {{ $labelIcon }}"></i> {{ $label }}</span>
                            </div>

                            <h3 class="wf-title">{{ $step->name }}</h3>

                            @if ($step->description && $step->description !== $step->name)
                                <p class="wf-desc">{{ $step->description }}</p>
                            @endif

                            <div class="wf-meta">
                                @if ($progression && $progression->updated_at)
                                    <span title="{{ $progression->updated_at->format('d/m/Y H:i') }}">
                                        <i class="far fa-clock"></i>
                                        {{ $state === 'completed' ? 'Terminé' : 'Mis à jour' }} {{ $progression->updated_at->locale('fr')->diffForHumans() }}
                                    </span>
                                @endif
                                @if ($progression && $progression->retries > 0)
                                    <span><i class="fas fa-redo"></i> {{ $progression->retries }} tentative(s)</span>
                                @endif
                                @if ($state === 'blocked')
                                    <span><i class="fas fa-info-circle"></i> Terminez d'abord l'étape précédente</span>
                                @endif
                            </div>

                            @if ($state === 'error' && $lastLog)
                                <div class="wf-error-box">
                                    <i class="fas fa-bug"></i>
                                    <span>{{ \Illuminate\Support\Str::limit($lastLog, 220) }}</span>
                                </div>
                            @endif

                            @if (count($logLines))
                                <details class="wf-log">
                                    <summary><i class="fas fa-terminal"></i> Journal d'exécution ({{ count($logLines) }})</summary>
                                    <pre>{{ implode("\n", array_slice($logLines, -30)) }}</pre>
                                </details>
                            @endif
                        </div>

                        {{-- Action --}}
                        <div class="wf-card-action">
                            @if ($state === 'completed')
                                <span class="wf-btn wf-btn-done"><i class="fas fa-check"></i> Complété</span>
                            @elseif ($state === 'in_progress')
                                <span class="wf-btn wf-btn-running"><i class="fas fa-hourglass-half"></i> En cours…</span>
                            @elseif ($state === 'error')
                                <button class="wf-btn wf-btn-danger retry-step" data-step="{{ $step->id }}" {{ $isRunning ? 'disabled' : '' }}>
                                    <i class="fas fa-redo"></i> Reprendre
                                </button>
                            @elseif ($state === 'blocked')
                                <span class="wf-btn wf-btn-locked"><i class="fas fa-lock"></i> Verrouillé</span>
                            @else
                                <button class="wf-btn wf-btn-primary start-step" data-step="{{ $step->id }}" {{ $isRunning ? 'disabled' : '' }}>
                                    <i class="fas fa-play"></i> Démarrer
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </article>

            @php $canStartNext = $status === 'completed'; @endphp
        @empty
            <div class="wf-empty">
                <i class="fas fa-stream"></i>
                <p>Aucune étape n'est encore définie pour le workflow.</p>
            </div>
        @endforelse
    </section>
</div>

<script>
    /**
     * Lance une étape (run) ou la reprend (retry) en arrière-plan.
     * En cas de succès, l'étape est confiée à ProcessWatcher (public/js/process-watcher.js) :
     * l'utilisateur sera notifié à la fin de la commande, même s'il quitte cette page.
     */
    function launchStep(button, action) {
        const item = button.closest('[data-step-id]');
        const step = button.dataset.step;
        const name = button.dataset.stepName || (item ? item.dataset.stepName : '');

        document.querySelectorAll('.start-step, .retry-step').forEach(b => b.disabled = true);
        button.classList.add('is-loading');

        fetch(`/process/${step}/${action}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json().then(data => ({ ok: response.ok, status: response.status, data })))
        .then(({ ok, status, data }) => {
            if (!ok) {
                Swal.fire({
                    icon: status === 409 ? 'warning' : 'error',
                    title: data.process_name || 'Erreur',
                    text: data.message || "Une erreur s'est produite.",
                }).then(() => window.location.reload());
                return;
            }

            if (window.ProcessWatcher) {
                window.ProcessWatcher.watch(step, data.process_name || name);
            }

            Swal.fire({
                icon: 'info',
                title: data.process_name,
                html: (action === 'retry' ? "L'étape a été entièrement redémarrée." : data.message)
                    + '<br><small class="text-muted">Vous serez notifié dès que le traitement sera terminé, même si vous changez de page.</small>',
                confirmButtonText: 'Ok'
            }).then(() => window.location.reload());
        })
        .catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: action === 'retry' ? "Impossible de redémarrer l'étape." : "Une erreur s'est produite.",
            }).then(() => window.location.reload());
        });
    }

    document.querySelectorAll('.start-step').forEach(button => {
        button.addEventListener('click', function () { launchStep(this, 'run'); });
    });

    document.querySelectorAll('.retry-step').forEach(button => {
        button.addEventListener('click', function () { launchStep(this, 'retry'); });
    });
</script>
@endsection
