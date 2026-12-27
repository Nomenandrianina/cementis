<?php

namespace App\DataTables;

use App\Models\Importcalendar;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ImportcalendarDataTable extends DataTable
{
    /**
     * Build DataTable class.
     *
     * @param mixed $query Results from query() method.
     * @return \Yajra\DataTables\DataTableAbstract
     */
    public function dataTable($query)
    {
        $dataTable = new EloquentDataTable($query);

        return $dataTable->addColumn('action', 'importcalendars.datatables_actions');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Importcalendar $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Importcalendar $model)
    {
        // Nombre de trajets (lignes import_excel non supprimées) de chaque importation
        return $model->newQuery()
            ->select('import_calendar.*')
            ->selectSub(function ($query) {
                $query->from('import_excel')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('import_excel.import_calendar_id', 'import_calendar.id')
                    ->whereNull('import_excel.deleted_at');
            }, 'nb_trajets');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html()
    {
        return $this->builder()
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->addAction(['width' => '140px', 'printable' => false, 'title' => __('crud.action')])
            ->parameters([
                // Mise en page de la barre d'outils : public/css/datatables-modern.css
                'dom'        => 'lfrtip',
                'stateSave'  => true,
                'processing' => true,
                'pageLength' => 10,
                'order'      => [[0, 'desc']],
                'buttons'    => [],
                'language'   => array_merge((array) __('datatables'), [
                    'sSearch'            => '',
                    'sSearchPlaceholder' => 'Rechercher une importation…',
                ]),
            ]);
    }

    /**
     * Get columns.
     *
     * L'affichage de chaque cellule est géré par public/js/import-table.js (window.ImportTable).
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            'name' => new Column([
                'title'  => __('models/importcalendars.fields.name'),
                'data'   => 'name',
                'render' => 'ImportTable.name(data, type)',
            ]),
            'date_debut' => new Column([
                'title'  => __('models/importcalendars.fields.date_debut'),
                'data'   => 'date_debut',
                'render' => 'ImportTable.date(data, type, false)',
            ]),
            'date_fin' => new Column([
                'title'  => __('models/importcalendars.fields.date_fin'),
                'data'   => 'date_fin',
                'render' => 'ImportTable.date(data, type, false)',
            ]),
            'nb_trajets' => new Column([
                'title'      => 'Trajets',
                'data'       => 'nb_trajets',
                'searchable' => false,
                'orderable'  => false,
                'render'     => 'ImportTable.count(data, type)',
            ]),
            'observation' => new Column([
                'title'  => __('models/importcalendars.fields.observation'),
                'data'   => 'observation',
                'render' => 'ImportTable.text(data, type)',
            ]),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename()
    {
        return 'importcalendars_datatable_' . time();
    }
}
