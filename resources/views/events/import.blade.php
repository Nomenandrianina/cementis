@extends('layouts.import_page')

@section('import_title', 'Importation des événements')
@section('import_subtitle', 'Importez les événements de survitesse depuis un fichier Excel')
@section('import_icon', 'fa-tachometer-alt')
@section('import_back', route('events.index'))

@section('import_form')
    {!! Form::open(['route' => 'events.import', 'method' => 'post', 'enctype' => 'multipart/form-data', 'onsubmit' => 'return submitForm();']) !!}
        <div class="card-body p-4">
            <p class="ip-section-title">Fichier des événements</p>

            @include('partials.file_dropzone', [
                'name'  => 'excel_file',
                'id'    => 'excel_file',
                'title' => 'Glissez-déposez le fichier des événements ici',
            ])
        </div>

        <div class="card-footer">
            <a href="{{ route('events.index') }}" class="btn btn-light ip-btn">
                @lang('crud.cancel')
            </a>
            <button type="submit" class="btn btn-success ip-btn" data-requires-file>
                <i class="fas fa-file-import mr-2"></i> <span data-label>Importer les événements</span>
            </button>
        </div>
    {!! Form::close() !!}
@endsection

@section('import_help')
    <ol class="ip-steps">
        <li>
            <strong>Première ligne = en-têtes</strong>
            Le fichier doit contenir ces colonnes :
            <div class="ip-columns">
                <span>imei</span><span>chauffeur</span><span>vehicule</span><span>type</span><span>vitesse</span>
                <span>duree</span><span>latitude</span><span>longitude</span><span>date</span>
            </div>
        </li>
        <li>
            <strong>Traitement en arrière-plan</strong>
            L'import est mis en file d'attente : les événements apparaissent dans la liste au fur et à mesure.
        </li>
    </ol>
    <div class="ip-note">
        <i class="fas fa-info-circle mr-1"></i> Formats acceptés : <strong>.xlsx</strong> et <strong>.xls</strong>.
    </div>
@endsection
