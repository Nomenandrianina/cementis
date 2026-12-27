/**
 * Rendu des cellules des tableaux Yajra "Liste des importations" et "Détails d'une importation".
 *
 * Chaque fonction est appelée par l'option `render` d'une colonne (voir ImportcalendarDataTable
 * et ImportExcelDataTable). Pour le tri / la recherche / l'export (type !== 'display'), on
 * renvoie la valeur brute : seul l'affichage est décoré.
 *
 * Les valeurs reçues sont déjà échappées côté serveur (config datatables.columns.escape = '*'),
 * on ne les ré-échappe donc pas ici.
 */
window.ImportTable = (function () {
    'use strict';

    var EMPTY = '<span class="it-empty">—</span>';

    function isEmpty(value) {
        return value === null || value === undefined || String(value).trim() === '';
    }

    function parseDate(value) {
        if (typeof moment === 'undefined') {
            return null;
        }
        var m = moment(value, ['YYYY-MM-DD HH:mm:ss', 'YYYY-MM-DD', moment.ISO_8601], true);
        if (!m.isValid()) {
            m = moment(value);
        }
        return m.isValid() ? m : null;
    }

    return {
        /** Nom d'une importation (ex : "Planning Novembre 2026") */
        name: function (data, type) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;
            return '<span class="it-name"><span class="it-name-icon"><i class="fas fa-file-excel"></i></span>' + data + '</span>';
        },

        /** Date, avec ou sans heure */
        date: function (data, type, withTime) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;

            var m = parseDate(data);
            if (!m) return data;

            var html = '<span class="it-date"><i class="far fa-calendar-alt"></i>' + m.format('DD/MM/YYYY') + '</span>';
            if (withTime) {
                html += '<span class="it-time"><i class="far fa-clock"></i>' + m.format('HH:mm') + '</span>';
            }
            return '<span class="it-datetime">' + html + '</span>';
        },

        /** Immatriculation du camion, façon plaque */
        truck: function (data, type) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;
            return '<span class="it-plate"><i class="fas fa-truck"></i>' + data + '</span>';
        },

        /** Numéro de badge du chauffeur */
        badge: function (data, type) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return '<span class="it-chip it-chip-muted"><i class="fas fa-user-slash"></i>Sans badge</span>';
            return '<span class="it-chip it-chip-badge"><i class="fas fa-id-badge"></i>' + data + '</span>';
        },

        /**
         * Liste de valeurs fusionnées par CleanCalendar ("D016 + D004", "Ibity + Ambatomirahavavy") :
         * chaque valeur devient une petite étiquette.
         */
        tags: function (data, type, variant) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;

            var css = 'it-tag' + (variant ? ' it-tag-' + variant : '');
            return '<span class="it-tags">' + String(data).split(' + ').map(function (value) {
                return '<span class="' + css + '">' + value.trim() + '</span>';
            }).join('') + '</span>';
        },

        /** Valeur numérique (ex : délai de route) */
        number: function (data, type, suffix) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;
            return '<span class="it-number">' + data + (suffix ? ' <small>' + suffix + '</small>' : '') + '</span>';
        },

        /** Nombre de trajets d'une importation */
        count: function (data, type) {
            if (type !== 'display') return data;
            var n = parseInt(data, 10) || 0;
            return '<span class="it-count' + (n === 0 ? ' it-count-zero' : '') + '"><i class="fas fa-route"></i>' + n + '</span>';
        },

        /** Texte libre (observation, marché…) */
        text: function (data, type) {
            if (type !== 'display') return data;
            if (isEmpty(data)) return EMPTY;
            return '<span class="it-text" title="' + data + '">' + data + '</span>';
        }
    };
})();
