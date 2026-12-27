@push('third_party_stylesheets')
    <link rel="stylesheet" href="{{ asset('css/import-page.css') }}">
@endpush

<!-- File Upload Field -->
<div class="form-group col-12 mb-0">
    <p class="ip-section-title">Fichier Excel</p>

    @include('partials.file_dropzone', [
        'name'   => 'excel_file',
        'id'     => 'fileUpload',
        'accept' => '.xlsx,.xls,.csv',
        'title'  => 'Glissez-déposez votre fichier ici',
        'hint'   => 'Le fichier est lu automatiquement dès qu\'il est déposé.',
    ])

    <div class="ip-alert ip-alert-success mt-3 mb-0" id="fileUploadStatus" hidden>
        <i class="fas fa-spinner fa-spin"></i>
        <div>Lecture du fichier en cours… vous allez être redirigé vers le paramétrage.</div>
    </div>
</div>
<div class="clearfix"></div>

@push('page_scripts')
<script src="{{ asset('js/file-dropzone.js') }}"></script>
<script>
document.getElementById('fileUpload').addEventListener('change', function () {
    var input = this;

    // On attend que la zone de dépôt ait vérifié l'extension (elle vide le champ si le format est refusé)
    setTimeout(function () {
        var file = input.files[0];
        if (!file) {
            return;
        }

        var status = document.getElementById('fileUploadStatus');
        status.hidden = false;
        $('#overlay').show();
        $('#loader').show();

        var formData = new FormData();
        formData.append('excel_file', file);

        // Envoi du fichier via AJAX
        fetch('{{ route('fileUploads.read') }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.redirect_url) {
                // Redirection vers la page avec les données traitées
                window.location.href = data.redirect_url;
            } else {
                throw new Error('Réponse inattendue du serveur.');
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            status.hidden = true;
            $('#overlay').hide();
            $('#loader').hide();

            var box = document.querySelector('[data-dropzone-error]');
            if (box) {
                box.querySelector('[data-dropzone-error-text]').textContent = 'Le fichier n\'a pas pu être lu. Vérifiez son format puis réessayez.';
                box.hidden = false;
            }
        });
    }, 0);
});
</script>
@endpush
