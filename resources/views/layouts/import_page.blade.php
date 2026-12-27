{{--
    Mise en page commune des pages d'importation de fichier.

    Sections attendues dans la vue enfant :
      - import_title     : titre de la page
      - import_subtitle  : sous-titre (optionnel)
      - import_icon      : classe Font Awesome de l'icône (optionnel, défaut fa-file-import)
      - import_back      : URL du bouton "Retour" (optionnel)
      - import_form      : contenu de la carte principale (formulaire + zone de dépôt)
      - import_help      : contenu de la colonne d'aide (optionnel)
--}}
@extends('layouts.app')

@push('third_party_stylesheets')
    <link rel="stylesheet" href="{{ asset('css/import-page.css') }}">
@endpush

@section('content')
    <section class="content-header bg-transparent py-3">
        <div class="container-fluid">
            <div class="card ip-hero">
                <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center">
                    <div class="d-flex align-items-center mb-3 mb-md-0">
                        <div class="ip-hero-icon mr-3">
                            <i class="fas @yield('import_icon', 'fa-file-import')"></i>
                        </div>
                        <div>
                            <h1 class="h3 font-weight-bold text-dark mb-0">@yield('import_title')</h1>
                            @hasSection('import_subtitle')
                                <p class="text-muted small mb-0 mt-1">@yield('import_subtitle')</p>
                            @endif
                        </div>
                    </div>

                    @hasSection('import_back')
                        <div class="ml-md-auto">
                            <a class="btn btn-light ip-btn" href="@yield('import_back')">
                                <i class="fas fa-arrow-left mr-2"></i> Retour
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3 pb-4">

        {{-- Erreurs de validation --}}
        @if($errors->any())
            <div class="ip-alert ip-alert-danger">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>L'importation n'a pas pu être lancée</strong>
                    <ul class="mb-0 pl-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- Messages de session --}}
        @foreach(['alert' => 'danger', 'error_message' => 'danger', 'error' => 'danger', 'success' => 'success'] as $key => $type)
            @if(session($key))
                <div class="ip-alert ip-alert-{{ $type }}">
                    <i class="fas {{ $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                    <div>{{ session($key) }}</div>
                </div>
            @endif
        @endforeach

        <div class="row">
            <div class="{{ $__env->hasSection('import_help') ? 'col-lg-8' : 'col-lg-10 col-xl-8' }} mb-4">
                <div class="card ip-card h-100">
                    @yield('import_form')
                </div>
            </div>

            @hasSection('import_help')
                <div class="col-lg-4 mb-4">
                    <div class="card ip-card ip-help h-100">
                        <div class="card-body p-4">
                            <h5 class="ip-help-title"><i class="fas fa-lightbulb mr-2"></i> Avant d'importer</h5>
                            @yield('import_help')
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('page_scripts')
    <script src="{{ asset('js/file-dropzone.js') }}"></script>
@endpush
