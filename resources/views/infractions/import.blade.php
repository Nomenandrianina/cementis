@extends('layouts.import_page')

@section('import_title', 'Importation des infractions')
@section('import_subtitle', 'Ajoutez des infractions à partir d\'un fichier Excel')
@section('import_icon', 'fa-exclamation-triangle')
@section('import_back', route('infractions.index'))

@section('import_form')
    {!! Form::open(['route' => 'infractions.import', 'method' => 'post', 'enctype' => 'multipart/form-data', 'onsubmit' => 'return submitForm();']) !!}
        <div class="card-body p-4">
            <p class="ip-section-title">Fichier des infractions</p>

            @include('partials.file_dropzone', [
                'name'  => 'excel_file',
                'id'    => 'excel_file',
                'title' => 'Glissez-déposez le fichier des infractions ici',
            ])
        </div>

        <div class="card-footer">
            <a href="{{ route('infractions.index') }}" class="btn btn-light ip-btn">
                @lang('crud.cancel')
            </a>
            <button type="submit" class="btn btn-success ip-btn" data-requires-file>
                <i class="fas fa-file-import mr-2"></i> <span data-label>Importer les infractions</span>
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
                <span>imei</span><span>rfid</span><span>vehicule</span><span>event</span><span>duree_infraction</span>
                <span>date_debut</span><span>heure_debut</span><span>date_fin</span><span>heure_fin</span>
            </div>
        </li>
        <li>
            <strong>Une ligne par infraction</strong>
            Les lignes sont importées par lots pour les fichiers volumineux.
        </li>
    </ol>
    <div class="ip-note">
        <i class="fas fa-info-circle mr-1"></i> Formats acceptés : <strong>.xlsx</strong> et <strong>.xls</strong>.
    </div>
@endsection
