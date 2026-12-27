@extends('layouts.app')

@section('content')
@php
    $hour = now()->timezone('Africa/Nairobi')->format('H');
    if ($hour >= 5 && $hour < 12) { $greeting = 'Bonjour'; }
    elseif ($hour >= 12 && $hour < 18) { $greeting = 'Bon après-midi'; }
    else { $greeting = 'Bonsoir'; }
@endphp
<!-- Content Header (Page header) -->
<div class="content-header py-3">
    <div class="container-fluid">
        <div class="card border-0 shadow-sm" style="border-radius: 20px;">
            <div class="card-body p-4">
                
                <div class="row align-items-center">
                    <div class="col-sm-8">
                        <div class="welcome-box d-flex align-items-center">
                            <div class="welcome-avatar mr-3 d-flex align-items-center justify-content-center shadow-sm" 
                                 style="background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%); width: 50px; height: 50px; border-radius: 12px; color: white;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>
                                <h1 class="m-0 font-weight-bold" style="font-size: 1.4rem; color: #1f2937;">
                                    {{ $greeting }}, {{ Auth::user()->name }} !
                                </h1>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-4 text-right">
                        <button class="btn btn-light px-3 mr-2" type="button" id="layoutReset" style="border-radius: 10px; font-weight: 600; display: none;" title="Revenir à la disposition d'origine des cartes">
                            <i class="fas fa-undo text-secondary mr-2"></i> Réinitialiser
                        </button>
                        <button class="btn btn-light px-3" type="button" id="filterToggle" style="border-radius: 10px; font-weight: 600;">
                            <i class="fas fa-filter text-primary mr-2"></i> Filtres
                        </button>
                    </div>
                </div>

                <div id="filterContent" class="mt-4 pt-4 border-top" style="display: none;">
                        <div class="d-flex flex-wrap align-items-center gap-4 py-2 px-3">
                            
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light mr-3 d-flex align-items-center justify-content-center" style="width:35px; height:35px; border-radius:8px;">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                </div>
                                <div style="min-width: 200px;">
                                    <label class="d-block text-muted small font-weight-bold mb-1 text-uppercase">Planning</label>
                                    <select class="form-control border-0 bg-light shadow-none" name="planning" id="planning" style="border-radius: 8px; font-size: 0.9rem;">
                                        <option value="">Tous les plannings</option>
                                        @foreach($import_calendar as $calendar)
                                            <option value="{{ $calendar->id }}" {{ $calendar->id == $selectedPlanning ? 'selected' : '' }}>
                                                {{ $calendar->name }}
                                            </option>    
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="d-none d-md-block bg-light mx-2" style="width: 2px; height: 40px;"></div>

                            @if (Auth::user()->role_text != "transporteur")
                            <div class="d-flex align-items-center">
                                <div class="icon-circle bg-light mr-3 d-flex align-items-center justify-content-center" style="width:35px; height:35px; border-radius:8px;">
                                    <i class="fas fa-truck text-primary"></i>
                                </div>
                                <div style="min-width: 220px;">
                                    <label class="d-block text-muted small font-weight-bold mb-1 text-uppercase">Transporteur</label>
                                    <select class="form-control border-0 bg-light shadow-none" name="transporteur" id="transporteur" style="border-radius: 8px; font-size: 0.9rem;">
                                        <option value="">Tous les transporteurs</option>
                                        @foreach($transporteurs as $transporteur)
                                            <option value="{{ $transporteur->id }}">{{ $transporteur->nom }}</option>    
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>

            </div>
        </div>
        </div>
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- KPI Cards Grid (cartes déplaçables par glisser-déposer) -->
        <div class="row dashboard-grid" id="kpi-grid" data-grid-id="kpi">

            <!-- Transporteurs Card -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="transporteurs">
                <a href="{{ route('transporteurs.index') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-transporteur">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-city"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Transporteurs</p>
                                <h2 class="kpi-value">{{ $totalTransporteurs }}</h2>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Véhicules Card -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="vehicules">
                <a id="vehicule-link" href="{{ route('vehicules.index', ['selectedTransporteur' => $selectedTransporteur]) }}" class="text-decoration-none">
                    <div class="kpi-card kpi-vehicule">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Véhicules</p>
                                <h2 class="kpi-value" id="total_vehicule">{{ $totalVehicules }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Chauffeurs Card -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="chauffeurs">
                <a id="driver-link" href="{{ route('chauffeurs.index', ['selectedTransporteur' => $selectedTransporteur]) }}" class="text-decoration-none">
                    <div class="kpi-card kpi-chauffeur">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Chauffeurs</p>
                                <h2 class="kpi-value" id="total_chauffeur">{{ $totalChauffeurs }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Véhicules dans calendrier Card -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="truck-calendar">
                <a id="truck-calendar-link" href="{{ route('detail.truck-calendar') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-calendar">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Véhicules au calendrier</p>
                                <h2 class="kpi-value" id="truck_in_calendar">{{ $truck_in_calendar }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-neutral">
                                    <i class="fas fa-minus"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Chauffeurs avec score -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="driver-has-score">
                <a id="driver-has-scoring-link" href="{{ route('driver.score') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-success">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Chauffeurs avec score</p>
                                <h2 class="kpi-value" id="driver_has_score">{{ $driver_has_score }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Chauffeurs sans score -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="driver-not-has-score">
                <a id="driver-have-not-scoring-link" href="{{ route('detail.driver-have-not-scoring') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-warning">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Chauffeurs sans score</p>
                                <h2 class="kpi-value" id="driver_not_has_score">{{ $driver_not_has_score }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-down">
                                    <i class="fas fa-arrow-down"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Badge dans calendrier -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="badge-calendar">
                <a id="badge-calendar-link" href="{{ route('detail.badge-calendar') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-info">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-id-badge"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Badges au calendrier</p>
                                <h2 class="kpi-value" id="badge_numbers_in_calendars">{{ $drivers_badge_in_calendars }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-neutral">
                                    <i class="fas fa-minus"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Taux utilisation RFID -->
            <div class="col-xl-3 col-md-6 dashboard-item" data-widget-id="rfid">
                <a id="driver-match-rfid-link" href="{{ route('detail.driver-match-rfid') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-primary">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Taux utilisation RFID</p>
                                <h2 class="kpi-value" id="driver_match_rfid">
                                    {{ $match_rfid->match_percentage !== null ? $match_rfid->match_percentage . '%' : '0%' }}
                                </h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-up">
                                    <i class="fas fa-arrow-up"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Score 0 -->
            <div class="col-xl-6 col-md-6 dashboard-item" data-widget-id="score-zero">
                <a id="score-zero-link" href="{{ route('driver.detail.score.zero') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-danger">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-circle"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Cas avec score 0</p>
                                <h2 class="kpi-value" id="score_zero">{{ $score_zero }}</h2>
                            </div>
                            {{-- <div class="kpi-trend">
                                <span class="trend-badge trend-down">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </span>
                            </div> --}}
                        </div>
                    </div>
                </a>
            </div>

            <!-- Score 0 + de 3 trajets -->
            <div class="col-xl-6 col-md-6 dashboard-item" data-widget-id="score-zero-3-plannings">
                <a id="score-zero-more-than-3-planning-link" href="{{ route('driver.detail.score.zero.more.than.3.plannings') }}" class="text-decoration-none">
                    <div class="kpi-card kpi-danger-dark">
                        <div class="kpi-content">
                            <div class="kpi-icon-bg">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="kpi-details">
                                <p class="kpi-label">Score 0 sur +3 trajets</p>
                                <h2 class="kpi-value" id="score_zero_more_than_3_planning">{{ $score_zero_more_than_3_planning }}</h2>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

        </div>
        

        <div class="row" style="padding: 5px;margin-top: 27px;">
            <div class="col-12">
                <!-- Main Dashboard Card -->
                <div class="card border-0 shadow-sm rounded-4">
                    
                    <!-- Modern Tabs Header -->
                    <div class="card-header bg-transparent border-0 p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <ul class="nav nav-pills modern-tabs" id="dashboardTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-link active" id="scores-tab" data-bs-toggle="tab" data-bs-target="#scores" type="button" role="tab" aria-controls="scores" aria-selected="true">
                                        <i class="fas fa-trophy me-2"></i>
                                        <span>Classement des Scores</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-link" id="vehicules-tab" data-bs-toggle="tab" data-bs-target="#vehicules" type="button" role="tab" aria-controls="vehicules" aria-selected="false">
                                        <i class="fas fa-truck me-2"></i>
                                        <span>Répartition Véhicules</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link tab-link" id="chauffeurs-tab" data-bs-toggle="tab" data-bs-target="#chauffeurs" type="button" role="tab" aria-controls="chauffeurs" aria-selected="false">
                                        <i class="fas fa-users me-2"></i>
                                        <span>Répartition Chauffeurs</span>
                                    </button>
                                </li>
                            </ul>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-light btn-sm rounded-circle" data-card-widget="collapse" title="Réduire">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <button type="button" class="btn btn-light btn-sm rounded-circle" data-card-widget="remove" title="Fermer">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs Content -->
                    <div class="card-body p-4">
                        <div class="tab-content" id="dashboardTabsContent">
                            
                            <!-- Tab 1: Classement des Scores -->
                            <div class="tab-pane fade show active" id="scores" role="tabpanel" aria-labelledby="scores-tab">
                                <div class="row dashboard-grid" id="ranking-grid" data-grid-id="ranking">

                                    <!-- Meilleur Scoring -->
                                    <div class="col-lg-6 dashboard-item" data-widget-id="best-scoring">
                                        <div class="ranking-card best-ranking">
                                            <div class="ranking-header">
                                                <div class="ranking-icon best">
                                                    <i class="fas fa-trophy"></i>
                                                </div>
                                                <div class="ranking-title">
                                                    <h4 class="mb-1 fw-bold">Meilleurs Scores</h4>
                                                    <p class="text-muted mb-0 small">Top performers du classement</p>
                                                </div>
                                                <div class="ranking-actions ms-auto">
                                                    <button type="button" class="btn btn-sm btn-light rounded-circle" data-card-widget="collapse">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="ranking-body" id="best_scoring_container">
                                                @include('dashboard.best_scoring', ['best_scoring' => $best_scoring, 'selectedPlanning' => $selectedPlanning])
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Moins Bon Scoring -->
                                    <div class="col-lg-6 dashboard-item" data-widget-id="bad-scoring">
                                        <div class="ranking-card worst-ranking">
                                            <div class="ranking-header">
                                                <div class="ranking-icon worst">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="ranking-title">
                                                    <h4 class="mb-1 fw-bold">Scores à Améliorer</h4>
                                                    <p class="text-muted mb-0 small">Nécessitent une attention particulière</p>
                                                </div>
                                                <div class="ranking-actions ms-auto">
                                                    <button type="button" class="btn btn-sm btn-light rounded-circle" data-card-widget="collapse">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="ranking-body" id="bad_scoring_container">
                                                @include('dashboard.bad_scoring', ['best_scoring' => $bad_scoring, 'selectedPlanning' => $selectedPlanning])
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Tab 2: Répartition Véhicules -->
                            <div class="tab-pane fade" id="vehicules" role="tabpanel" aria-labelledby="vehicules-tab">
                                <div class="chart-container">
                                    <div class="chart-header mb-4">
                                        <h5 class="fw-bold text-dark mb-1">
                                            <i class="fas fa-truck text-primary me-2"></i>
                                            Répartition des Véhicules par Transporteur
                                        </h5>
                                        <p class="text-muted mb-0">Analyse de la distribution de la flotte</p>
                                    </div>
                                    <div class="chart-wrapper">
                                        <canvas id="vehiculeChart"></canvas>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab 3: Répartition Chauffeurs -->
                            <div class="tab-pane fade" id="chauffeurs" role="tabpanel" aria-labelledby="chauffeurs-tab">
                                <div class="chart-container">
                                    <div class="chart-header mb-4">
                                        <h5 class="fw-bold text-dark mb-1">
                                            <i class="fas fa-users text-success me-2"></i>
                                            Répartition des Chauffeurs par Transporteur
                                        </h5>
                                        <p class="text-muted mb-0">Analyse de la distribution du personnel</p>
                                    </div>
                                    <div class="chart-wrapper">
                                        <canvas id="chauffeurChart"></canvas>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- /.row -->
    </div>
    <!--/. container-fluid -->
</section>

<!-- /.content -->
@endsection

@push('third_party_scripts')
<!-- ChartJS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.5.0/chart.min.js" integrity="sha512-asxKqQghC1oBShyhiBwA+YgotaSYKxGP1rcSYTDrB0U6DxwlJjU59B67U8+5/++uFjcuVM8Hh5cokLjZlhm3Vg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<!-- SortableJS : glisser-déposer des cartes du tableau de bord -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script> --}}
@endpush
@push('page_scripts')

<script>

    $(document).ready(function () {
        function updateDashboard(selectedPlanning, selectedTransporteur) {
            $('#overlay').show();
            $('#loader').show();
            $.ajax({
                url: "{{ route('dashboard') }}",
                type: "GET",
                data: { 
                    selectedPlanning: selectedPlanning,
                    selectedTransporteur: selectedTransporteur
                },
                success: function (response) {
                    console.log(response);
                    $('#driver_has_score').text(response.driver_has_score);
                    $('#driver_not_has_score').text(response.driver_not_has_score);
                    $('#truck_in_calendar').text(response.truck_in_calendar);
                    $('#total_chauffeur').text(response.total_chauffeur);
                    $('#total_vehicule').text(response.total_vehicule);
                    $('#badge_numbers_in_calendars').text(response.drivers_badge_in_calendars);
                    $('#driver_in_calendar').text(response.driver_in_calendar);
                    $('#best_scoring_container').html(response.best_scoring);
                    $('#bad_scoring_container').html(response.bad_scoring);
                    $('#score_zero').html(response.score_zero);
                    $('#score_zero_more_than_3_planning').html(response.score_zero_more_than_3_planning);

                    let percentage = response.match_rfid.match_percentage;
                    let displayValue = (percentage !== null && percentage !== undefined) ? percentage + ' %' : '0';
                    $('#driver_match_rfid').html(displayValue);

                    $('#overlay').hide();
                    $('#loader').hide();
                }
            });
        }

        // Filtre Planning
        $('#planning').change(function () {
            let selectedPlanning = $(this).val();
            let selectedTransporteur = $('#transporteur').val();
            updateDashboard(selectedPlanning, selectedTransporteur);
        });

        // Filtre Transporteur
        $('#transporteur').change(function () {
            let selectedPlanning = $('#planning').val();
            let selectedTransporteur = $(this).val();
            updateDashboard(selectedPlanning, selectedTransporteur);
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const planningSelect = document.getElementById("planning");
        const transporteurSelect = document.getElementById("transporteur");
        
        // Récupérer tous les liens à mettre à jour
        const linksToUpdate = [
            document.getElementById("driver-match-rfid-link"),
            document.getElementById("score-zero-link"),
            document.getElementById("score-zero-more-than-3-planning-link"),
            document.getElementById("badge-calendar-link"),
            document.getElementById("driver-has-scoring-link"),
            document.getElementById("driver-have-not-scoring-link"),
            document.getElementById("truck-calendar-link"),
            document.getElementById("driver-link"),
            document.getElementById("vehicule-link"),
        ];

        function updateLinks() {
            const planning = planningSelect.value;
            const transporteur = transporteurSelect.value;

            const params = [];
            if (planning) params.push(`id_planning=${planning}`);
            if (transporteur) params.push(`id_transporteur=${transporteur}`);

            // Parcourir tous les liens à mettre à jour
            linksToUpdate.forEach(link => {
                if (link) {
                    // Récupérer l'URL existante du lien
                    const currentUrl = new URL(link.href);  // Crée un objet URL à partir du href actuel
                    
                    // Ajouter ou mettre à jour les paramètres existants
                    params.forEach(param => {
                        // Extraire le nom du paramètre
                        const paramName = param.split('=')[0];
                        const paramValue = param.split('=')[1];

                        // Vérifier si le paramètre existe déjà dans l'URL
                        if (currentUrl.searchParams.has(paramName)) {
                            // Si le paramètre existe déjà, le mettre à jour
                            currentUrl.searchParams.set(paramName, paramValue);
                        } else {
                            // Sinon, ajouter le paramètre
                            currentUrl.searchParams.append(paramName, paramValue);
                        }
                    });

                    // Mettre à jour le href du lien avec les nouveaux paramètres
                    link.href = currentUrl.toString();

                    console.log("Lien mis à jour : ", link.href);  // Pour vérifier
                }
            });
        }

        // Mise à jour au chargement
        updateLinks();

        // Mise à jour à chaque changement
        planningSelect.addEventListener("change", updateLinks);
        transporteurSelect.addEventListener("change", updateLinks);
    });

    
    Chart.register(ChartDataLabels);
// ---------------------------------- CHART TRANSPORTEUR VEHICULE-------------------------------------------
    var ctx = document.getElementById('vehiculeChart').getContext('2d');
    var vehicules = @json($vehicule_transporteur); // On récupère les données

    // Extraire les noms, le nombre de véhicules et de chauffeurs
    var labels = vehicules.map(t => t.nom);
    var vehiculesData = vehicules.map(t => t.vehicule_count);

    var vehiculeChart  = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                    {
                        label: 'Nombre de véhicules',
                        data: vehiculesData, // Véhicules par transporteur
                        backgroundColor: 'rgba(255, 99, 132, 0.6)', // Rouge
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
        },
        options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                animation: {
                    duration: 0 // Désactivation des animations pour améliorer les performances
                },
                scales: {
                    x: {
                        beginAtZero: true,
                    }
                },
                plugins: {
                legend: {
                    labels: {
                        font: {
                            size: 16, // Taille de la police pour la légende
                            family: 'Arial', // Police de caractères
                            weight: 'bold', // Poids de la police (ex. 'normal', 'bold')
                            lineHeight: 1.2 // Hauteur de ligne
                        },
                        color: '#333' // Couleur de la légende
                    }
                },
                datalabels: {
                    anchor: 'center', // Positionnement du texte
                    align: 'center', // Alignement du texte
                    color: '#000', // Couleur du texte
                    font: {
                        size: 15, // Taille de la police pour la légende
                        family: 'Arial', // Police de caractères
                        weight: 'bold', // Poids de la police (ex. 'normal', 'bold')
                        lineHeight: 1.2 // Hauteur de ligne
                    },
                }
            }
        }
    });
// ---------------------------------------------------------------------------------------------------

// ---------------------------------- CHART TRANSPORTEUR CHAUFFEUR-------------------------------------------
var ctx = document.getElementById('chauffeurChart').getContext('2d');
    var chauffeurs = @json($driver_transporteur); // On récupère les données

    // Extraire les noms, le nombre de véhicules et de chauffeurs
    var labels = chauffeurs.map(t => t.nom);
    var chauffeurData = chauffeurs.map(t => t.chauffeurs_count);

    
    var chauffeurChart  = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                    {
                        label: 'Nombre de chauffeurs',
                        data: chauffeurData, 
                        backgroundColor: 'rgba(75, 192, 75, 0.2)', 
                        borderColor: 'rgba(75, 192, 75, 1)', 
                        borderWidth: 1,
                    }
                ]
        },
        options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    x: {
                        beginAtZero: true,
                    }
                },
                plugins: {
                legend: {
                    labels: {
                        font: {
                            size: 16, // Taille de la police pour la légende
                            family: 'Arial', // Police de caractères
                            weight: 'bold', // Poids de la police (ex. 'normal', 'bold')
                            lineHeight: 1.2 // Hauteur de ligne
                        },
                        color: '#333' // Couleur de la légende
                    }
                },

                datalabels: {
                    anchor: 'center', // Positionnement du texte
                    align: 'center', // Alignement du texte
                    color: '#000', // Couleur du texte
                    font: {
                        size: 15, // Taille de la police pour la légende
                        family: 'Arial', // Police de caractères
                        weight: 'bold', // Poids de la police (ex. 'normal', 'bold')
                        lineHeight: 1.2 // Hauteur de ligne
                    },
                }
            }
        }
    });
