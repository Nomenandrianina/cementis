@extends('layouts.import_page')

@section('import_title', __('models/fileUploads.singular'))
@section('import_subtitle', 'Déposez un fichier Excel puis associez ses colonnes aux données de l\'application')
@section('import_icon', 'fa-file-upload')
@section('import_back', route('fileUploads.index'))

@section('import_form')
    <div class="card-body p-4">
        <div class="row">
            @include('file_uploads.fields')
        </div>
    </div>
@endsection

@section('import_help')
    <ol class="ip-steps">
        <li>
            <strong>Déposez le fichier</strong>
            Glissez-le dans la zone ou cliquez pour le choisir.
        </li>
        <li>
            <strong>Lecture automatique</strong>
            Le fichier est envoyé et lu dès qu'il est déposé, sans bouton à cliquer.
        </li>
        <li>
            <strong>Paramétrage</strong>
            Vous êtes ensuite redirigé vers la page d'association des colonnes.
        </li>
    </ol>
    <div class="ip-note">
        <i class="fas fa-info-circle mr-1"></i> Formats acceptés : <strong>.xlsx</strong>, <strong>.xls</strong> et <strong>.csv</strong>.
    </div>
@endsection
