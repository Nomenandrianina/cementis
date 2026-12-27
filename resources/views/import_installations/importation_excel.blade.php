@extends('layouts.import_page')

@section('import_title', __('models/importInstallations.plural'))
@section('import_subtitle', 'Importez la liste à jour des chauffeurs et de leurs installations depuis un fichier Excel')
@section('import_icon', 'fa-users-cog')
@section('import_back', route('importNameInstallations.index'))

@section('import_form')
    {!! Form::open(['route' => 'import.installation.store', 'method' => 'post', 'enctype' => 'multipart/form-data', 'onsubmit' => 'return submitForm();']) !!}
        <div class="card-body p-4">
            <p class="ip-section-title">Fichier des chauffeurs</p>

            @include('partials.file_dropzone', [
                'name'  => 'excel_file',
                'id'    => 'excel_file',
                'title' => 'Glissez-déposez le fichier des chauffeurs ici',
                'hint'  => 'Le nom du fichier sert à identifier l\'importation.',
            ])
        </div>

        <div class="card-footer">
            <a href="{{ route('importNameInstallations.index') }}" class="btn btn-light ip-btn">
                @lang('crud.cancel')
            </a>
            <button type="submit" class="btn btn-success ip-btn" data-requires-file>
                <i class="fas fa-file-import mr-2"></i> <span data-label>Importer les chauffeurs</span>
            </button>
        </div>
    {!! Form::close() !!}
@endsection

@section('import_help')
    <ol class="ip-steps">
        <li>
            <strong>Première ligne = en-têtes</strong>
            Les colonnes sont lues à partir de la ligne d'en-tête du fichier.
        </li>
        <li>
            <strong>Un fichier = une importation</strong>
            Un fichier portant le même nom qu'une importation existante est refusé.
        </li>
        <li>
            <strong>Vérifiez les erreurs</strong>
            Les lignes en erreur sont listées dans les erreurs d'importation.
        </li>
    </ol>
    <div class="ip-note">
        <i class="fas fa-info-circle mr-1"></i> Formats acceptés : <strong>.xlsx</strong> et <strong>.xls</strong>.
    </div>
@endsection
