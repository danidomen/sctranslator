@extends('layouts.app')

@section('title', 'Catalog '.$catalog_name.' - '.$locale)

@section('head')
<link rel="canonical" href="/edit/{{$locale}}/{{$hash}}" />
@endsection

@section('content')
    <div class="container">
        @include('toolbox', ['locale' => $locale, 'hash' => $hash])
        <div class="h1 d-flex align-items-center my-3">
            <div class="d-inline-block me-3">
                <span class="title-flag flag" style="--bg-flag:url(/images/{{$locale}}.svg)"></span>
            </div>
            - <h1 class="mb-0 ms-2">Catalog: {{$catalog_name}} - {{$locale}}</h1>
        </div>
        @include('tables.search')
        <nav aria-label="Pagination" class="my-2">
            <ul class="pagination flex-wrap">
                
            </ul>
        </nav>
        <div id="records-list" class="table container-fluid">
            <div class="row container-fluid pt-3">
                <div class="col-12 col-md-3 h6">Tag</div>
                <div class="col-12 col-md-9 h6">Translation</div>
            </div>
            <div id="records-list-body" class="container-fluid">
            </div>
        </div>
        <nav aria-label="Pagination">
            <ul class="pagination flex-wrap">
                
            </ul>
        </nav>
    </div>
@endsection

@section('after_scripts')
<script>
    $(document).ready(function() {
        executeQuery();
    });

    $(document).on('submit', '#search-form', function(e) {
        e.stopPropagation();
        e.preventDefault();
        executeQuery(); 
    });

    function executeQuery(page = 1){
        $('#records-list #records-list-body').html('');
        $('.pagination').html('');
        $.post('/api/query-data', {
            hash: '{{ $hash }}',
            locale : '{{ $locale }}',
            search : $('#search').val(),
            exclude: $('#exclude').val(),
            page
        }
        , function(result) {
            if (result.status == 'success'){
                if (result.message.data.length == 0) {
                    $('#records-list #records-list-body').append(`
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-warning" role="alert">
                                No records found
                            </div>
                        </div>
                    </div>
                    `);
                } else {
                    result.message.data.forEach(function(record) {
                        $('#records-list #records-list-body').append(`
                        <div class="row">
                            <div class="col-12 col-md-3 original_tag">${record.original_tag}</div>
                            <div class="col-12 col-md-9">
                                <div class="translation-bubble">
                                    <span class="text">
                                    ${(record.account_value.length > 0 ? record.account_value : (record.local_value.length > 0 ? record.local_value : record.original_value))}
                                    </span>
                                </div>
                            </div>
                        </div>
                        `);
                    });
                }
                generatePagination(result);
            } else {
                console.error(result);
            }
        },'json');
    }
</script>
@endsection