// ---------------------------------------------------------------------------------------------------
    
</script>



<style>
    /* KPI Card Styles */
    .kpi-card {
        position: relative;
        border-radius: 1.25rem;
        padding: 1.75rem;
        background: white;
        border: 2px solid #e5e7eb;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        height: 100%;
    }

    .kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        transition: height 0.3s ease;
    }

    .kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.12);
        border-color: transparent;
    }

    .kpi-card:hover::before {
        height: 8px;
    }

    .kpi-content {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        position: relative;
    }

    .kpi-icon-bg {
        width: 70px;
        height: 70px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .kpi-card:hover .kpi-icon-bg {
        transform: scale(1.1) rotate(5deg);
    }

    .kpi-details {
        flex-grow: 1;
    }

    .kpi-label {
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
        opacity: 0.8;
    }

    .kpi-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0;
        line-height: 1;
    }

    .kpi-trend {
        position: absolute;
        top: -0.5rem;
        right: -0.5rem;
    }

    .trend-badge {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        font-weight: 600;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    /* Color Themes */

    /* Transporteur - Blue */
    .kpi-transporteur::before { background: linear-gradient(135deg, #3b82f6, #2563eb); }
    .kpi-transporteur .kpi-icon-bg { background: linear-gradient(135deg, #dbeafe, #bfdbfe); color: #1e40af; }
    .kpi-transporteur .kpi-label { color: #1e40af; }
    .kpi-transporteur .kpi-value { color: #1e3a8a; }

    /* Vehicule - Purple */
    .kpi-vehicule::before { background: linear-gradient(135deg, #8b5cf6, #7c3aed); }
    .kpi-vehicule .kpi-icon-bg { background: linear-gradient(135deg, #ede9fe, #ddd6fe); color: #6d28d9; }
    .kpi-vehicule .kpi-label { color: #6d28d9; }
    .kpi-vehicule .kpi-value { color: #5b21b6; }

    /* Chauffeur - Indigo */
    .kpi-chauffeur::before { background: linear-gradient(135deg, #6366f1, #4f46e5); }
    .kpi-chauffeur .kpi-icon-bg { background: linear-gradient(135deg, #e0e7ff, #c7d2fe); color: #4338ca; }
    .kpi-chauffeur .kpi-label { color: #4338ca; }
    .kpi-chauffeur .kpi-value { color: #3730a3; }

    /* Calendar - Teal */
    .kpi-calendar::before { background: linear-gradient(135deg, #14b8a6, #0d9488); }
    .kpi-calendar .kpi-icon-bg { background: linear-gradient(135deg, #ccfbf1, #99f6e4); color: #0f766e; }
    .kpi-calendar .kpi-label { color: #0f766e; }
    .kpi-calendar .kpi-value { color: #115e59; }

    /* Success - Green */
    .kpi-success::before { background: linear-gradient(135deg, #10b981, #059669); }
    .kpi-success .kpi-icon-bg { background: linear-gradient(135deg, #d1fae5, #a7f3d0); color: #047857; }
    .kpi-success .kpi-label { color: #047857; }
    .kpi-success .kpi-value { color: #065f46; }

    /* Warning - Orange */
    .kpi-warning::before { background: linear-gradient(135deg, #f59e0b, #d97706); }
    .kpi-warning .kpi-icon-bg { background: linear-gradient(135deg, #fef3c7, #fde68a); color: #b45309; }
    .kpi-warning .kpi-label { color: #b45309; }
    .kpi-warning .kpi-value { color: #92400e; }

    /* Info - Cyan */
    .kpi-info::before { background: linear-gradient(135deg, #06b6d4, #0891b2); }
    .kpi-info .kpi-icon-bg { background: linear-gradient(135deg, #cffafe, #a5f3fc); color: #0e7490; }
    .kpi-info .kpi-label { color: #0e7490; }
    .kpi-info .kpi-value { color: #155e75; }

    /* Primary - Blue Gradient */
    .kpi-primary::before { background: linear-gradient(135deg, #3b82f6, #8b5cf6); }
    .kpi-primary .kpi-icon-bg { background: linear-gradient(135deg, #dbeafe, #ede9fe); color: #4338ca; }
    .kpi-primary .kpi-label { color: #4338ca; }
    .kpi-primary .kpi-value { color: #3730a3; }

    /* Danger - Red */
    .kpi-danger::before { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .kpi-danger .kpi-icon-bg { background: linear-gradient(135deg, #fee2e2, #fecaca); color: #b91c1c; }
    .kpi-danger .kpi-label { color: #b91c1c; }
    .kpi-danger .kpi-value { color: #991b1b; }

    /* Danger Dark - Deep Red */
    .kpi-danger-dark::before { background: linear-gradient(135deg, #dc2626, #b91c1c); }
    .kpi-danger-dark .kpi-icon-bg { background: linear-gradient(135deg, #fecaca, #fca5a5); color: #991b1b; }
    .kpi-danger-dark .kpi-label { color: #991b1b; }
    .kpi-danger-dark .kpi-value { color: #7f1d1d; }

    /* Trend Badges */
    .trend-up { background: linear-gradient(135deg, #10b981, #059669); color: white; }
    .trend-down { background: linear-gradient(135deg, #ef4444, #dc2626); color: white; }
    .trend-neutral { background: linear-gradient(135deg, #6b7280, #4b5563); color: white; }
    .trend-alert { background: linear-gradient(135deg, #f59e0b, #d97706); color: white; }

    /* Animations */
    @keyframes pulse-glow {
        0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.4); }
        50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.6); }
    }

    .kpi-card:hover .trend-badge {
        animation: pulse-glow 2s infinite;
    }

    /* Form Select Enhancements */
    .form-select {
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .kpi-card {
            padding: 1.25rem;
        }
        
        .kpi-icon-bg {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }
        
        .kpi-value {
            font-size: 1.75rem;
        }
        
        .kpi-label {
            font-size: 0.75rem;
        }
    }

    /* Link Hover Effect */
    a:hover .kpi-card {
        border-color: currentColor;
    }
</style>

<style>
    /* Modern Tabs Navigation */
    .modern-tabs {
        background: #f8f9fa;
        padding: 0.5rem;
        border-radius: 1rem;
        gap: 0.5rem;
    }

    

    .modern-tabs .tab-link {
        border: none;
        background: transparent;
        color: #6b7280;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        white-space: nowrap;
    }

    .modern-tabs .tab-link:hover {
        background: white;
        color: #3b82f6;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    }

    .modern-tabs .tab-link.active {
        background: white;
        color: #3b82f6;
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
    }

    .modern-tabs .tab-link i {
        font-size: 1rem;
    }

    /* Ranking Cards */
    .ranking-card {
        background: white;
        border-radius: 1.25rem;
        border: 2px solid #e5e7eb;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
    }

    .ranking-card:hover {
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
        transform: translateY(-2px);
    }

    .ranking-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
        border-bottom: 2px solid #e5e7eb;
    }

    .ranking-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .ranking-icon.best {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        animation: shine 3s infinite;
    }

    .ranking-icon.worst {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .ranking-title h4 {
        font-size: 1.25rem;
        color: #1f2937;
    }

    .ranking-body {
        padding: 1.5rem;
        max-height: 500px;
        overflow-y: auto;
    }

    /* Best Ranking Accent */
    .best-ranking {
        border-top: 4px solid #fbbf24;
    }

    .best-ranking:hover {
        border-color: #f59e0b;
    }

    /* Worst Ranking Accent */
    .worst-ranking {
        border-top: 4px solid #ef4444;
    }

    .worst-ranking:hover {
        border-color: #dc2626;
    }

    /* Chart Container */
    .chart-container {
        background: white;
        padding: 2rem;
        border-radius: 1rem;
        border: 2px solid #e5e7eb;
    }

    .chart-header {
        padding-bottom: 1rem;
        border-bottom: 2px solid #f3f4f6;
    }

    .chart-wrapper {
        position: relative;
        min-height: 400px;
        padding: 1rem 0;
    }

    .chart-wrapper canvas {
        max-height: 450px;
    }

    /* Action Buttons */
    .btn-light.rounded-circle {
        width: 36px;
        height: 36px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
    }

    .btn-light.rounded-circle:hover {
        background: #f3f4f6;
        border-color: #d1d5db;
        transform: scale(1.1);
    }

    /* Animations */
    /* @keyframes shine {
        0%, 100% {
            box-shadow: 0 4px 15px rgba(251, 191, 36, 0.4);
        }
        50% {
            box-shadow: 0 4px 25px rgba(251, 191, 36, 0.7);
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .tab-pane.show {
        animation: fadeIn 0.4s ease;
    } */

    .ranking-body::-webkit-scrollbar {
        width: 6px;
    }

    .ranking-body::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 10px;
    }

    .ranking-body::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 10px;
    }

    .ranking-body::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .modern-tabs {
            flex-direction: column;
            align-items: stretch;
        }

        .modern-tabs .tab-link {
            justify-content: center;
        }

        .ranking-header {
            flex-wrap: wrap;
        }

        .ranking-actions {
            width: 100%;
            margin-top: 1rem;
            display: flex;
            justify-content: flex-end;
        }
    }

    @media (max-width: 768px) {
        .modern-tabs .tab-link span {
            font-size: 0.875rem;
        }

        .ranking-icon {
            width: 50px;
            height: 50px;
            font-size: 1.5rem;
        }

        .ranking-title h4 {
            font-size: 1rem;
        }

        .chart-wrapper {
            min-height: 300px;
        }
    }

    /* Card Shadow Enhancement */
    .card.shadow-sm {
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08) !important;
    }


    .tab-content {
        padding-top: 1rem;
    }


    .ranking-card .ranking-body:hover {
        background: linear-gradient(135deg, #ffffff 0%, #fafafa 100%);
    }


    .chart-wrapper.loading {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .chart-wrapper.loading::after {
        content: "Chargement des données...";
        color: #9ca3af;
        font-size: 1rem;
    }
</style>

<script>
    // Optional: Add smooth scroll behavior for ranking bodies
    document.addEventListener('DOMContentLoaded', function() {
        const rankingBodies = document.querySelectorAll('.ranking-body');
        
        rankingBodies.forEach(body => {
            body.style.scrollBehavior = 'smooth';
        });
        
        // Optional: Log tab changes
        const tabButtons = document.querySelectorAll('[data-bs-toggle="tab"]');
        tabButtons.forEach(button => {
            button.addEventListener('shown.bs.tab', function(e) {
                console.log('Tab switched to:', e.target.getAttribute('aria-controls'));
            });
        });
    });

    const filterToggle = document.getElementById('filterToggle');
    const filterContent = document.getElementById('filterContent');

    filterToggle.addEventListener('click', () => {
        filterContent.style.display = filterContent.style.display === "none" ? "flex" : "none";
    });


</script>

<script>
    /**
     * Tableau de bord modulaire : les cartes de chaque grille (.dashboard-grid) peuvent être
     * déplacées directement par glisser-déposer (souris ou doigt), sans mode spécial.
     * Un simple clic ouvre toujours le lien de la carte.
     * L'ordre est enregistré dans le navigateur (localStorage), par utilisateur.
     */
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Sortable === 'undefined') {
            console.warn('SortableJS non chargé : le glisser-déposer du tableau de bord est désactivé.');
            return;
        }

        const STORAGE_KEY = 'cementis.dashboard.layout.user.{{ Auth::id() }}';
        const grids       = document.querySelectorAll('.dashboard-grid');
        const resetButton = document.getElementById('layoutReset');

        let justDragged = false;  // vrai juste après un déplacement, pour ne pas ouvrir le lien
        const defaultOrders = {}; // ordre d'origine de chaque grille, pour "Réinitialiser"

        // Liste des identifiants des cartes d'une grille, dans l'ordre affiché
        function getOrder(grid) {
            return Array.from(grid.querySelectorAll(':scope > .dashboard-item'))
                .map(item => item.dataset.widgetId);
        }

        // Réordonne les cartes d'une grille selon une liste d'identifiants.
        // Les cartes absentes de la liste (ex : nouvelle carte ajoutée plus tard) restent à la fin.
        function applyOrder(grid, order) {
            const items = {};
            grid.querySelectorAll(':scope > .dashboard-item').forEach(item => {
                items[item.dataset.widgetId] = item;
            });

            order.forEach(id => {
                if (items[id]) {
                    grid.appendChild(items[id]);
                    delete items[id];
                }
            });
            Object.values(items).forEach(item => grid.appendChild(item));
        }

        function loadLayout() {
            try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
            } catch (e) {
                return {};
            }
        }

        // Le bouton "Réinitialiser" n'apparaît que si une disposition personnalisée existe
        function refreshResetButton() {
            resetButton.style.display = localStorage.getItem(STORAGE_KEY) ? 'inline-block' : 'none';
        }

        function saveLayout() {
            const layout = {};
            grids.forEach(grid => { layout[grid.dataset.gridId] = getOrder(grid); });
            localStorage.setItem(STORAGE_KEY, JSON.stringify(layout));
            refreshResetButton();
        }

        // 1. Mémoriser l'ordre d'origine puis appliquer la disposition enregistrée
        const savedLayout = loadLayout();
        grids.forEach(grid => {
            defaultOrders[grid.dataset.gridId] = getOrder(grid);
            if (Array.isArray(savedLayout[grid.dataset.gridId])) {
                applyOrder(grid, savedLayout[grid.dataset.gridId]);
            }
        });
        refreshResetButton();

        // 2. Glisser-déposer toujours actif sur chaque grille
        grids.forEach(grid => {
            Sortable.create(grid, {
                draggable: '.dashboard-item',
                animation: 200,
                forceFallback: true,      // évite le "drag" natif des liens <a>
                fallbackOnBody: true,
                fallbackTolerance: 5,     // il faut bouger de 5 px pour lancer un déplacement : un clic reste un clic
                delay: 150,               // sur écran tactile : appui de 150 ms avant de déplacer,
                delayOnTouchOnly: true,   // pour pouvoir encore faire défiler la page avec le doigt
                touchStartThreshold: 5,
                ghostClass: 'dashboard-item-ghost',
                chosenClass: 'dashboard-item-chosen',
                dragClass: 'dashboard-item-drag',
                filter: '.ranking-body, .ranking-actions', // défilement des classements et boutons restent utilisables
                preventOnFilter: false,
                onStart: function () {
                    justDragged = true;
                    document.body.classList.add('dashboard-dragging');
                },
                onEnd: function () {
                    document.body.classList.remove('dashboard-dragging');
                    saveLayout();
                    // Le clic qui suit le dépôt ne doit pas ouvrir le lien de la carte
                    setTimeout(() => { justDragged = false; }, 50);
                }
            });
        });

        // 3. Après un déplacement, on bloque le clic qui ouvrirait le lien de la carte
        grids.forEach(grid => {
            grid.addEventListener('click', function (e) {
                if (justDragged && e.target.closest('a')) {
                    e.preventDefault();
                    e.stopPropagation();
                }
            }, true);
        });

        // 4. Bouton "Réinitialiser" : retour à l'ordre d'origine
        resetButton.addEventListener('click', () => {
            grids.forEach(grid => applyOrder(grid, defaultOrders[grid.dataset.gridId]));
            localStorage.removeItem(STORAGE_KEY);
            refreshResetButton();
        });
    });
</script>

<style>
    /* ---------- Tableau de bord modulaire (glisser-déposer) ---------- */
    .dashboard-grid > .dashboard-item {
        margin-bottom: 1.5rem;
    }

    /* L'en-tête des classements sert de poignée de déplacement */
    .dashboard-grid .ranking-header {
        cursor: grab;
    }

    /* Pendant un déplacement : curseur "main fermée", pas de sélection de texte ni d'effet de survol */
    .dashboard-dragging,
    .dashboard-dragging * {
        cursor: grabbing !important;
        user-select: none;
    }

    .dashboard-dragging .kpi-card:hover,
    .dashboard-dragging .ranking-card:hover {
        transform: none;
    }

    /* Emplacement où la carte sera déposée */
    .dashboard-item-ghost {
        opacity: 0.35;
    }

    .dashboard-item-ghost .kpi-card,
    .dashboard-item-ghost .ranking-card {
        background: #dbeafe;
        border: 2px dashed #3b82f6;
    }

    /* Carte en cours de déplacement */
    .dashboard-item-chosen,
    .dashboard-item-drag {
        cursor: grabbing !important;
    }

    .dashboard-item-drag .kpi-card,
    .dashboard-item-drag .ranking-card {
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
        transform: rotate(2deg);
    }
</style>


@endpush
