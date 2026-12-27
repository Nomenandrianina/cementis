@push('third_party_stylesheets')
    @include('layouts.datatables_css')
    <link rel="stylesheet" href="{{ asset('css/user-table.css') }}">
    <link rel="stylesheet" href="{{ asset('css/import-table.css') }}">
@endpush

<div class="alpha-table-card it-table-card">
    <div class="table-responsive p-3">
        {!! $dataTable->table(['width' => '100%', 'class' => 'table alpha-modern-table']) !!}
    </div>
</div>

@push('third_party_scripts')
    @include('layouts.datatables_js')
    <script src="{{ asset('js/import-table.js') }}"></script>
    {!! $dataTable->scripts() !!}
@endpush
