@extends('layouts.app')

@section('content')
    @include('toolbox', ['locale' => $locale, 'hash' => $hash, 'token_admin' => $token_admin])
    <div class="h1 d-flex align-items-center my-3">
        <div class="d-inline-block me-3">
            <span class="title-flag flag" style="--bg-flag:url(/images/{{$locale}}.svg)"></span>
        </div>
        - Catalog: {{$catalog_name}}
    </div>
    <div class="h3">Filters</div>
    <div class="d-flex gap-3 mb-2 table p-2 align-items-center flex-wrap">
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-all" value="all" checked>
            <label class="form-check-label" for="show-all">
                All
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-empty" value="empty">
            <label class="form-check-label" for="show-empty">
                Empty (Global)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-pending" value="pending">
            <label class="form-check-label" for="show-pending">
                Pending (Yours)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-reviewed" value="reviewed">
            <label class="form-check-label" for="show-reviewed">
                Reviewed
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="download-filtered">
            <label class="form-check-label badge bg-warning" for="download-filtered">
                Download only filtered
            </label>
        </div>
        <div class="form-check">
            <select id="records-order-by" class="form-select" aria-label="Descendant order by">
                <option selected>Descendant order by</option>
                <option value="original">Original</option>
                <option value="local">Local</option>
                <option value="account">Yours</option>
            </select>
        </div>
        
    </div>
    @include('tables.search')
    <nav aria-label="Pagination">
        <ul class="pagination flex-wrap">       
        </ul>
    </nav>
    <div id="records-list" class="table container-fluid">
        <div class="row container-fluid pt-3">
            <div class="col-12 col-md-3 h6">Tag</div>
            <div class="col-12 col-md-8 h6">Translation</div>
            <div class="col-12 col-md-1 h6">Actions</div>
        </div>
        <div id="records-list-body" class="container-fluid">
        </div>
    </div>
    <nav aria-label="Pagination">
        <ul class="pagination flex-wrap">       
        </ul>
    </nav>
@endsection

@section('after_scripts')
<script  type="text/javascript">
    

    $(document).ready(function() {
        executeQuery();
    });

    $(document).on('submit', '#search-form', function(e) {
        e.stopPropagation();
        e.preventDefault();
        changeDownloadLink();
        executeQuery(); 
    });

    $(document).on('click', '.filter-checkbox', function(e) {
        changeDownloadLink();
        executeQuery();
        
    });

    $(document).on('click', '#download-filtered', function(e) {
        changeDownloadLink();
    })

    $(document).on('change', '#records-order-by', function(e){
        executeQuery();
    })

    

    $(document).on('blur','.translate-input', function(){
        const $input = $(this);
        if ($input.val().length > 0) {
            $.post('/set-data', {
                tag : $input.data('tag'),
                value : $input.val(),
                hash : '{{ $hash }}',
                token_admin : '{{ $token_admin }}',
                locale : '{{ $locale }}',
            },'json')
            .done(function(data){
                if (data.status == 'success') {
                    $input.addClass('greenFade');
                    setTimeout(() => {
                        $input.removeClass('greenFade');
                    }, 1000);
                }else{
                    $input.addClass('error');
                    console.error(data);
                }
            })
            .fail(function(data){
                $input.addClass('error');
                console.error(data);
            });
        } 
    });

    function executeQuery(page = 1) {
        $('#records-list #records-list-body').html('');
        $('.pagination').html('');

        $.post('/query-data', {
            hash: '{{ $hash }}',
            token_admin: '{{ $token_admin }}',
            locale : '{{ $locale }}',
            search : $('#search').val(),
            page,
            filters: {
                    'empty' : $('#show-empty').is(':checked'),
                    'pending' : $('#show-pending').is(':checked'),
                    'reviewed' : $('#show-reviewed').is(':checked'),
            },
            orderby: $('#records-order-by').val(),
        }
        , function(result) {
            if (result.status == 'success'){
                result.message.data.forEach(function(record) {
                    $('#records-list #records-list-body').append(`
                    <div class="row">
                        <div class="col-12 col-md-3 original_tag">${record.original_tag}</div>
                        <div class="col-12 col-md-8">
                                <div class="translation-bubble"><span class="flag" style="--bg-flag:url(/images/en.svg)"></span> <span class="text">${record.original_value}</span></div>
                                <div class="translation-bubble"><span class="flag" style="--bg-flag:url(/images/{{ $locale }}.svg)"></span> <span class="text">${record.local_value}</span></div>
                                <textarea data-tag="${record.original_tag}" name="textarea" class="form-control translate-input autoExpand" rows='1' data-min-rows='0'>${record.account_value}</textarea>
                        </div>
                        <div class="d-none d-md-block col-12 col-md-1">
                            <span class="badge bg-primary">${record.original_updated}</span>
                            <span class="badge bg-secondary">${record.local_updated}</span>
                            <span class="badge bg-success">${record.account_updated}</span>
                        </div>
                    </div>
                    `);
                });
                generatePagination(result);
            } else {
                console.error(result);
            }
        },'json');
    }

    function changeDownloadLink(){
        var download_url = $('#base_download_url').val();
        if ($('#download-filtered').is(':checked')) {
            download_url += `&filters[${$('input[name="filter"]:checked').val()}]=true&search=${$('#search').val()}`;
        } 
        $('#download_file').attr('href', download_url);
    }
</script>
@endsection