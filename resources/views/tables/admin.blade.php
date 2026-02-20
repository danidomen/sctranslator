@extends('layouts.app')

@section('title', 'ADMIN: Catalog '.$catalog_name.' - '.$locale)

@section('content')
<div class="container">
    @include('toolbox', ['locale' => $locale, 'hash' => $hash, 'token_admin' => $token_admin])
    <div class="h1 d-flex align-items-center my-3">
        <div class="d-inline-block me-3">
            <span class="title-flag flag" style="--bg-flag:url('/images/{{$locale}}.svg')"></span>
        </div>
        - Catalog: {{$catalog_name}}
    </div>
    <div class="h3">
        Filters 
        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#filtersInfoModal">
            <i class="las la-question-circle"></i>
        </button>
    </div>
    @include('filters-info-modal')
    <div class="d-flex gap-3 mb-2 table p-2 align-items-center flex-wrap">
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-all" value="all" checked>
            <label class="form-check-label" for="show-all">
                All
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-modified" value="modified">
            <label class="form-check-label" for="show-modified">
                Modified (EN vs {{strtoupper($locale)}})
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input filter-checkbox" type="radio" name="filter" id="show-empty" value="empty">
            <label class="form-check-label" for="show-empty">
                Empty (Local {{strtoupper($locale)}})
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
            <select id="records-order-by" class="form-select" aria-label="Descendant order by">
                <option selected>Descendant order by</option>
                <option value="original">Original (EN)</option>
                <option value="local">Local ({{strtoupper($locale)}})</option>
                <option value="account">Yours</option>
            </select>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" value="" id="download-filtered">
            <label class="form-check-label badge bg-warning text-bg-light" for="download-filtered">
                Download only filtered
            </label>
        </div>
    </div>
    @include('tables.search')
    <nav aria-label="Pagination" class="mt-3 mb-2">
        <ul class="pagination flex-wrap">       
        </ul>
    </nav>
    <div id="records-list" class="table container-fluid">
        <div class="container-fluid pt-3">
            <div class="row">
                <div class="col-12 col-md-3 h6">Tag</div>
                <div class="col-12 col-md-7 h6">Translation</div>
                <div class="d-none d-xl-block col-12 col-md-1 h6">Dates</div>
                <div class="d-none d-md-block col-12 col-md-1 h6">Actions</div>
            </div>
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

    $(document).on('click', '.trl-srv', function(e){
        goToTranslationLink($(this).parents('.row').find('span.text').first().html(), $(this).data('type'));
    })

    $(document).on('click', '.txt-uplower', function(e){
        const $input = $(this).parents('.row').find('.translate-input').first();
        if ($input.val().length == 0) {
            var localValue = $(this).parents('.row').find('.loc-trs .text').first().html();
            var originalValue = $(this).parents('.row').find('.ori-trs .text').first().html();
            $input.val(localValue.length ? localValue : originalValue);
        }
        if ($(this).data('actual') == 'lower') {
            $input.val($input.val().toUpperCase());
            $(this).data('actual', 'upper');
        } else {
            $input.val($input.val().toLowerCase());
            $(this).data('actual', 'lower');
        }
        $input.focus();
    })

    

    $(document).on('blur','.translate-input', function(){
        const $input = $(this);
        if ($input.val().length > 0) {
            $.post('/api/set-data', {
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

        $.post('/api/query-data', {
            hash: '{{ $hash }}',
            token_admin: '{{ $token_admin }}',
            locale : '{{ $locale }}',
            search : $('#search').val(),
            exclude: $('#exclude').val(),
            page,
            filters: {
                    'empty' : $('#show-empty').is(':checked'),
                    'pending' : $('#show-pending').is(':checked'),
                    'reviewed' : $('#show-reviewed').is(':checked'),
                    'modified' : $('#show-modified').is(':checked'),
            },
            orderby: $('#records-order-by').val(),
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
                            <div class="col-12 col-md-3 original_tag" r-original="${record.id_ori}" r-local="${record.id_loc}" r-account="${record.id_acc}">${record.original_tag}</div>
                            <div class="col-12 col-md-7">
                                    <div class="translation-bubble ori-trs"><span class="flag" style="--bg-flag:url(/images/en.svg)"></span> <span class="text">${record.original_value}</span></div>
                                    <div class="translation-bubble loc-trs"><span class="flag" style="--bg-flag:url(/images/{{ $locale }}.svg)"></span> <span class="text">${record.local_value}</span></div>
                                    <textarea data-tag="${record.original_tag}" name="textarea" class="form-control translate-input autoExpand" rows='1' data-min-rows='0'>${record.account_value}</textarea>
                            </div>
                            <div class="d-none d-xl-block col-12 col-md-1 record-dates">
                                <span class="badge bg-primary">${record.original_updated}</span>
                                <span class="badge bg-secondary">${record.local_updated}</span>
                                <span class="badge bg-success">${record.account_updated}</span>
                            </div>
                            <div class="d-none d-md-block col-12 col-md-1">
                                <button class="trl-srv btn btn-primary btn-sm d-flex align-items-center mb-2 p-0 px-1" data-type="google"><i class="fs-4 las la-language"></i> Google</button>
                                <button class="trl-srv btn btn-primary btn-sm d-flex align-items-center mb-2 p-0 px-1" data-type="deepl"><i class="fs-4 las la-language"></i> DeepL</button>
                                <button class="txt-uplower btn btn-primary btn-sm d-flex align-items-center p-0 px-1" data-actual="lower"><i class="fs-4 las la-text-height"></i>ransform</button>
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

    function changeDownloadLink(){
        var download_url = $('#base_download_url').val();
        if ($('#download-filtered').is(':checked')) {
            download_url += `&filters[${$('input[name="filter"]:checked').val()}]=true&search=${$('#search').val()}`;
        } 
        $('#download_file').attr('href', download_url);
    }

    function goToTranslationLink(text, service){
        
        text = encodeURIComponent(text);
        text = text.replace(/%26amp%3B/g, "%26")
        var url =  `https://translate.google.es/?sl=en&tl={{strtolower($locale)}}&text=${text}&op=translate`; 
        if (service == 'deepl') {
            text = text.replace(/%7C/g, "%5C%7C")
            url = `https://www.deepl.com/translator#en/{{strtolower($locale)}}/${text}`;
        }
        window.open(url, '_blank'); 
    }
</script>
@endsection