/**
 * Modernise automatiquement TOUS les tableaux Yajra DataTables de l'application.
 *
 * Chargé par resources/views/layouts/datatables_js.blade.php, juste après DataTables et
 * avant les scripts générés par Yajra ($dataTable->scripts()).
 *
 * Pour chaque tableau, au moment de son initialisation (événement preInit.dt) :
 *  - ajoute .dt-modern sur le conteneur et .dt-modern-table sur le <table>
 *    (le style est dans public/css/datatables-modern.css) ;
 *  - retire table-bordered / table-striped ;
 *  - place le tableau dans un conteneur à défilement horizontal si besoin ;
 *  - remplace le libellé "Rechercher :" par un champ avec placeholder.
 * À chaque affichage (draw.dt), les cellules vides reçoivent .dt-empty (affiche "—").
 */
(function ($) {
    'use strict';

    if (!$ || !$.fn || !$.fn.dataTable) {
        return;
    }

    // Indicateur "Traitement en cours…" par défaut (si le tableau ne précise rien)
    $.extend($.fn.dataTable.defaults, {
        processing: true
    });

    $(document).on('preInit.dt', function (e, settings) {
        var $wrapper = $(settings.nTableWrapper);
        var $table   = $(settings.nTable);

        if ($wrapper.hasClass('dt-modern')) {
            return;
        }

        $wrapper.addClass('dt-modern');
        $table.removeClass('table-bordered table-striped').addClass('dt-modern-table');

        // Défilement horizontal pour les tableaux larges (sauf si DataTables ou Bootstrap le gère déjà)
        var hasScrollX = settings.oScroll && settings.oScroll.sX;
        if (!hasScrollX && !$table.hasClass('table-responsive') && !$table.parent().hasClass('dt-modern-scroll')) {
            $table.wrap('<div class="dt-modern-scroll"></div>');
        }

        // Recherche : on garde seulement le champ, avec un placeholder
        var $filter = $wrapper.find('.dataTables_filter');
        var $input  = $filter.find('input');
        $filter.find('label').contents().filter(function () {
            return this.nodeType === 3; // nœuds texte ("Rechercher :")
        }).remove();
        if (!$input.attr('placeholder')) {
            $input.attr('placeholder', 'Rechercher…');
        }
    });

    $(document).on('draw.dt', function (e, settings) {
        $(settings.nTable).find('> tbody > tr > td').each(function () {
            var empty = this.children.length === 0 && $.trim(this.textContent) === '';
            this.classList.toggle('dt-empty', empty && !this.classList.contains('dataTables_empty'));
        });
    });
})(window.jQuery);
