@extends('layouts.app')

@section('content')
    <section class="content-header bg-transparent py-3">
        <div class="container-fluid">
            <div class="card it-hero">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center">

                        <div class="d-flex align-items-center mb-3 mb-md-0">
                            <div class="it-hero-icon mr-3">
                                <i class="fas fa-file-import"></i>
                            </div>
                            <div>
                                <h1 class="h3 font-weight-bold text-dark mb-0">Liste des importations</h1>
                                <p class="text-muted small mb-0 mt-1">Plannings importés depuis Excel : période, nombre de trajets et observations</p>
                            </div>
                        </div>

                        @can('import.affichage')
                            <div class="ml-md-auto">
                                <a class="btn btn-primary it-btn shadow-sm" href="{{ route('import.affichage') }}">
                                    <i class="fas fa-cloud-upload-alt mr-2"></i> Téléverser un fichier
                                </a>
                            </div>
                        @endcan
                    </div>

                    @isset($stats)
                        <div class="it-stats">
                            <div class="it-stat it-stat-blue">
                                <div class="it-stat-icon"><i class="fas fa-layer-group"></i></div>
                                <div>
                                    <p class="it-stat-label">Importations</p>
                                    <p class="it-stat-value">{{ number_format($stats['total_imports'], 0, ',', ' ') }}</p>
                                </div>
                            </div>
                            <div class="it-stat it-stat-purple">
                                <div class="it-stat-icon"><i class="fas fa-route"></i></div>
                                <div>
                                    <p class="it-stat-label">Trajets au total</p>
                                    <p class="it-stat-value">{{ number_format($stats['total_trajets'], 0, ',', ' ') }}</p>
                                </div>
                            </div>
                            <div class="it-stat it-stat-teal">
                                <div class="it-stat-icon"><i class="fas fa-clock"></i></div>
                                <div>
                                    <p class="it-stat-label">Dernière importation</p>
                                    <p class="it-stat-value" style="font-size: 1rem;">{{ $stats['last_import']->name ?? '—' }}</p>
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

        @include('importcalendars.table')
    </div>

@endsection
