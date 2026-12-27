<?php

namespace App\DataTables;

use App\Models\ImportExcel;
use Yajra\DataTables\Services\DataTable;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ImportExcelDataTable extends DataTable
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

        return $dataTable->addColumn('action', 'import_excels.datatables_actions');
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\ImportExcel $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(ImportExcel $model)
    {
        $import_calendar_id = request()->route('id');

        if($import_calendar_id ==null ){
            return $model->newQuery();
        }else{
             // Filtrer les données par import_calendar_id
            return $model->newQuery()->where('import_calendar_id', $import_calendar_id);
        }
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
                // Mise en page de la barre d'outils et icônes des boutons : public/css/datatables-modern.css
                'dom'        => 'Blfrtip',
                'stateSave'  => true,
                'processing' => true,
                'pageLength' => 10,
                'order'      => [[0, 'desc']],
                'buttons'    => [
                    'excel', 'csv', 'print',
                ],
                'language'   => array_merge((array) __('datatables'), [
                    'sSearch'            => '',
                    'sSearchPlaceholder' => 'Camion, badge, adresse…',
                ]),
            ]);
    }

    /**
     * Get columns.
     *
     * L'affichage de chaque cellule est géré par public/js/import-table.js (window.ImportTable).
     * L'export Excel / CSV garde les valeurs brutes.
     *
     * @return array
     */
    protected function getColumns()
    {
        return [
            'name_importation' => new Column([
                'title'  => __('models/importExcels.fields.name_importation'),
                'data'   => 'name_importation',
                'render' => 'ImportTable.text(data, type)',
            ]),
            // 'rfid_chauffeur' => new Column(['title' => __('models/importExcels.fields.rfid_chauffeur'), 'data' => 'rfid_chauffeur']),
            'camion' => new Column([
                'title'  => __('models/importExcels.fields.camion'),
                'data'   => 'camion',
                'render' => 'ImportTable.truck(data, type)',
            ]),
            'badge_chauffeur' => new Column([
                'title'  => __('models/importExcels.fields.badge_chauffeur'),
                'data'   => 'badge_chauffeur',
                'render' => 'ImportTable.badge(data, type)',
            ]),
            'date_debut' => new Column([
                'title'  => __('models/importExcels.fields.date_debut'),
                'data'   => 'date_debut',
                'render' => 'ImportTable.date(data, type, true)',
            ]),
            'date_fin' => new Column([
                'title'  => __('models/importExcels.fields.date_fin'),
                'data'   => 'date_fin',
                'render' => 'ImportTable.date(data, type, true)',
            ]),
            'delais_route' => new Column([
                'title'  => __('models/importExcels.fields.delais_route'),
                'data'   => 'delais_route',
                'render' => 'ImportTable.number(data, type)',
            ]),
            'sigdep_reel' => new Column([
                'title'  => __('models/importExcels.fields.sigdep_reel'),
                'data'   => 'sigdep_reel',
                'render' => 'ImportTable.tags(data, type, "code")',
            ]),
            'marche' => new Column([
                'title'  => __('models/importExcels.fields.marche'),
                'data'   => 'marche',
                'render' => 'ImportTable.text(data, type)',
            ]),
            'adresse_livraison' => new Column([
                'title'  => __('models/importExcels.fields.adresse_livraison'),
                'data'   => 'adresse_livraison',
                'render' => 'ImportTable.tags(data, type, "address")',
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
        return 'import_excels_datatable_' . time();
    }
}
