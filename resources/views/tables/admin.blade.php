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
    <div class="d-flex gap-3 mb-2">
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="checkbox" value="" id="show-empty">
            <label class="form-check-label" for="show-empty">
                Empty (Global)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="checkbox" value="" id="show-pending">
            <label class="form-check-label" for="show-pending">
                Pending (Yours)
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="checkbox" value="" id="show-reviewed">
            <label class="form-check-label" for="show-reviewed">
                Reviewed
            </label>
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
        executeQuery(); 
    });

    $(document).on('click', '.filter-checkbox', function(e) {
        executeQuery();
    });

    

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
            }
        }
        , function(result) {
            if (result.status == 'success'){
                result.message.data.forEach(function(record) {
                    $('#records-list #records-list-body').append(`
                    <div class="row">
                        <div class="col-12 col-md-3 original_tag">` + record.original_tag + `</div>
                        <div class="col-12 col-md-8">
                                <div class="translation-bubble"><span class="flag" style="--bg-flag:url(/images/en.svg)"></span> <span class="text">` + record.original_value + `</span></div>
                                <div class="translation-bubble"><span class="flag" style="--bg-flag:url(/images/{{ $locale }}.svg)"></span> <span class="text">` + record.local_value + `</span></div>
                                <textarea data-tag="` + record.original_tag + `" name="textarea" class="form-control translate-input autoExpand" rows='1' data-min-rows='0'>` + record.account_value + `</textarea>
                        <div>
                        <div class="col-12 col-md-1">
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
</script>
@endsection