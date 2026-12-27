{!! Form::open(['route' => ['importcalendars.destroy', $id], 'method' => 'delete']) !!}
<div class="it-actions">
    @can('import_excels.detail_liste_importation')
        <a href="{{ route('import_excels.detail_liste_importation', $id) }}" class="it-action it-action-view" title="Voir le détail">
            <i class="fas fa-eye"></i>
        </a>
    @endcan

    @can('importcalendars.edit')
        <a href="{{ route('importcalendars.edit', $id) }}" class="it-action it-action-edit" title="Modifier">
            <i class="fas fa-pen"></i>
        </a>
    @endcan

    @can('importcalendars.destroy')
        {!! Form::button('<i class="fas fa-trash-alt"></i>', [
            'type' => 'submit',
            'class' => 'it-action it-action-delete',
            'title' => 'Supprimer',
            'onclick' => 'return confirm("'.__('crud.are_you_sure').'")'
        ]) !!}
    @endcan
</div>
{!! Form::close() !!}
