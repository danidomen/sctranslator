@extends('layouts.app')

@section('content')
    <h1 class="text-center">Star Citizen Translation Tool</h1>
    <p class="text-center">
        Latest english version: v3.20.0
    </p>
    <h2 class="text-center">{{$title}}</h2>
    <div class="container">
        <div class="text-center mt-5 mb-3">
            <a href="https://robertsspaceindustries.com/comm-link//19456-Star-Citizen-Alpha-3200" class="h3" target="__blank">
                Supported by CIG (by v3.20.0b)
            </a>
        </div>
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
                    <div>Spanish<br>(Spain)</div>
                </div>
            </a>
            <a href="{{route('homepage')}}/edit/es_mx/{{$url}}">
                <div class="flag" style="--bg-flag: url(/images/es_mx.svg)">
                    <div>Spanish<br>(Latin America)</div>
                </div>
            </a>

            <a href="{{route('homepage')}}/edit/br/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/br.svg)">
                <div>Portuguese<br>(Brazil)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/it/{{$url}}">
            <div class="flag" style="--bg-flag: url(/images/it.svg)">
                <div>Italian<br>(Italy)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/kr/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/kr.svg)">
                <div>Korean<br>(South Korea)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/jp/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/jp.svg)">
                <div>Japanese<br>(Japan)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/cn_simplified/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/cn.svg)">
                <div>Chinese<br>(Simplified)</div>
            </div>
            </a>

            <a href="{{route('homepage')}}/edit/cn_traditional/{{$url}}">
            <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/cn.svg)">
                <div>Chinese<br>(Traditional)</div>
            </div>
            </a>
        </div>
        <div class="text-center mt-5 mb-3">
            <a href="https://robertsspaceindustries.com/comm-link//19456-Star-Citizen-Alpha-3200" class="h3" target="__blank">
                Unsupported in-game yet (by v3.20.0b)
            </a>
        </div>
        <div class="flags d-flex gap-5 gap-5 justify-content-center flex-wrap">
            <a href="{{route('homepage')}}/edit/ru/{{$url}}">
                <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/ru.svg)">
                    <div>Russian<br>(Russia)</div>
                </div>
            </a>

            <a href="{{route('homepage')}}/edit/nl/{{$url}}">
                <div class="flag {{$token_admin != '' ? '' : 'disabled'}}" style="--bg-flag: url(/images/nl.svg)">
                    <div>Dutch<br>(Netherlands)</div>
                </div>
            </a>
        </div>
    </div>
    <div class="container mt-5">
        @if ($token_admin == '')
        <div>
            <div class="h2 text-center">Create your translation catalog</div>
            <div class="alert alert-light">
                <p class="text-center">
                    To create your own translations to any language, you can create your free account (no email required).
                    <br><br>
                    If any language have a global translation (<a style="color:initial;" href="https://github.com/Dymerz/StarCitizen-Localization" target="_blank">https://github.com/Dymerz/StarCitizen-Localization</a>) the translation appear on the corresponding language as a starting point.
                    <br><br>
                    Once you are confident with your translations, you can ask me to mix with the global ones (<a style="color:initial;" href="https://robertsspaceindustries.com/spectrum/messages/member/12280">in Spectrum as danidomen</a>)
                    <br><br>
                    Also if you want a locale to be added please be in touch with me and I have no problem to add it ^^
                </p>
                @include('account-modal')
            </div>
        </div>
        @endif
        <div class="mt-5">
            <div class="h2 text-center">How to</div>
            <div class="d-flex gap-5 gap-5 justify-content-center flex-wrap alert alert-warning">
                <a target="_blank" class="btn btn-primary" href="https://www.loom.com/share/930f0f7779ee47ca95855db84b145e4e">
                    Download any language file (global or for custom translations accounts) & apply to the game
                </a>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">Changelog</div>
            <div class="alert alert-success">
                <ul>
                    <li>
                        2023-10-15
                        <ul class="fs-7">
                            <li>Added filters on search (as admin)</li>
                            <li>Optimized upload process and throw error message in case of</li>
                            <li>Added share button for admins</li>
                            <li>Added support for 'nl' locale</li>
                            <li>Added 'Thanks to'</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-14
                        <ul class="fs-7">
                            <li>Added upload (for admins) partial or complete .txt .ini as admin in your translation catalog</li>
                            <li>Added support for 'ru' locale</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-13
                        <ul class="fs-7">
                            <li>Initial version released</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">Thanks to</div>
            <div class="thanks-to alert alert-info">
                <ul>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/Dymerz">Dymerz</a> & <a target="_blank" href="https://robertsspaceindustries.com/citizens/IFA-ROBdk97">IFA-ROBdk97</a> for the global.ini translations GitHub repository</li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/GattoMatto">Wolverine</a> & <a target="_blank" href="https://robertsspaceindustries.com/citizens/MrRevo">MrRevo</a> for the global Italian translations</li>
                </ul>
            </div>
        </div>
    </div>
@endsection