<div class="modal fade" id="shareAccountModal" tabindex="-1" aria-labelledby="shareAccountModalLabel" aria-hidden="true" style="--bs-modal-width:1024px">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="shareAccountModalLabel">Share Translations</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
            <div class="alert alert-info">
                <h4 class="alert-heading">Share this work!</h4>
                <p>You can share this translations with others by clicking the button below.</p>
                @if(isset($token_admin) && $token_admin)
                <hr>
                <p class="mb-0">Also, if you are part of a team you can share with them the Admin URL and start working together.</p>
                @endif
            </div>
            <p> 
                Public URL to this translation
                <input type="hidden" id="share_public_url" value="{{url('/edit')}}/{{$locale}}/{{$hash}}">
                <br/>
                <div class="badge bg-primary w-100 overflow-auto">{{url('/edit')}}/{{$locale}}/{{$hash}}</div>
                <button class="btn btn-primary" data-bs-dismiss="modal" onclick="copyToClipboard('share_public_url')">
                    <i class="las la-clipboard"></i>Copy to clipboard
                </button>
            </p>
            @if(isset($token_admin) && $token_admin)
            <p>
                Admin URL to this translation
                <input type="hidden" id="share_admin_url" value="{{url('/edit')}}/{{$locale}}/{{$hash}}/{{$token_admin}}">
                <br/>
                <div class="badge bg-primary w-100 overflow-auto">{{url('/edit')}}/{{$locale}}/{{$hash}}/{{$token_admin}}</div>
                <button class="btn btn-primary" data-bs-dismiss="modal" onclick="copyToClipboard('share_admin_url')">
                    <i class="las la-clipboard"></i>Copy to clipboard
                </button>
            </p>
            @endif
            <hr>
            <p>
                <input type="hidden" id="copycat_hash" value="{{$hash}}">
                Create new catalog from this one
                <br/>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createAccountModal">
                    <i class="las la-copy"></i>Copycat catalog
                </button>
            </p>
        </div>
    </div>
  </div>
</div>
@include('account-modal')