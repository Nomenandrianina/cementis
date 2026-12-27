@extends('layouts.import_page')

@section('import_title', 'Importation du calendrier')
@section('import_subtitle', 'Importez le planning mensuel des trajets des camions depuis un fichier Excel')
@section('import_icon', 'fa-calendar-plus')
@section('import_back', route('importcalendars.index'))

@section('import_form')
    {!! Form::open(['route' => 'import.excel', 'method' => 'post', 'enctype' => 'multipart/form-data', 'onsubmit' => 'return submitForm();']) !!}
        <div class="card-body p-4">
            <p class="ip-section-title">Fichier du planning</p>

            @include('partials.file_dropzone', [
                'name'  => 'excel_file',
                'id'    => 'excel_file',
                'title' => 'Glissez-déposez le fichier du planning ici',
                'hint'  => 'Le nom du fichier sera utilisé comme nom du planning (ex : Planning Novembre 2026).',
            ])
        </div>

        <div class="card-footer">
            <a href="{{ route('importcalendars.index') }}" class="btn btn-light ip-btn">
                @lang('crud.cancel')
            </a>
            <button type="submit" class="btn btn-success ip-btn" data-requires-file>
                <i class="fas fa-file-import mr-2"></i> <span data-label>Importer le planning</span>
            </button>
        </div>
    {!! Form::close() !!}
@endsection

@section('import_help')
    <ol class="ip-steps">
        <li>
            <strong>Une ligne par trajet</strong>
            Chaque ligne décrit un trajet d'un camion avec son chauffeur.
            <div class="ip-columns">
                <span>Camion</span><span>Badge</span><span>Date début</span><span>Date fin</span>
                <span>Délai route</span><span>SIGDEP</span><span>Marché</span><span>Adresse</span>
            </div>
        </li>
        <li>
            <strong>Nom du fichier = nom du planning</strong>
            Un fichier portant le même nom qu'un planning existant est refusé.
        </li>
        <li>
            <strong>Fusion automatique</strong>
            Les trajets qui se chevauchent (même camion, même badge) sont regroupés en un seul.
        </li>
    </ol>
    <div class="ip-note">
        <i class="fas fa-info-circle mr-1"></i> Formats acceptés : <strong>.xlsx</strong> et <strong>.xls</strong>.
    </div>
@endsection
