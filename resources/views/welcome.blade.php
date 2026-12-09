@extends('layouts.app')

@section('content')

    <!-- Modal -->
{{--    <div id="summerModal" class="modal" tabindex="-1">--}}
{{--        <div class="modal-dialog">--}}
{{--            <div class="modal-content">--}}
{{--                <div class="modal-header">--}}
{{--                    <h5 class="modal-title">Breaking Ground Dance Center</h5>--}}
{{--                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>--}}
{{--                </div>--}}
{{--                <div class="modal-body">--}}
{{--                    <video style="height: auto; width: 100%;" src="images/if-you-let-me-dance.mp4" controls="" poster="/images/if-you-let-me-dance-poster.png" type="video/mp4">--}}
{{--                    </video>--}}
{{--                    <div class="d-flex justify-content-center my-3">--}}
{{--                        <a href="/programs" class="btn-opacity"><div class="shadow btn btn-lg btn-red btn-family">Find Your Class</div></a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}


{{--    <div class="d-none d-md-flex text-uppercase fw-bold my-4" style="width: 100%; font-size: 2.75em; font-family: 'Montserrat', serif;">--}}
{{--        <div style="margin-left: 10%;">--}}
{{--            <ion-icon name="chevron-forward-outline"></ion-icon><ion-icon name="chevron-forward-outline"></ion-icon><ion-icon name="chevron-forward-outline"></ion-icon>--}}
{{--            Our Dancers Are&nbsp;</div>--}}
{{--        <div id="statement" style="font-size: 1em; color: #dd3333; text-decoration: underline;"></div>--}}
{{--    </div>--}}

{{--    <div class="d-block d-md-none text-uppercase text-center fw-bold mt-4" style="width: 100%; height: 50vh; font-size: 2.75em; font-family: 'Montserrat', serif;">--}}
{{--        <div>Our Dancers Are&nbsp;</div>--}}
{{--        <div id="statement" style="font-size: 1em; color: #dd3333; text-decoration: underline;"></div>--}}
{{--    </div>--}}

    <div class="container d-flex d-inline">
        @can('update', \App\Combo::class)
            <div id="main-combo-a" style="border:2px solid red;" class="my-3 py-1 rounded shadow">
                <span class="fw-bold mx-3">First Slider Only</span>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#comboModal"
                        onClick="AddComboName('main'); AddComboSection('A');">
                    Add New
                </button>
                @include('/combos/form')
            </div>
            <div id="main-combo-b" style="border:2px solid orange;" class="my-3 py-1 rounded shadow">
                <span class="fw-bold mx-3">All Other Sliders</span>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#comboModal"
                        onClick="AddComboName('main'); AddComboSection('B');">
                    Add New
                </button>
                @include('/combos/form')
            </div>
        @endcan
    </div>

    <div id="mainSlider" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($combos as $combo)
                @if($combo->comboName == 'main' && $combo->comboSection == 'A')
                    <div class="carousel-item active" style="position: relative;">
                        <a href="{{ $combo->comboTitle }}"><img src="{{ asset('/storage/' . $combo->comboImage) }}" class="d-block w-100" alt="..."></a>
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">@include('/combos/admin')</div>
                    </div>
                @endif
                @if($combo->comboName == 'main' && $combo->comboSection == 'B')
                    <div class="carousel-item">
                        <a href="{{ $combo->comboTitle }}"><img src="{{ asset('/storage/' . $combo->comboImage) }}" class="d-block w-100" alt="..."></a>
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">@include('/combos/admin')</div>
                    </div>
                @endif
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="mx-3">
        <!-- WELCOME COMBO CONTROL -->
        @can('update', \App\Combo::class)
            <div id="welcome-combo-a" style="border:2px solid red;" class="my-3 py-1 rounded shadow">
                <span class="fw-bold mx-3">welcome combo section a</span>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#comboModal"
                        onClick="AddComboName('welcome'); AddComboSection('A');">
                    Add New
                </button>
                @include('/combos/form')
            </div>
        @endcan


                <div class="mx-5">
                    <div class="my-5">
                        @foreach($combos as $combo)
                            @if($combo->comboName == 'welcome' && $combo->comboSection == 'A')
                        @include('/combos/admin')
                        <div class="d-flex justify-content-center">
                            <div>
                                <div class="w-100 d-flex justify-content-center">
                                    <img src="{{ asset('/storage/' . $combo->comboImage) }}" alt="" style="" class="img-fluid">
{{--                                    <img src="{{ asset('/storage/' . $combo->comboImage) }}" alt="" style="max-height: 300px; width: auto;">--}}
                                </div>
                                <div style="font-size: 1em;">
                                    <h2 class="text-uppercase" style="color: #dd3333;">{{ $combo->comboTitle }}</h2>
                                    {!! $combo->comboContent !!}
                                </div>
                            </div>
                        </div>
                            @endif
                        @endforeach
{{--                        <div class="col-sm d-flex justify-content-center">--}}
{{--                            <div>--}}
{{--                                <div class="d-flex justify-content-center">--}}
{{--                                    <img src="/images/logo-bow-2022.png" alt="bow award" class="img-fluid" style="max-height: 300px;">--}}
{{--                                </div>--}}
{{--                                <div class="text-center" style="font-size: 1.25em;">--}}
{{--                                    Best of Westchester 2022 Winner for Best Dance Studio and Best After-school Program--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    </div>
                </div>
    <!-- END WELCOME COMBO CONTROL -->
    </div>

    <div>
        <img src="/images/culture.jpg" alt="" style="width: 100%; height: auto;">
    </div>

    <div class="mx-3">
        <!-- WELCOME COMBO CONTROL -->
        @can('update', \App\Combo::class)
            <div id="welcome-combo-a" style="border:2px solid red;" class="my-3 py-1 rounded shadow">
                <span class="fw-bold mx-3">welcome combo section b</span>
                <!-- Button trigger modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#comboModal"
                        onClick="AddComboName('welcome'); AddComboSection('B');">
                    Add New
                </button>
                @include('/combos/form')
            </div>
        @endcan


        <div class="mx-5">
            <div class="my-5">
                @foreach($combos as $combo)
                    @if($combo->comboName == 'welcome' && $combo->comboSection == 'B')
                        @include('/combos/admin')
                        <div class="d-flex justify-content-center">
                            <div>
                                <div class="w-100 d-flex justify-content-center">
                                    <img src="{{ asset('/storage/' . $combo->comboImage) }}" alt="" style="" class="img-fluid">
                                </div>
                                <div style="font-size: 1em;">
                                    <h2 class="text-uppercase" style="color: #dd3333;">{{ $combo->comboTitle }}</h2>
                                    {!! $combo->comboContent !!}
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
                {{--                        <div class="col-sm d-flex justify-content-center">--}}
                {{--                            <div>--}}
                {{--                                <div class="d-flex justify-content-center">--}}
                {{--                                    <img src="/images/logo-bow-2022.png" alt="bow award" class="img-fluid" style="max-height: 300px;">--}}
                {{--                                </div>--}}
                {{--                                <div class="text-center" style="font-size: 1.25em;">--}}
                {{--                                    Best of Westchester 2022 Winner for Best Dance Studio and Best After-school Program--}}
                {{--                                </div>--}}
                {{--                            </div>--}}
                {{--                        </div>--}}
            </div>
        </div>
        <!-- END WELCOME COMBO B CONTROL -->
    </div>

    <div class="container mt-5">
        <video style="height: auto; width: 100%;" src="images/if-you-let-me-dance.mp4" controls="" poster="/images/if-you-let-me-dance-poster.png" type="video/mp4" class="shadow rounded">
        </video>
        <div class="d-flex justify-content-center my-3">
            <a href="/programs" class="btn-opacity"><div class="shadow btn btn-lg btn-red btn-family">Find Your Class</div></a>
        </div>
    </div>

{{--    <div style="background: #dd3333;" class="text-white py-4">--}}
{{--        <div class="container">--}}
{{--            <div class="row">--}}
{{--                <div class="col-sm d-flex justify-content-center align-items-center">--}}
{{--                    <iframe width="100%" height="400" src="https://www.youtube.com/embed/hxNx0jQAA4g" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>--}}
{{--                </div>--}}
{{--                <div class="col-sm">--}}
{{--                    <h2 class="text-center">BGDC IS A SAFER STUDIO™</h2>--}}
{{--                    <div class="d-flex justify-content-center my-2">--}}
{{--                        <img src="/images/safer-studio-logo.png" alt="safer studio logo" class="img-fluid" style="max-height: 200px; width: auto;">--}}
{{--                    </div>--}}
{{--                    <p class="text-center">--}}
{{--                        During the Coronavirus (COVID-19) pandemic, MTJGD™ recommends all members use a phased approach to reopening physical services, based on the latest government guidance, as well as regional and local orders. MTJGD™ recommends all members develop and clearly communicate a “Safer Studio Plan” to address any operational changes, precautionary measures, and policy adjustments being made to facilitate the safest possible return to in-person services.--}}
{{--                    </p>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

    <div>
        <div class="container">
            <!-- AWARDS PHOTO CONTROL -->
            @can('update', \App\Photo::class)
                <div id="welcome-photo-a" style="border:2px solid red;" class="my-3 py-1 rounded shadow">
                    <span class="fw-bold mx-3">welcome photo section A</span>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#photoModal"
                            onClick="AddPhotoName('welcome'); AddPhotoSection('A');">
                        Add New
                    </button>
                    @include('/photos/form')
                </div>
            @endcan
            <div class="row mt-3">
                @foreach($photos as $photo)
                    @if($photo->photoName == 'welcome' && $photo->photoSection == 'A')
                        <div class="col d-flex justify-content-center">
                            <div>
                                <img src="{{ asset('/storage/' . $photo->image) }}" alt="" style="max-height: 125px; width: auto;">
                                @include('/photos/admin')
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <!-- END AWARDS PHOTO CONTROL -->
            <!-- PARTNER PHOTO CONTROL -->
            @can('update', \App\Photo::class)
                <div id="welcome-photo-b" style="border:2px solid orange;" class="my-3 py-1 rounded shadow">
                    <span class="fw-bold mx-3">welcome photo section B</span>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#photoModal"
                            onClick="AddPhotoName('welcome'); AddPhotoSection('B');">
                        Add New
                    </button>
                    @include('/photos/form')
                </div>
            @endcan
            <div class="row my-3">
                @foreach($photos as $photo)
                    @if($photo->photoName == 'welcome' && $photo->photoSection == 'B')
                        <div class="col d-flex justify-content-center">
                            <div>
                                <img src="{{ asset('/storage/' . $photo->image) }}" alt="" style="max-height: 200px; width: auto;">
                                @include('/photos/admin')
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <!-- END PARTNER PHOTO CONTROL -->
        </div>
    </div>

{{--    <div class="my-5">--}}
{{--        <h1 class="text-center"><span class="pages-heading px-5 py-3">Studio</span></h1>--}}
{{--        <div class="d-flex justify-content-center mt-5">--}}
{{--            <iframe width="1120" height="630" src="https://www.youtube.com/embed/H3OVo_BU56U" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>--}}
{{--        </div>--}}
{{--    </div>--}}


@endsection

