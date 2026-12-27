{!! Form::open(['route' => ['importExcels.destroy', $id], 'method' => 'delete']) !!}
<div class="it-actions">
    @can('importExcels.show')
        <a href="{{ route('importExcels.show', $id) }}" class="it-action it-action-view" title="Voir">
            <i class="fas fa-eye"></i>
        </a>
    @endcan
    @can('importExcels.edit')
        <a href="{{ route('importExcels.edit', $id) }}" class="it-action it-action-edit" title="Modifier">
            <i class="fas fa-pen"></i>
        </a>
    @endcan
    @can('importExcels.destroy')
        {!! Form::button('<i class="fas fa-trash-alt"></i>', [
            'type' => 'submit',
            'class' => 'it-action it-action-delete',
            'title' => 'Supprimer',
            'onclick' => 'return confirm("'.__('crud.are_you_sure').'")'
        ]) !!}
    @endcan
</div>
{!! Form::close() !!}
