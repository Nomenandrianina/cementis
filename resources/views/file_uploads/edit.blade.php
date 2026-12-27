@extends('layouts.import_page')

@section('import_title', __('models/fileUploads.singular'))
@section('import_subtitle', 'Remplacez le fichier de cette importation')
@section('import_icon', 'fa-file-upload')
@section('import_back', route('fileUploads.index'))

@section('import_form')
    {!! Form::model($fileUpload, ['route' => ['fileUploads.update', $fileUpload->id], 'method' => 'patch', 'files' => true]) !!}

        <div class="card-body p-4">
            <div class="row">
                @include('file_uploads.fields')
            </div>
        </div>

        <div class="card-footer">
            <a href="{{ route('fileUploads.index') }}" class="btn btn-light ip-btn">
                @lang('crud.cancel')
            </a>
            <button type="submit" class="btn btn-primary ip-btn">
                <i class="fas fa-save mr-2"></i> @lang('crud.save')
            </button>
        </div>

    {!! Form::close() !!}
@endsection
