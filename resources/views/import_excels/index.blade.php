@extends('layouts.app')

@section('content')
    <section class="content-header bg-transparent py-3">
        <div class="container-fluid">
            <div class="card it-hero">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">

                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="it-hero-icon it-hero-icon-blue mr-3">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div>
                                <h1 class="h3 font-weight-bold text-dark mb-0">
                                    Détails de l'importation
                                    @isset($planning)
                                        <span class="text-primary">{{ $planning->name }}</span>
                                    @endisset
                                </h1>
                                <p class="text-muted small mb-0 mt-1">
                                    @if(isset($planning) && $planning)
                                        <i class="far fa-calendar mr-1"></i>
                                        Du {{ \Carbon\Carbon::parse($planning->date_debut)->format('d/m/Y') }}
                                        au {{ \Carbon\Carbon::parse($planning->date_fin)->format('d/m/Y') }}
                                    @else
                                        Contenu du planning : trajets des camions et chauffeurs
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="ml-md-auto">
                            <a class="btn btn-light it-btn" href="{{ route('importcalendars.index') }}">
                                <i class="fas fa-arrow-left mr-2"></i> Retour à la liste
                            </a>
                        </div>
                    </div>

                    @isset($stats)
                        <div class="it-stats">
                            <div class="it-stat it-stat-blue">
                                <div class="it-stat-icon"><i class="fas fa-route"></i></div>
                                <div>
                                    <p class="it-stat-label">Trajets</p>
                                    <p class="it-stat-value">{{ number_format($stats['trajets'], 0, ',', ' ') }}</p>
                                </div>
                            </div>
                            <div class="it-stat it-stat-amber">
                                <div class="it-stat-icon"><i class="fas fa-truck"></i></div>
                                <div>
                                    <p class="it-stat-label">Camions</p>
                                    <p class="it-stat-value">{{ number_format($stats['camions'], 0, ',', ' ') }}</p>
                                </div>
                            </div>
                            <div class="it-stat it-stat-teal">
                                <div class="it-stat-icon"><i class="fas fa-id-badge"></i></div>
                                <div>
                                    <p class="it-stat-label">Chauffeurs (badges)</p>
                                    <p class="it-stat-value">{{ number_format($stats['chauffeurs'], 0, ',', ' ') }}</p>
                                </div>
                            </div>
                        </div>
                    @endisset
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('sweetalert::alert')

        <div class="clearfix"></div>

        @include('import_excels.table')
    </div>

@endsection
