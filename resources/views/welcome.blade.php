@extends('layouts.app')

@section('content')
    <h1 class="text-center">Star Citizen Translation Tool</h1>
    <p class="text-center">
        Latest english version: v3.20.0
    </p>
    <h2 class="text-center">{{$title}}</h2>
    <div class="container">
        <div class="flags d-flex gap-5 gap-5 justify-content-center flex-wrap">
            <a href="{{route('homepage')}}/edit/en/{{$url}}">
                <div class="flag" style="--bg-flag: url(/images/en.svg)">
                    <div>English</div>
                </div>
            </a>

            <a href="{{route('homepage')}}/edit/de/{{$url}}">
            <div class="flag" style="--bg-flag: url(/images/de.svg)">
                <div>German<br>(Germany)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/pl/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/pl.svg)">
                <div>Polish<br>(Poland)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/fr/{{$url}}">
            <div class="flag" style="--bg-flag: url(/images/fr.svg)">
                <div>French<br>(France)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/es/{{$url}}">
                <div class="flag" style="--bg-flag: url(/images/es.svg)">
                    <div>Spanish (Spain)</div>
                </div>
            </a>
            <a href="{{route('homepage')}}/edit/es_mx/{{$url}}">
                <div class="flag" style="--bg-flag: url(/images/es_mx.svg)">
                    <div>Spanish<br>(Latin America)</div>
                </div>
            </a>

            <a href="{{route('homepage')}}/edit/br/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/br.svg)">
                <div>Portuguese<br>(Brazil)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/it/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/it.svg)">
                <div>Italian<br>(Italy)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/kr/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/kr.svg)">
                <div>Korean<br>(South Korea)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/jp/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/jp.svg)">
                <div>Japanese<br>(Japan)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/cn_simplied/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}"" style="--bg-flag: url(/images/cn.svg)">
                <div>Chinese<br>(Simplied)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/cn_traditional/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/cn.svg)">
                <div>Chinese<br>(Traditional)</div>
            </div>
            </a>
        </div>
    </div>
    <div class="container mt-5">
        @if ($token_admin == '')
        <div>
            <p class="text-center">
                You can create your own translations to any language, you can create your free account (no email required).
                <br><br>
                If any language have a global translation (https://github.com/Dymerz/StarCitizen-Localization) the translation appear on the corresponding language.
            </p>
            @include('account-modal')
        </div>
        @endif
    </div>
@endsection