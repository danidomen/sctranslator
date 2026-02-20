@extends('layouts.app')

@section('content')
    <div class="text-center mt-4">
        <img src="/logo_sct_512.png" alt="Star Citizen Translator" class="w-auto mx-auto" style="max-height: 300px;">
    </div>
    <h1 class="text-center fs-1 fw-bold mt-4">{{__('global.tool_title')}}</h1>
    <p class="text-center">
        <strong>{{__('global.label_last_english')}}:</strong> <span class="badge bg-primary">{{ '4.6.0-LIVE.11218823' }}</span>
    </p>
    
    <div class="container mt-5">
        <div class="mb-5">
            <div class="h2 text-center">{{__('global.label_how_to')}}</div>
            <div class="text-center flex-wrap alert alert-warning">
                <div class="mb-3">
                    <a target="_blank" class="btn btn-primary" href="https://robertsspaceindustries.com/spectrum/community/SC/forum/1/thread/star-citizen-community-localization-update/6258461">
                        {{__('Official Community Localization Update')}}
                    </a>
                </div>
                <div class="mb-3">
                    <a target="_blank" class="btn btn-primary" href="https://youtu.be/psdsTLBWII8">
                        {{__('global.label_how_to_download_file')}}
                    </a>
                </div>
                <div class="">
                    <a target="_blank" class="btn btn-primary" href="https://youtu.be/kuNCkzrs1v8">
                        {{__('global.label_how_to_make_your_own_translations')}}
                    </a>
                </div>
            </div>
        </div>
    </div>
    <h2 class="text-center fs-2 fw-bold">{{$title}}</h2>
    <div class="container">
        <div class="text-center mt-2 mb-5">
            <a href="https://robertsspaceindustries.com/spectrum/community/SC/forum/1/thread/star-citizen-community-localization-update/6258461" class="h4" target="__blank">
                {{__('global.label_supported_by_cig')}}
            </a>
        </div>
        <div class="flags d-flex gap-5 gap-5 justify-content-center flex-wrap">
            @foreach ($locales as $locale)
                @if ($locale['supported'])
                <a href="{{route('homepage')}}/edit/{{$locale['iso']}}/{{$url}}">
                    <div class="flag {{$locale['translated'] ? '' : 'disabled'}}" style="--bg-flag: url(/images/{{$locale['icon']}}.svg)">
                        <div>{{$locale['name']}}<br>({{$locale['country']}})</div>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
        <div class="text-center mt-5 mb-3">
            <a href="https://robertsspaceindustries.com/spectrum/community/SC/forum/1/thread/star-citizen-community-localization-update/6258461" class="h4" target="__blank">
                {{__('global.label_unsupported_yet')}}
            </a>
            <p>{{__('global.label_unsupported_yet_1')}}</p>
            
        </div>
        <div class="flags d-flex gap-5 gap-5 justify-content-center flex-wrap">
            @foreach ($locales as $locale)
                @if (!$locale['supported'])
                <a href="{{route('homepage')}}/edit/{{$locale['iso']}}/{{$url}}">
                    <div class="flag {{$locale['translated'] ? '' : 'disabled'}}" style="--bg-flag: url(/images/{{$locale['icon']}}.svg)">
                        <div>{{$locale['name']}}<br>({{$locale['country']}})</div>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
        <div class="alert alert-info mt-3">
            {{__('global.info_unsupported_cirillic')}}
        </div>
    </div>
    <div class="container mt-5">
        <div class="pt-5">
            <div class="h2 text-center">Updated from the last 7 days (global translations)</div>
            <div class=" flex-wrap alert alert-light">
                <div class="mb-3">
                    <div class="text-center"> The data is based on the hourly updates from the following repositories: </div>
                    <div class="d-flex">
                        <ul class="m-auto">
                            <li>
                                Global repository (Thanks to <a target="_blank" href="https://robertsspaceindustries.com/citizens/Dymerz">Dymerz</a>): <a style="color:initial;" href="https://github.com/Dymerz/StarCitizen-Localization" target="_blank">https://github.com/Dymerz/StarCitizen-Localization</a>
                            </li>
                            <li>
                                Russian (Thanks to <a target="_blank" href="https://robertsspaceindustries.com/citizens/n1ghter">n1ghter</a>): <a style="color:initial;" href="https://github.com/n1ghter/StarCitizenRu/" target="_blank">https://github.com/n1ghter/StarCitizenRu/</a>
                            </li>
                            <li>
                                Catalan (Thanks to <a target="_blank" href="https://robertsspaceindustries.com/citizens/ildi">ildi</a>): <a style="color:initial;" href="https://github.com/ildirda/Catalanitzador-Star-Citizen/" target="_blank">https://github.com/ildirda/Catalanitzador-Star-Citizen/</a>
                            </li>
                            <li>
                                Ukrainian (Thanks to <a target="_blank" href="https://robertsspaceindustries.com/citizens/VALDEUS">VALDEUS</a>): <a style="color:initial;" href="https://github.com/Vova-Bob/SC_localization_UA/" target="_blank">https://github.com/Vova-Bob/SC_localization_UA/</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row text-center">
                        <div class="col-4"><strong>Language</strong></div>
                        <div class="col-4"><strong>Total updated last 7 days</strong></div>
                        <div class="col-4"><strong>Last change</strong></div>
                        @foreach ($last_global_updated as $record)
                            <div class="col-4"><strong><span class="title-flag flag m-auto mb-1" style="width: 28px; height: 28px; --bg-flag:url('/images/{{ $record->locale }}.svg')">{{ $record->locale }}</span></strong></div>
                            <div class="col-4"><span class="badge bg-primary">{{ $record->no_records }}</span></div>
                            <div class="col-4">{{ $record->last_update }}</div>   
                        @endforeach
                </div>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">Last 10 user custom translations updated</div>
            <div class="text-center flex-wrap alert alert-light">
                <div class="mb-3">
                    If you want some account name change or hide from here please let me know. You can contact with me <a style="color:initial;" target="_blank" href="https://robertsspaceindustries.com/spectrum/messages/">in Spectrum as danidomen</a>
                </div>
                <div class="row">
                        <div class="col-6 col-md-3"><strong>Language</strong></div>
                        <div class="col-6 col-md-3"><strong>Account</strong></div>
                        <div class="col-6 col-md-3"><strong>Reviewed last 7 days</strong></div>
                        <div class="col-6 col-md-3"><strong>Last change</strong></div>
                        @foreach ($last_ten as $record)
                            <div class="col-6 col-md-3"><strong><span class="title-flag flag m-auto mb-1" style="width: 28px; height: 28px; --bg-flag:url('/images/{{ $record->locale }}.svg')">{{ $record->locale }}</span></strong></div>
                            <div class="col-6 col-md-3"><a href="{{route('homepage')}}/edit/{{$record->locale}}/{{$record->translation_hash}}">{{ $record->account_name }}</a></div>
                            <div class="col-6 col-md-3"><span class="badge bg-primary">{{ $record->last_7_days_records }}</span></div>
                            <div class="col-6 col-md-3">{{ $record->last_update }}</div>   
                        @endforeach
                </div>
                <div class="">
                    <a href="{{route('homepage')}}/public-catalogs" class="btn btn-primary btn-lg mt-3">View all public account catalogs</a>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">{{__('global.create_translations_title')}}</div>
            <div class="alert alert-light">
                <div class="text-center alert alert-warning">
                    Please before to create your custom translations catalogue, check the video. If you only want to download a translated file, you don't need to do anything about creating your own translations account.
                    <a target="_blank" class="btn btn-primary mt-3" href="https://youtu.be/kuNCkzrs1v8">
                        {{__('global.label_how_to_make_your_own_translations')}}
                    </a>
                </div>
                <p class="text-center">
                    {{__('global.create_translations_text_1')}}
                    <br><br>
                    {{__('global.create_translations_text_2')}} (<a style="color:initial;" href="https://github.com/Dymerz/StarCitizen-Localization" target="_blank">https://github.com/Dymerz/StarCitizen-Localization</a>) {{__('global.create_translations_text_3')}}
                    <br><br>
                    Once you are confident with your translations, you can ask me to mix with the global ones (<a style="color:initial;" target="_blank" href="https://robertsspaceindustries.com/spectrum/messages/">in Spectrum as danidomen</a>)
                    <br><br>
                    Also if you want a locale to be added please be in touch with me and I have no problem to add it ^^
                </p>
                <div class="text-center">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg">
                        Create Translation Account
                    </a>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">Changelog</div>
            <div class="alert alert-success">
                <ul>
                    <li>
                        2026-02-19
                        <ul class="fs-7 list-disc list-inside">
                            <li>Starting complete Overhaul of the site. Now requires a free account registration to create or edit translations, you can add members to the translation account.</li>
                            <li>Things could be broken, if you find something, please report it to me <a style="color:initial;" target="_blank" href="https://robertsspaceindustries.com/spectrum/messages/">in Spectrum as danidomen</a></li>
                        </ul>
                    </li>
                    <li>
                        2024-08-29
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added Catalan global translation repository (automatic periodical updates)</li>
                            <li>Added Ukrainian global translation repository (automatic periodical updates)</li>
                            <li>Added Russian global translation repository (automatic periodical updates)</li>
                            <li>Added support for 'ua' locale</li>
                            <li>Added support for 'lt' locale</li>
                        </ul>
                    </li>
                    <li>
                        2024-06-26
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added support for 'tr' locale</li>
                        </ul>
                    </li>
                    <li>
                        2023-12-18
                        <ul class="fs-7 list-disc list-inside">
                            <li>Overall site performance was improved as statistics for calculating translation records are now cached on the server</li>
                        </ul>
                    </li>
                    <li>
                        2023-12-05
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added Chinese Simplified global translation</li>
                        </ul>
                    </li>
                    <li>
                        2023-11-21
                        <ul class="fs-7 list-disc list-inside">
                            <li>You can now search or exclude using a specific part of a tag and/or value. Example: <i>tag:ui_weapons value:heal</i></li>
                            <li>Added public catalog list (top ten on homepage and particular page)</li>
                        </ul>
                    </li>
                    <li>
                        2023-11-15
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added direct access to Google Translate & DeepL (as admin) sending the english tranlation to there, so you can have helping hand from that</li>
                            <li>Some other minor improvements & visual tweaks</li>
                        </ul>
                    </li>
                    <li>
                        2023-11-13
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added copycat to generate your own translation catalog based of another existing one that you are viewing. This is located onto the Share button (Public & Admin)</li>
                            <li>Added "Modified" filter (as admin) to know what are the terms modified by CIG vs the locale</li>
                            <li>Added "exclude" feature on search to help to identify the desired term</li>
                            <li>Some other minor improvements</li>
                        </ul>
                    </li>
                    <li>
                        2023-11-04
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added order by dates (as admin)</li>
                            <li>Skipped empty, null or blank values on "Empty" filter for the original English translation (as with this you can see the new ones terms added by CIG)</li>
                            <li>Some refinements and adjustments on automatic global imports</li>
                            <li>Added support for 'ee' locale</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-18
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added download file with filters or search (as admin)</li>
                            <li>Upload process now only update the ones with values changed</li>
                            <li>Global translations updated hourly from the ones from the Dymerz repo</li>
                            <li>Added stats of update global translations to main page</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-15
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added filters on search (as admin)</li>
                            <li>Optimized upload process and throw error message in case of</li>
                            <li>Added share button for admins</li>
                            <li>Added support for 'nl' locale</li>
                            <li>Added 'Thanks to'</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-14
                        <ul class="fs-7 list-disc list-inside">
                            <li>Added upload (for admins) partial or complete .txt .ini as admin in your translation catalog</li>
                            <li>Added support for 'ru' locale</li>
                        </ul>
                    </li>
                    <li>
                        2023-10-13
                        <ul class="fs-7 list-disc list-inside">
                            <li>Initial version released</li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="mt-5">
            <div class="h2 text-center">Thanks to</div>
            <div class="thanks-to alert alert-info">
                <ul class="list-disc list-inside">
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/ildi">ildi</a> for the global Catalan repository <a target="_blank" href="https://github.com/ildirda/Catalanitzador-Star-Citizen/">https://github.com/ildirda/Catalanitzador-Star-Citizen/</a> </li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/VALDEUS">VALDEUS</a> for the global Ukrainian repository <a target="_blank" href="https://github.com/Vova-Bob/SC_localization_UA/">https://github.com/Vova-Bob/SC_localization_UA/</a> </li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/n1ghter">n1ghter</a> for the global Russian repository <a target="_blank" href="https://github.com/n1ghter/StarCitizenRu/">https://github.com/n1ghter/StarCitizenRu/</a> </li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/alicini">Ali Cini</a> for the global Turkish translations</li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/G-Lao">G-Lao</a> for the global Chinese Simplified translations and the awesome Star Citizen Chinese Localization community at <a href="https://starcitizenzw.com/" target="_blank">starcitizenzw.com</a></li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/Nxzzin">[NF] Nxzzin</a> for the global Portuguese translations</li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/nekomiyanono">nekomiyanono</a> for the global Chinese Traditional translations</li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/Dymerz">Dymerz</a> & <a target="_blank" href="https://robertsspaceindustries.com/citizens/IFA-ROBdk97">IFA-ROBdk97</a> for the global.ini translations GitHub repository</li>
                    <li><a target="_blank" href="https://robertsspaceindustries.com/citizens/GattoMatto">Wolverine</a> & <a target="_blank" href="https://robertsspaceindustries.com/citizens/MrRevo">MrRevo</a> for the global Italian translations</li>
                </ul>
            </div>
        </div>
    </div>
@endsection