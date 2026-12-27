/**
 * Zones de dépôt de fichier (resources/views/partials/file_dropzone.blade.php).
 *
 *  - surbrillance pendant le glisser-déposer ;
 *  - affiche le nom et la taille du fichier choisi ;
 *  - refuse les extensions non acceptées (attribut accept) ;
 *  - bouton pour retirer le fichier ;
 *  - active / désactive les boutons [data-requires-file] du même formulaire ;
 *  - affiche l'état "Importation en cours…" sur le bouton à l'envoi.
 */
(function () {
    'use strict';

    function formatSize(bytes) {
        if (bytes < 1024) return bytes + ' o';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1).replace('.', ',') + ' Ko';
        return (bytes / (1024 * 1024)).toFixed(2).replace('.', ',') + ' Mo';
    }

    function initDropzone(zone) {
        var input      = zone.querySelector('.ip-dropzone-input');
        var emptyView  = zone.querySelector('.ip-dropzone-empty');
        var fileView   = zone.querySelector('.ip-dropzone-file');
        var nameEl     = zone.querySelector('[data-file-name]');
        var sizeEl     = zone.querySelector('[data-file-size]');
        var removeBtn  = zone.querySelector('[data-file-remove]');
        var errorBox   = zone.parentNode.querySelector('[data-dropzone-error]');
        var errorText  = errorBox ? errorBox.querySelector('[data-dropzone-error-text]') : null;
        var form       = zone.closest('form');
        var accepted   = (zone.dataset.accept || '').toLowerCase().split(',')
            .map(function (ext) { return ext.trim(); })
            .filter(Boolean);

        function setSubmitEnabled(enabled) {
            if (!form) return;
            form.querySelectorAll('[data-requires-file]').forEach(function (btn) {
                btn.disabled = !enabled;
            });
        }

        function showError(message) {
            if (!errorBox) return;
            errorText.textContent = message;
            errorBox.hidden = !message;
            zone.classList.toggle('is-invalid', !!message);
        }

        function render() {
            var file = input.files && input.files[0];

            if (!file) {
                emptyView.hidden = false;
                fileView.hidden  = true;
                zone.classList.remove('has-file');
                setSubmitEnabled(false);
                return;
            }

            var ext = '.' + file.name.split('.').pop().toLowerCase();
            if (accepted.length && accepted.indexOf(ext) === -1) {
                input.value = '';
                showError('Format non accepté (' + ext + '). Formats acceptés : ' + accepted.join(', ') + '.');
                render();
                return;
            }

            showError('');
            nameEl.textContent = file.name;
            nameEl.title       = file.name;
            sizeEl.textContent = formatSize(file.size);
            emptyView.hidden   = true;
            fileView.hidden    = false;
            zone.classList.add('has-file');
            setSubmitEnabled(true);
        }

        // Surbrillance pendant le glisser-déposer
        ['dragenter', 'dragover'].forEach(function (evt) {
            zone.addEventListener(evt, function () { zone.classList.add('is-dragover'); });
        });
        ['dragleave', 'dragend', 'drop'].forEach(function (evt) {
            zone.addEventListener(evt, function () { zone.classList.remove('is-dragover'); });
        });

        input.addEventListener('change', render);

        removeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            input.value = '';
            showError('');
            render();
        });

        // État "Importation en cours…" sur le bouton d'envoi
        if (form) {
            form.addEventListener('submit', function () {
                form.querySelectorAll('[data-requires-file]').forEach(function (btn) {
                    btn.classList.add('is-loading');
                    btn.disabled = true;
                    var label = btn.querySelector('[data-label]');
                    if (label) label.textContent = 'Importation en cours…';
                });
            });
        }

        render();
    }

    function initAll() {
        document.querySelectorAll('[data-dropzone]').forEach(function (zone) {
            if (zone.dataset.dropzoneReady) return;
            zone.dataset.dropzoneReady = '1';
            initDropzone(zone);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAll);
    } else {
        initAll();
    }
})();
