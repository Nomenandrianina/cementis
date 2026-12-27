{{--
    Zone de dépôt de fichier moderne (glisser-déposer ou clic).

    Le vrai <input type="file"> couvre toute la zone : le clic ouvre l'explorateur et le dépôt
    d'un fichier est géré nativement par le navigateur. Le formulaire reçoit donc exactement le
    même champ qu'avant (même name, même id), sans changement côté contrôleur.

    Paramètres :
      - name   : nom du champ (défaut : excel_file)
      - id     : id du champ (défaut : = name)
      - accept : extensions acceptées (défaut : .xlsx,.xls)
      - title  : texte principal
      - hint   : texte secondaire
--}}
@php
    $dzName   = $name   ?? 'excel_file';
    $dzId     = $id     ?? $dzName;
    $dzAccept = $accept ?? '.xlsx,.xls';
    $dzTitle  = $title  ?? 'Glissez-déposez votre fichier Excel ici';
    $dzHint   = $hint   ?? null;
    $dzExts   = array_filter(array_map('trim', explode(',', $dzAccept)));
@endphp

<div class="ip-dropzone {{ $errors->has($dzName) ? 'is-invalid' : '' }}" data-dropzone data-accept="{{ $dzAccept }}">
    <input type="file" name="{{ $dzName }}" id="{{ $dzId }}" accept="{{ $dzAccept }}" class="ip-dropzone-input" aria-label="{{ $dzTitle }}">

    {{-- État vide --}}
    <div class="ip-dropzone-empty">
        <div class="ip-dropzone-icon">
            <i class="fas fa-cloud-upload-alt"></i>
        </div>
        <p class="ip-dropzone-title">{{ $dzTitle }}</p>
        <p class="ip-dropzone-sub">ou <span class="ip-dropzone-link">parcourez vos fichiers</span></p>
        <div class="ip-dropzone-exts">
            @foreach($dzExts as $ext)
                <span class="ip-ext">{{ $ext }}</span>
            @endforeach
        </div>
        @if($dzHint)
            <p class="ip-dropzone-hint">{{ $dzHint }}</p>
        @endif
    </div>

    {{-- Fichier sélectionné --}}
    <div class="ip-dropzone-file" hidden>
        <div class="ip-file-icon">
            <i class="fas fa-file-excel"></i>
        </div>
        <div class="ip-file-info">
            <p class="ip-file-name" data-file-name></p>
            <p class="ip-file-meta">
                <span data-file-size></span>
                <span class="ip-file-ok"><i class="fas fa-check-circle"></i> Prêt à être importé</span>
            </p>
        </div>
        <button type="button" class="ip-file-remove" data-file-remove title="Retirer le fichier">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<div class="ip-dropzone-error" data-dropzone-error {{ $errors->has($dzName) ? '' : 'hidden' }}>
    <i class="fas fa-exclamation-circle"></i>
    <span data-dropzone-error-text>{{ $errors->first($dzName) }}</span>
</div>
