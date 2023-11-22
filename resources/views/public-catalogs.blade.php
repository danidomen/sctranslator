@extends('layouts.app')

@section('title', 'Public Account Catalog translations')

@section('content')
<div class="d-flex justify-content-between flex-wrap">
    <div>
        <a href="{{route('homepage')}}" title="Homepage">
            <button class="btn btn-primary btn-lg"><i class="las la-home"></i> Homepage</button>
        </a>
    </div>
</div>
<div class="container">
    <h1 class="text-center">Public Account Catalog translations</h1>
    <div class="mt-5">
        <div class="text-center flex-wrap alert alert-light">
            <div class="mb-3">
                If you want some account name change or hide from here please let me know. You can contact with me <a style="color:initial;" target="_blank" href="https://robertsspaceindustries.com/spectrum/messages/member/12280">in Spectrum as danidomen</a>
            </div>
            <div class="row">
                    <div class="col-6 col-md-3"><strong>Language</strong></div>
                    <div class="col-6 col-md-3"><strong>Account</strong></div>
                    <div class="col-6 col-md-3"><strong>Reviewed records</strong></div>
                    <div class="col-6 col-md-3"><strong>Last change</strong></div>
                    @foreach ($catalogs as $record)
                        <div class="col-6 col-md-3"><strong><span class="title-flag flag m-auto mb-1" style="width: 28px; height: 28px; --bg-flag:url('/images/{{ $record->locale }}.svg')">{{ $record->locale }}</span></strong></div>
                        <div class="col-6 col-md-3"><a href="{{route('homepage')}}/edit/{{$record->locale}}/{{$record->translation_hash}}">{{ $record->account_name }}</a></div>
                        <div class="col-6 col-md-3"><span class="badge bg-primary">{{ $record->no_records }}</span></div>
                        <div class="col-6 col-md-3">{{ $record->last_update }}</div>   
                    @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
