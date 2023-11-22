<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="uploadModalLabel">Upload File</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="uploadForm" enctype="multipart/form-data">
        <div class="modal-body">
            <div class="alert alert-info">
                <p>You can upload a translation file as a .txt or .ini</p>
                <hr>
                <p class="mb-0">Your file must have the same format as the global.ini (tag=value). Example, this is in each line:</p>
                <div class="alert alert-light fs-7 mt-2">
                  @ui_v_ifcs_esp_hold=E.S.P. - Enable Temporarily (Hold)<br/>
                  AbandonedOutpost_001=Abandoned Outpost<br/>
                  Aciedo_RepUI_Focus=Communication Services<br/>
                  ...<br/>
                  tag=value
                </div>
            </div>
            <input type="hidden" name="locale" value="{{ $locale }}"/>
            <input type="hidden" name="hash" value="{{ $hash }}"/>
            <input type="hidden" name="token_admin" value="{{ $token_admin }}"/>
            <input type="file" name="translationFile" id="translationFile" required/>
            <ul class="fs-7 mt-2">
              <li>Allowed type files: .txt and .ini</li>
              <li>Max upload size 16MB</li>
            </ul>
            <div id="upload_error" class="alert alert-danger d-none" role="alert"></div>
            <div id="upload_success" class="alert alert-success d-none" role="alert"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="uploadFile()">Upload file</button>
        </div>
      </form>
      <div id="upload_loading" class="d-flex align-items-center d-none modal-body">
        <strong role="status">Uploading...</strong>
        <div class="spinner-border ms-auto" aria-hidden="true"></div>
      </div>
    </div>
  </div>
</div>

<script>
function uploadFile() {
    var formData = new FormData($('#uploadForm')[0]);
    $('#upload_error').html('').addClass('d-none');
    $('#upload_success').html('').addClass('d-none');
    $('#upload_loading').removeClass('d-none');
    $('#uploadForm').addClass('d-none');
    $.ajax({
        url: '/api/upload',
        type: 'POST',
        data: formData,
        processData: false, // Importante: no procesar los datos del formulario
        contentType: false, // Importante: no establecer un tipo de contenido
        success: function(response) {
            console.log(response);
            if (response.status == 'success') {
                $('#upload_success').html('Processed '+response.message.count + ' records <br/>Refresh your page to see the results').removeClass('d-none');
            } else {
                $('#upload_error').html(response.message).removeClass('d-none');
            }
        },
        error: function(jqXHR, textStatus, errorThrown) {
            console.log(jqXHR);
            // Si hubo algún error
            $('#upload_error').html(textStatus).removeClass('d-none');
            console.error(textStatus, errorThrown);
        },
        complete: function() { 
          $('#upload_loading').addClass('d-none');
          $('#uploadForm').removeClass('d-none');
        }
    });
}
</script>