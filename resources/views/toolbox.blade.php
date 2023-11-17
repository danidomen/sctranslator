<div class="d-flex justify-content-between flex-wrap">
    <div>
        <a href="{{route('homepage')}}" title="Homepage">
            <button class="btn btn-primary btn-lg"><i class="las la-home"></i> Homepage</button>
        </a>
    </div>
    <div>
        <input type="hidden" name="base_download_url" id="base_download_url" value="{{route('download')}}?locale={{$locale}}&hash={{$hash}}">
        <a href="{{route('download')}}?locale={{$locale}}&hash={{$hash}}" id="download_file" target="_blank" title="Download INI">
            <button class="btn btn-primary btn-lg"><i class="las la-file-download"></i> Download INI</button>
        </a>
    </div>
    @if(isset($token_admin) && $token_admin)
    <div>
        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#uploadModal">
            <i class="las la-file-upload"></i> Upload INI
        </button>
    </div>
    @endif
    <div>
        <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#shareAccountModal">
            <i class="las la-share-alt-square"></i> Share
        </button>
    </div>
</div>

<div class="text-start">
    @if(isset($token_admin) && $token_admin)
        @include('upload-modal', ['locale' => $locale, 'hash' => $hash, 'token_admin' => $token_admin])
    @endif
        @include('share-modal', ['locale' => $locale, 'hash' => $hash, 'token_admin' => $token_admin])
</div>
