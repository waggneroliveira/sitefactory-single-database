@extends($theme->core('client'))

@section('content')
    <div class="banner-inner container-fluid d-flex justify-content-center align-items-center flex-column position-relative" style="--banner-bg: url('../images/banner-sobre.png');">
        <span class="color-yellow font-changa font-16 font-bold position-relative z-3">Quem somos? </span>
        <h1 class="font-mobi font-changa font-40 font-bold text-white position-relative z-3 mt-2">Somos a Girollato</h1>
        <p class="font-changa font-15 font-regular text-white position-relative z-3">Conheça um pouco sobre a gente aqui!</p>
    </div>

    @includeIf('client.components.about.tp-01') 

    @includeIf('client.components.parameter.tp-01') 

    @includeIf('client.components.mission.tp-01') 

    @includeIf('client.components.partner-box.tp-01')

    @includeIf('client.components.videos.tp-01')
    
    @includeIf('client.components.representative.tp-01')

    
    @if (isset($serviceLocation))
        <section id="coverage-section" class="coverage-section py-5 position-relative">
            <svg class="position-absolute end-0 top-0" width="271" height="696" viewBox="0 0 271 696" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M146 0C31.4468 160.75 8.53615 310.018 88.7234 459.286C134.545 539.661 146 597.071 100.179 643C54.3574 597.071 88.7234 459.286 31.4468 344.464C-25.8298 229.643 -14.3745 103.339 146 0Z" fill="url(#paint0_linear_5810_623)"/>
            <path d="M285 53C204.996 190.786 193.567 328.571 250.713 454.875C296.429 546.732 285 638.589 193.567 696C239.284 638.589 239.284 512.286 193.567 397.464C147.851 282.643 159.28 156.339 285 53Z" fill="url(#paint1_linear_5810_623)"/>
            <defs>
            <linearGradient id="paint0_linear_5810_623" x1="0" y1="0" x2="277.684" y2="63.051" gradientUnits="userSpaceOnUse">
            <stop stop-color="#041633" stop-opacity="0.12"/>
            <stop offset="1" stop-color="#041633" stop-opacity="0.02"/>
            </linearGradient>
            <linearGradient id="paint1_linear_5810_623" x1="169" y1="53" x2="393.687" y2="93.5346" gradientUnits="userSpaceOnUse">
            <stop stop-color="#0097A7" stop-opacity="0.14"/>
            <stop offset="1" stop-color="#0097A7" stop-opacity="0.01"/>
            </linearGradient>
            </defs>
            </svg>

            <div class="container">
                <div class="row align-items-start">
                    <!-- MAPA -->
                    <div class="col-12 col-lg-6 text-center mt-0">
                        <img 
                            src="{{asset('storage/' .$serviceLocation->path_image)}}" 
                            alt="Mapa de cobertura"
                            class="img-fluid coverage-map"
                            >
                    </div>
                    <!-- LISTAS -->
                    <div class="col-12 col-lg-6 mt-0">
                        <div class="text-center text-lg-start mb-4 col-12 col-lg-11">
                            <span class="about-subtitle color-yellow font-changa font-16 font-bold d-block mb-2 text-start m-0 z-3 position-relative w-100">
                                Distribuição
                            </span>

                            <h3 class="about-title font-changa font-50 font-bold color-green mb-3 position-relative">                            
                                {{$serviceLocation->title}}
                            </h3>
                        </div>
                        <!-- BAHIA -->
                        <div class="state-block mb-4">
                            <div class="row list-service col-11 col-lg-12 m-auto">
                                {!! $serviceLocation->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    
    @includeIf('client.components.contact.section.tp-01') 

    <style>
        .stat-number{
            color: var(--secondary-color);
        }
        .btn-team:hover {
            background: var(--bg-button-one);
        }
    </style>


@endsection