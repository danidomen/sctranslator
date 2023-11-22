//require('./bootstrap');

$(document).on('submit', '#create-account', '', function(e){
    e.preventDefault();
    e.stopPropagation();
    $.post('/api/create-account', {
        name: $('#account-name').val(),
        copycat: $('#copycat_hash').val()
    },'json').done(function(result){
        if (result.status == 'success') {
            console.log(result);
            $('#account_hash').html(result.message.translation_hash);
            $('#admin_token').html(result.message.admin_token);
            $('#account_url').attr('href', `/edit/en/${result.message.translation_hash}`).html(window.location.origin+'/edit/en/'+result.message.translation_hash);
            $('#account_admin_url').attr('href', `/edit/en/${result.message.translation_hash}/${result.message.admin_token}`).html(window.location.origin+'/edit/en/'+result.message.translation_hash+'/'+result.message.admin_token)
            $('#account_admin_url_btn').attr('href', `/edit/en/${result.message.translation_hash}/${result.message.admin_token}`);
            bootstrap.Modal.getInstance('#createAccountModal').hide();
            bootstrap.Modal.getOrCreateInstance('#dataAccountModal').show();
        } else {
            $('#account_error').html(result.message).removeClass('d-none');
            console.error(result);
        }
    }).fail(function(result){
        console.error(result);
    });
    return false;
});

$(document).on('focus','.translate-input', function(){
    onExpandableTextareaInput({ target:$(this)[0] })
    $(this).removeClass('greenFade error');    
});

$(document).on('click','.translation-bubble', function(){
    $(this).parent().find('textarea').val($(this).find('.text').text());
    $(this).parent().find('textarea').focus();
});

$(document).on('click','#search-example', function(){
    $('#search').val($(this).text()).change();
    $('#search-form').submit();
});

window.getScrollHeight = function(elm){
    var savedValue = elm.value
    elm.value = ''
    elm._baseScrollHeight = elm.scrollHeight;
    elm.value = savedValue
}

window.generatePagination = function(result) {
    if (result.message.links.length > 0) {
        $('.pagination').append(`
            <li class="d-flex align-items-center badge bg-info me-3">
                <div>
                    Total Records ${result.message.total}
                </div>
            </li>
        `);
        result.message.links.forEach(function(link) {
            const extractPageNumber = (text) => {
                const match = text.match(/page=(\d+)/);
                return match ? parseInt(match[1], 10) : parseInt(text);
            };
            $('.pagination').append(`
                <li class="page-item ` + (link.active ? 'active' : '') + `">
                    <a class="page-link" href="#" onclick="executeQuery(` + extractPageNumber(link.url ?? ''+result.message.current_page) + `)">` + link.label + `</a>
                </li>
            `);
        });
    } else {
        $('.pagination').append(`
            <li class="page-item disabled">
                <a class="page-link" href="#">No results</a>
            </li>
        `);
    }
}

window.onExpandableTextareaInput = function({ target:elm }){
    // make sure the input event originated from a textarea and it's desired to be auto-expandable
    if( !elm.classList.contains('autoExpand') || !elm.nodeName == 'TEXTAREA' ) return
    
    var minRows = elm.getAttribute('data-min-rows')|0, rows;
    !elm._baseScrollHeight && getScrollHeight(elm)

    elm.rows = minRows == 0 ?? 1;
    rows = Math.ceil((elm.scrollHeight - elm._baseScrollHeight) / 19);
    elm.rows = rows == 0 ? 1 : rows + 1;
}

window.copyToClipboard = function(element_id) {
    // Obtener el campo de texto
    const textToCopy = document.getElementById(element_id);

    // Copiar el texto seleccionado
    navigator.clipboard.writeText(textToCopy.value).then(function() {
        alert("Text copied to clipboard");
    }).catch(function(err) {
        console.error('No se pudo copiar el texto: ', err);
    });
}

document.addEventListener('input', onExpandableTextareaInput);

