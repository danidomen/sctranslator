<div class="row justify-content-between">
    <div class="h1 col-6">
        <a href="{{route('homepage')}}" title="Homepage">
            <button class="btn btn-primary btn-lg"><i class="las la-home"></i> Homepage</button>
        </a>
    </div>
    <div class="h1 col-6 text-end">
        <a href="{{route('download')}}?locale={{$locale}}&hash={{$hash}}" target="_blank" title="Download INI">
            <button class="btn btn-primary btn-lg"><i class="las la-file-download"></i> Download INI</button>
        </a>
    </div>
</div>