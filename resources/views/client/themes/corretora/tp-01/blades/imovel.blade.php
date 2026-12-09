@extends($theme->core('client'))

@section('content') 
    @php
        $propertyImages = $realEstate->galleries
            ->where('active', true)
            ->pluck('file')
            ->filter()
            ->unique()
            ->values();
        $floorPlans = $realEstate->floorPlans;
        $features = $realEstate->features ?? [];

        if (is_string($features)) {
            $features = json_decode($features, true) ?? [];
        }

        if (is_array($features) && count($features) === 1 && is_string($features[0] ?? null)) {
            $decodedFeatures = json_decode($features[0], true);

            if (is_array($decodedFeatures)) {
                $features = $decodedFeatures;
            }
        }

        $features = is_array($features)
            ? array_values(array_map(
                static fn ($feature) => is_array($feature) ? $feature : ['name' => $feature],
                array_filter($features, static fn ($feature) => is_array($feature) || is_string($feature))
            ))
            : [];
        $construction = $realEstate->construction;
        $constructionSteps = $construction?->steps ?? collect();
        $constructionMedia = $realEstate->constructionMedia;
        $hasConstructionMedia = $constructionMedia->isNotEmpty();
        $hasMultipleConstructionMedia = $constructionMedia->count() > 1;
        $hasConstructionProgress = $construction && $constructionSteps->isNotEmpty();
        $mapUrl = $realEstate->maps;

        if (is_string($mapUrl) && preg_match('~<iframe[^>]+src=["\']([^"\']+)["\']~i', $mapUrl, $matches)) {
            $mapUrl = $matches[1];
        }

        $mapHost = is_string($mapUrl) ? parse_url($mapUrl, PHP_URL_HOST) : null;
        $mapUrl = is_string($mapUrl)
            && parse_url($mapUrl, PHP_URL_SCHEME) === 'https'
            && in_array($mapHost, ['www.google.com', 'maps.google.com'], true)
                ? $mapUrl
                : null;
    @endphp
    <div class="container-fluid mt-0 p-0">
        <div class="col-12">
            <!-- GALERIA -->
            @if ($propertyImages->isNotEmpty())
                <section id="gallery" class="container-fluid p-0 col-12">
                    <div class="product-gallery p-0">
                        
                            <div class="custom-gallery-carousel position-relative">
                                <div class="swiper gallery-top border rounded-2">
                                    <div class="swiper-wrapper">
                                            @foreach ($propertyImages as $image)
                                                <div class="swiper-slide d-flex justify-content-center align-items-center">
                                                    <img src="{{ asset('storage/'.$image) }}" loading="lazy" alt="{{ $realEstate->title }}" />
                                                </div>
                                            @endforeach
                                    </div>
                                </div>

                                <!-- Fim das setas -->
                                <div class="gap-1 container">
                                    <div class="swiper gallery-thumbs col-12 mt-2">
                                        <div class="swiper-wrapper d-flex justify-content-center align-items-center">
                                            @foreach ($propertyImages as $image)
                                                <div class="swiper-slide thumbs-width">
                                                    <img src="{{ asset('storage/'.$image) }}" loading="lazy" alt="{{ $realEstate->title }}" class="w-100 h-100 cover" />
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <!-- Setas de navegação do Swiper -->
                                <div class="navigation-swiper">
                                    <div class="swiper-button-prev"></div>
                                    <div class="swiper-button-next"></div>
                                </div>
                            </div>
                    </div>
                </section>
            @endif
            <!-- INFO PRODUTO -->            
            <div id="info-imovel" class="container-fluid col-lg-12 position-relative pb-3 pb-lg-5"> {{-- {{ !$product->galleries->count() ? 'w-100' : '' }} --}}
                <div class="position-absolute start-0" style="top: -160px;">
                    <svg width="218" height="600" viewBox="0 0 218 600" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M127.452 0C27.4517 140 7.45169 270 77.4517 400C117.452 470 127.452 520 87.4517 560C47.4517 520 77.4517 400 27.4517 300C-22.5483 200 -12.5483 90 127.452 0Z" fill="url(#paint0_linear_5971_623)"/>
                    <path d="M217.45 40C147.45 160 137.45 280 187.45 390C227.45 470 217.45 550 137.45 600C177.45 550 177.45 440 137.45 340C97.4504 240 107.45 130 217.45 40Z" fill="url(#paint1_linear_5971_623)"/>
                    <defs>
                    <linearGradient id="paint0_linear_5971_623" x1="0" y1="0" x2="242.35" y2="55.157" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#041633" stop-opacity="0.12"/>
                    <stop offset="1" stop-color="#041633" stop-opacity="0.02"/>
                    </linearGradient>
                    <linearGradient id="paint1_linear_5971_623" x1="115.955" y1="40" x2="312.49" y2="75.6203" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0097A7" stop-opacity="0.14"/>
                    <stop offset="1" stop-color="#0097A7" stop-opacity="0.01"/>
                    </linearGradient>
                    </defs>
                    </svg>

                </div>

                <div class="container">
                    <h2 class="font-mobi font-changa text-center font-40 font-semibold color-green mt-3">{{ $realEstate->title }}</h2>
                    <div class="color-grey text-center font-changa font-15 font-regular col-12 col-lg-8 m-auto">
                        @if (filled($realEstate->description))
                            {!! $realEstate->description !!}
                        @endif
                    </div>
    
                    <div class="mt-2 text-center">
                        @if ($realEstate->tag)
                            <span class="font-changa font-12 bg-yellow py-1 px-2 rounded-0 font-semibold">{{ $realEstate->tag->name }}</span>
                        @endif
                    </div>
                
                    <!-- TAMANHOS -->
                    <div class="mb-3">
                        <div class="d-block m-auto mt-3">
                            <div>
                                <ul class="list-unstyled d-flex justify-content-center gap-3 m-0">
                                    @if (count($features))
                                        @foreach ($features as $feature)
                                            <li class="d-flex align-items-center mb-2">
                                                @if (!empty($feature['icon']))
                                                    <i class="mdi accent-color {{ $feature['icon'] }} me-2"></i>
                                                @endif
                                                @if (!empty($feature['quantity']))
                                                    <span class="me-1">{{ $feature['quantity'] }}</span>
                                                @endif
                                                <span>{{ $feature['name'] ?? '' }}</span>
                                            </li>
                                        @endforeach
                                    @endif
                                </ul>
                            </div>
    
                            <div class="w-100 text-center mt-4 align-items-center">
                                
                                <a href="#interest-form" class="bg-button-one border text-decoration-none color-button-one border-white px-5 py-3 rounded-3 font-changa font-16 font-semibold">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.6741 10.0755C11.5016 9.96226 11.3291 9.90566 11.1565 10.1321L10.4665 11.0377C10.2939 11.1509 10.1789 11.2075 9.94888 11.0943C9.08626 10.6415 7.87859 10.1321 6.84345 8.43396C6.78594 8.20755 6.90096 8.09434 7.01597 7.98113L7.53355 7.18868C7.64856 7.07547 7.59105 6.96226 7.53355 6.84906L6.84345 5.20755C6.67093 4.75472 6.4984 4.81132 6.32588 4.81132H5.86581C5.7508 4.81132 5.52077 4.86792 5.29073 5.09434C4.02556 6.33962 4.54313 8.09434 5.46326 9.22642C5.63578 9.45283 6.78594 11.4906 9.25879 12.566C11.099 13.3585 11.5016 13.2453 12.0192 13.1321C12.6518 13.0755 13.2843 12.566 13.5719 12.0566C13.6294 11.8868 13.9169 11.1509 13.6869 11.0377M9.14377 16.3585C6.78594 16.3585 5.00319 15.1132 5.00319 15.1132L2.1853 15.8491L2.8754 13.1321C2.8754 13.1321 1.72524 11.3774 1.72524 9.16981C1.72524 5.09434 5.11821 1.69811 9.31629 1.69811C13.2268 1.69811 16.5623 4.69811 16.5623 8.88679C16.5623 12.9623 13.2268 16.3019 9.14377 16.3585ZM0 18L4.77316 16.6981C6.15555 17.3947 7.69626 17.7309 9.24823 17.6747C10.8002 17.6184 12.3116 17.1715 13.6382 16.3768C14.9648 15.582 16.0622 14.4658 16.8259 13.1347C17.5895 11.8037 17.9937 10.3022 18 8.77359C18 3.90566 14.0895 0 9.14377 0C7.55639 0.00399723 5.99777 0.417245 4.62313 1.19859C3.24848 1.97993 2.10579 3.10211 1.30885 4.45336C0.511907 5.80461 0.0885224 7.33778 0.0808596 8.9002C0.0731969 10.4626 0.481524 11.9997 1.26518 13.3585" fill="var(--color-button-one)"></path>
                                    </svg>
                                    Tenho interesse!
                                </a>
                            </div>
                        </div>
                    </div>                
                </div>
            </div>

            @if (filled($realEstate->about_title) || filled($realEstate->about_text))
                <section class="container-fluid my-5 px-3 px-lg-0">
                    <div class="d-flex align-items-center flex-wrap">
                        @if ($realEstate->about_path_image)
                            <div class="col-lg-4 mb-3 mb-lg-0">
                                <img src="{{ asset('storage/'.$realEstate->about_path_image) }}" class="img-fluid rounded-0" alt="{{ $realEstate->about_title ?: $realEstate->title }}" loading="lazy">
                            </div>
                        @endif
                        <div class="{{ $realEstate->about_path_image ? 'col-lg-8' : 'col-12' }}">
                            @if (filled($realEstate->about_subtitle))
                                <p class="font-changa font-18 font-semibold m-auto mb-0 col-12 col-lg-11">{{ $realEstate->about_subtitle }}</p>
                            @endif
                            <h2 class="font-mobi font-changa font-32 font-semibold m-auto col-12 col-lg-11">
                                {{ $realEstate->about_title ?: 'Sobre o empreendimento' }}
                            </h2>
                            @if (filled($realEstate->about_text))
                                <div class="color-grey font-changa font-15 list-two-columns m-auto mt-4 pe-0 pe-lg-3 col-12 col-lg-11">{!! $realEstate->about_text !!}</div>
                            @endif
                        </div>
                    </div>
                </section>
            @endif

            @if (filled($realEstate->reason_title) || filled($realEstate->reason_text))
                <section class="container-fluid my-5 px-3 ps-lg-5 pe-lg-0">
                    <div class="d-flex align-items-center flex-wrap">
                        <div class="{{ $realEstate->reason_path_image ? 'col-lg-8' : 'col-12' }}">
                            @if (filled($realEstate->reason_subtitle))
                                <p class="font-changa font-18 font-semibold mb-0 col-12 col-lg-11">{{ $realEstate->reason_subtitle }}</p>
                            @endif
                            <h2 class="font-mobi font-changa font-32 font-semibold col-12 col-lg-11">
                                {{ $realEstate->reason_title ?: 'Por que escolher este empreendimento?' }}
                            </h2>
                            
                            @if (filled($realEstate->reason_text))
                                <div class="color-grey font-changa font-15 list-two-columns mt-4 col-12 col-lg-11">{!! $realEstate->reason_text !!}</div>
                            @endif
                        </div>
                        @if ($realEstate->reason_path_image)
                            <div class="col-lg-4 mt-3 mt-lg-0">
                                <img src="{{ asset('storage/'.$realEstate->reason_path_image) }}" class="img-fluid rounded-0" alt="{{ $realEstate->reason_title ?: $realEstate->title }}" loading="lazy">
                            </div>
                        @endif
                    </div>
                </section>
            @endif
            <style>
            .list-two-columns ol{
                display: grid;
                grid-template-rows: repeat(3, auto);
                grid-auto-flow: column;
                grid-template-columns: repeat(2, 1fr);
                gap: 16px 30px;
                list-style: none;
                padding: 0;
                counter-reset: list-counter;
            }

            .list-two-columns li {
                counter-increment: list-counter;
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .list-two-columns li::before {
                content: counter(list-counter);
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                width: 26px;
                height: 26px;
                border: 1px solid #999;
                border-radius: 50%;
                color: #555;
                font-size: 12px;
                font-weight: 400;
            }

            @media (max-width: 576px) {
                .list-two-columns {
                    grid-template-columns: 1fr;
                    grid-template-rows: none;
                    grid-auto-flow: row;
                }
            }
            </style>

            <section class="construction-progress py-0 mt-5 position-relative overflow-hidden">
                <div class="container-fluid px-0 bg-secondary-color">
                    <div class="row g-0 container m-auto py-5 justify-content-center justify-content-lg-between">
                        @if ($hasConstructionMedia)
                            <div class="m-auto col-11 col-lg-5 position-relative">
                                <div class="swiper obraSwiper h-100 col-12">
                                    <div class="swiper-wrapper">
                                        @foreach ($constructionMedia as $media)
                                            @if ($media->type === 'image' && $media->file)
                                                <div class="swiper-slide">
                                                    <img
                                                        src="{{ asset('storage/'.$media->file) }}"
                                                        class="w-100 h-100 object-fit-cover"
                                                        alt="Imagem do andamento da obra de {{ $realEstate->title }}">
                                                </div>
                                            @elseif ($media->type === 'video' && $media->youtube_embed_url)
                                                <div class="swiper-slide">
                                                    <div class="ratio ratio-16x9 h-100">
                                                        <iframe
                                                            src="{{ $media->youtube_embed_url }}"
                                                            title="Vídeo do andamento da obra de {{ $realEstate->title }}"
                                                            loading="lazy"
                                                            allowfullscreen>
                                                        </iframe>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div class="swiper-button-prev {{ $hasMultipleConstructionMedia ? '' : 'd-none' }}"></div>
                                    <div class="swiper-button-next {{ $hasMultipleConstructionMedia ? '' : 'd-none' }}"></div>
                                    <div class="swiper-pagination {{ $hasMultipleConstructionMedia ? '' : 'd-none' }}"></div>
                                </div>
                                <a href="" class="pos-but bg-button-two color-button-two rounded-2 font-15 font-semibold text-decoration-none py-2 px-3">Quero investir <i class="bi bi-arrow-right"></i></a>
                            </div>
                        @endif
                        <style>
                            .pos-but{
                                position: absolute;
                                left: 50%;
                                bottom: -15px;
                                transform: translateX(-50%);
                                z-index: 8;
                            }
                        </style>
                        <!-- PROGRESSO -->
                        <div class="mt-5 mt-lg-0 {{ $hasConstructionMedia ? 'col-lg-6' : 'col-12' }}">
                            <div class="px-4 py-0 h-100 d-flex flex-column justify-content-center align-items-start">
                                <h2 class="font-changa font-28 font-bold text-center mb-0 primary-color">
                                    {{ $construction?->title ?: 'Avanço da Obra' }}
                                </h2>
                                <small class="text-center primary-color mb-4 font-18">
                                    {{ $construction?->reference_month ?: 'Setembro • 2025' }}
                                </small>
                                @if ($hasConstructionProgress)
                                    @foreach ($constructionSteps as $step)
                                        <div class="row align-items-center my-1 col-12">
                                            <div class="col-12 col-lg-4 font-changa font-18 font-bold text-white">
                                                {{ $step->name }}
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <div class="progress rounded-1">
                                                    <div class="progress-bar bg-primary-color" style="width: {{ min(max((int) $step->progress, 0), 100) }}%"></div>
                                                </div>
                                            </div>
                                            <div class="col-auto font-changa font-16 font-bold text-white">
                                                {{ $step->progress }}%
                                            </div>
                                        </div>
                                    @endforeach
                                    <hr class="border-light opacity-25 my-4 border-color-footer w-100">
                                    <div class="row align-items-center col-12">
                                        <div class="col-12 col-lg-4 font-changa font-20 font-bold text-white">
                                            Avanço geral
                                        </div>                                        
                                        <div class="col-12 col-lg-6">
                                            <div class="progress rounded-1">
                                                <div class="progress-bar bg-primary-color" style="width: {{ min(max($construction->calculated_overall_progress, 0), 100) }}%"></div>
                                            </div>
                                        </div>
                                        <div class="col-auto font-changa font-16 font-bold text-white fs-5">
                                            {{ $construction->calculated_overall_progress }}%
                                        </div>
                                    </div>

                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="position-absolute end-0 bottom-0">
                    <svg width="320" height="581" viewBox="0 0 320 581" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M320 0C90 67.7833 -30 261.45 50 416.383C110 532.583 40 581 0 581H320V0Z" fill="url(#paint0_linear_5547_1217)"/>
                    <path d="M320 106.517C150 164.617 60 319.55 110 455.117C150 551.95 110 581 90 581H320V106.517Z" fill="url(#paint1_linear_5547_1217)"/>
                    <path d="M319.999 222.717C199.999 261.45 139.999 367.967 179.999 474.483C209.999 542.267 189.999 581 169.999 581H319.999V222.717Z" fill="#041633" fill-opacity="0.03"/>
                    <defs>
                    <linearGradient id="paint0_linear_5547_1217" x1="0" y1="0" x2="491.041" y2="270.453" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#041633" stop-opacity="0.12"/>
                    <stop offset="1" stop-color="#041633" stop-opacity="0.02"/>
                    </linearGradient>
                    <linearGradient id="paint1_linear_5547_1217" x1="90" y1="106.517" x2="462.478" y2="287.071" gradientUnits="userSpaceOnUse">
                    <stop stop-color="#0097A7" stop-opacity="0.14"/>
                    <stop offset="1" stop-color="#0097A7" stop-opacity="0.01"/>
                    </linearGradient>
                    </defs>
                    </svg>
                </div>

            </section>

            @if ($floorPlans->isNotEmpty())
                <section id="floor-plan" class="container-fluid px-0 col-12 mt-5 position-relative">
                    <div class="container">
                        <h2 class="font-mobi font-changa text-center font-48 font-semibold color-green">Planta baixa</h2>
    
                        <div class="galery-content mt-5">
                            <div class="swiper gallery-planta-baixa rounded-2">
                                <div class="swiper-wrapper">
                                    @foreach ($floorPlans as $floorPlan)
                                        <div class="swiper-slide d-flex justify-content-center align-items-center">
                                            <img
                                                src="{{ asset('storage/'.$floorPlan->file) }}"
                                                loading="lazy"
                                                alt="Planta baixa do imóvel {{ $realEstate->title }}"
                                                style="width: auto; max-width: 100%; max-height: 600px; object-fit: contain;">
                                        </div>
                                    @endforeach
                                </div>
                                @if ($floorPlans->count() > 1)
                                    <div class="imovel-navigation-swiper">
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-button-next"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="position-relative">
                        <svg width="1680" height="200" viewBox="0 0 1680 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 132.785C362.5 -7.51613 776.786 200 1139.29 52.6129C1294.64 -27.5591 1398.21 2.50538 1680 22.5484V200H0V132.785Z" fill="url(#paint0_linear_5547_1309)"/>
                        <path d="M0 172.815C414.286 42.4154 828.571 253.062 1191.07 102.6C1325.71 52.4462 1398.21 72.5077 1680 82.5385V200H0V172.815Z" fill="url(#paint1_linear_5547_1309)"/>
                        <defs>
                        <linearGradient id="paint0_linear_5547_1309" x1="0" y1="116.5" x2="1680" y2="116.5" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#041633" stop-opacity="0.08"/>
                        <stop offset="0.5" stop-color="#0097A7" stop-opacity="0.09"/>
                        <stop offset="1" stop-color="#041633" stop-opacity="0"/>
                        </linearGradient>
                        <linearGradient id="paint1_linear_5547_1309" x1="0" y1="70" x2="36.1896" y2="391.932" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#0097A7" stop-opacity="0.14"/>
                        <stop offset="1" stop-color="#0097A7" stop-opacity="0.01"/>
                        </linearGradient>
                        </defs>
                        </svg>
                    </div>

                </section>
            @endif
        </div>

        <section class="maps">
            <div class="content-maps col-12">
                @if ($mapUrl)
                    <iframe src="{{ $mapUrl }}" width="100%" height="450" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                @endif
            </div>
        </section>

        <section class="py-0 bg-white interest-section">
            <div class="container-fluid px-0">
                <div class="row g-0 align-items-stretch">

                    <!-- Imagem -->
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="interest-image h-100">
                            <img
                                src="{{ $contactSection?->image_path ? asset('storage/'.$contactSection->image_path) : asset('build/client/themes/corretora/tp-01/images/form.png') }}"
                                class="w-100 h-100 object-fit-cover"
                                alt="Conheça nosso empreendimento">

                            <div class="interest-image-overlay">
                                <span class="text-uppercase font-13 text-white letter-spacing-2">
                                    {{ $contactSection?->image_eyebrow ?: 'Seu novo capítulo começa aqui' }}
                                </span>
                                <h3 class="text-white fw-light mt-3 mb-0">
                                    {{ $contactSection?->image_title ?: 'Um lugar pensado para transformar sua maneira de viver.' }}
                                </h3>
                            </div>
                        </div>
                    </div>

                    <!-- Conteúdo -->
                    <div class="col-lg-7">
                        <div class="interest-content px-4 px-lg-5 py-5">

                            <span class="text-uppercase font-13 fw-semibold mb-3 d-block text-dark"
                                style="letter-spacing:2px;">
                                {{ $contactSection?->eyebrow ?: 'Atendimento exclusivo' }}
                            </span>

                            <h2 class="display-6 fw-light text-dark mb-3">
                                {{ $contactSection?->title ?: 'Vamos conversar sobre seu novo imóvel?' }}
                            </h2>

                            <p class="text-muted font-15 mb-4" style="max-width:550px; line-height:1.8;">
                                {!! nl2br(e($contactSection?->description ?: 'Preencha seus dados e nossa equipe entrará em contato para apresentar todos os detalhes do empreendimento, esclarecer suas dúvidas e ajudar você a encontrar a melhor oportunidade.')) !!}
                            </p>

                            <div class="mb-4">
                                <div style="width:85px;height:3px;background:var(--color-button-one);border-radius:20px;"></div>
                            </div>

                            <!-- Formulário -->
                            @if (session('real_estate_lead_success'))
                                <div class="alert alert-success" role="status">
                                    {{ session('real_estate_lead_success') }}
                                </div>
                            @endif

                            @if ($errors->hasAny(['name', 'email', 'phone', 'interest']))
                                <div class="alert alert-danger" role="alert">
                                    Verifique os dados informados e tente novamente.
                                </div>
                            @endif

                            <div id="interest-form-feedback" class="alert d-none" role="alert" aria-live="polite"></div>

                            <form
                                id="interest-form"
                                action="{{ route('imovel.lead.store', ['slug' => $realEstate->slug]) }}"
                                method="POST">
                                @csrf

                                <div class="row g-3">

                                    <div class="col-12">
                                        <label class="form-label font-14 text-dark">
                                            Nome completo
                                        </label>
                                        <input
                                            type="text"
                                            name="name"
                                            class="form-control rounded-2 py-3 px-3 font-changa font-15"
                                            placeholder="Como podemos chamar você?"
                                            value="{{ old('name') }}"
                                            maxlength="255"
                                            required>
                                        @error('name')
                                            <div class="invalid-feedback d-block interest-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label font-14 text-dark">
                                            E-mail
                                        </label>
                                        <input
                                            type="email"
                                            name="email"
                                            class="form-control rounded-2 py-3 px-3 font-changa font-15"
                                            placeholder="seuemail@email.com"
                                            value="{{ old('email') }}"
                                            maxlength="255"
                                            required>
                                        @error('email')
                                            <div class="invalid-feedback d-block interest-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label font-14 text-dark">
                                            WhatsApp
                                        </label>
                                        <input
                                            type="tel"
                                            name="phone"
                                            class="form-control rounded-2 py-3 px-3 font-changa font-15"
                                            placeholder="(00) 00000-0000"
                                            value="{{ old('phone') }}"
                                            inputmode="numeric"
                                            autocomplete="tel"
                                            maxlength="15"
                                            required>
                                        @error('phone')
                                            <div class="invalid-feedback d-block interest-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label font-14 text-dark">
                                            Como podemos ajudar?
                                        </label>
                                        <select
                                            name="interest"
                                            class="form-select rounded-2 py-3 px-3 font-changa font-15"
                                            required>
                                            <option value="" disabled @selected(!old('interest'))>
                                                Selecione seu interesse
                                            </option>
                                            <option value="Conhecer o empreendimento" @selected(old('interest') === 'Conhecer o empreendimento')>
                                                Quero conhecer o empreendimento
                                            </option>
                                            <option value="Consultar valores e condições" @selected(old('interest') === 'Consultar valores e condições')>
                                                Quero consultar valores e condições
                                            </option>
                                            <option value="Agendar uma visita" @selected(old('interest') === 'Agendar uma visita')>
                                                Quero agendar uma visita
                                            </option>
                                            <option value="Outras informações" @selected(old('interest') === 'Outras informações')>
                                                Quero receber mais informações
                                            </option>
                                        </select>
                                        @error('interest')
                                            <div class="invalid-feedback d-block interest-field-error">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-12 mt-4">
                                        <button
                                            type="submit"
                                            class="rounded-pill px-3 px-lg-5 py-3 text-center bg-button-one color-button-one font-changa font-15 w-100 w-md-auto hover-zom">
                                            {{ $contactSection?->button_text ?: 'Tenho interesse no empreendimento' }}
                                            <i class="mdi mdi-arrow-right ms-2"></i>
                                        </button>

                                        <p class="text-muted font-12 mt-3 mb-0">
                                            <i class="mdi mdi-lock-outline me-1"></i>
                                            {{ $contactSection?->privacy_text ?: 'Seus dados serão utilizados exclusivamente para contato.' }}
                                        </p>
                                    </div>

                                </div>

                            </form>

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <style>
            button {
                appearance: none;
                -webkit-appearance: none;
                background: none;
                border: none;
                padding: 0;
                margin: 0;
                font: inherit;
                color: inherit;
                line-height: normal;
                text-align: inherit;
                text-decoration: none;
                cursor: pointer;
                box-sizing: border-box;
            }
            .interest-section {
                overflow: hidden;
            }

            .interest-image {
                position: relative;
                min-height: 650px;
                overflow: hidden;
            }

            .interest-image img {
                position: absolute;
                inset: 0;
                transition: transform .6s ease;
            }

            .interest-image:hover img {
                transform: scale(1.03);
            }

            .interest-image::after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(
                    0deg,
                    rgba(0,0,0,.65) 0%,
                    rgba(0,0,0,.05) 75%
                );
            }

            .interest-image-overlay {
                position: absolute;
                z-index: 2;
                bottom: 55px;
                left: 45px;
                right: 45px;
            }

            .interest-image-overlay h3 {
                font-size: 32px;
                line-height: 1.3;
                max-width: 430px;
            }

            .interest-content {
                max-width: 850px;
                margin: 0 auto;
            }

            .interest-content .form-control,
            .interest-content .form-select {
                border: 1px solid #e5e5e5;
                background-color: #fafafa;
                box-shadow: none;
                min-height: 50px;
            }

            .interest-content .form-control:focus,
            .interest-content .form-select:focus {
                border-color: var(--color-button-one);
                background-color: #fff;
            }

            .interest-content .form-label {
                margin-bottom: 8px;
            }
            .navigation-swiper{
                top: -50%;
                position: absolute;
                left: 0;
                width: 100%;
                transform: translateY(40%);
                z-index: 1;
                height: 100%;
            }

            @media(max-width: 991px) {
                .interest-content {
                    max-width: 100%;
                }
            }

            @media(max-width: 576px) {
                .navigation-swiper {
                    transform: translateY(30%);
                }
                .gallery-top .swiper-slide{
                    height: 200px;
                }
                .interest-content {
                    padding: 35px 22px !important;
                }

                .interest-content h2 {
                    font-size: 30px;
                }
            }
             @media (max-width: 575.98px) {
                .maps iframe{
                    height: 280px !important
                }
             }
        </style>

    </div>

    <script>
        (function () {
            const form = document.getElementById('interest-form');

            if (!form) {
                return;
            }

            const feedback = document.getElementById('interest-form-feedback');
            const submitButton = form.querySelector('button[type="submit"]');
            const phoneInput = form.elements.namedItem('phone');
            const originalButtonContent = submitButton.innerHTML;

            function formatPhone(value) {
                const digits = value.replace(/\D/g, '').slice(0, 11);

                if (digits.length <= 2) {
                    return digits ? '(' + digits : '';
                }

                const areaCode = digits.slice(0, 2);
                const number = digits.slice(2);

                if (digits.length <= 6) {
                    return '(' + areaCode + ') ' + number;
                }

                if (digits.length <= 10) {
                    return '(' + areaCode + ') ' + number.slice(0, 4) + '-' + number.slice(4);
                }

                return '(' + areaCode + ') ' + number.slice(0, 5) + '-' + number.slice(5);
            }

            function applyPhoneMask() {
                const digitsBeforeCaret = phoneInput.value
                    .slice(0, phoneInput.selectionStart || 0)
                    .replace(/\D/g, '').length;
                const formatted = formatPhone(phoneInput.value);
                phoneInput.value = formatted;

                let caretPosition = 0;
                let digitsFound = 0;

                while (caretPosition < formatted.length && digitsFound < digitsBeforeCaret) {
                    if (/\d/.test(formatted[caretPosition])) {
                        digitsFound++;
                    }
                    caretPosition++;
                }

                phoneInput.setSelectionRange(caretPosition, caretPosition);
            }

            phoneInput.addEventListener('input', applyPhoneMask);
            phoneInput.value = formatPhone(phoneInput.value);

            function clearFieldErrors() {
                form.querySelectorAll('.interest-field-error').forEach(function (error) {
                    error.remove();
                });
                form.querySelectorAll('.is-invalid').forEach(function (field) {
                    field.classList.remove('is-invalid');
                });
            }

            function showFeedback(message, type) {
                feedback.className = 'alert alert-' + type;
                feedback.textContent = message;
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();

                if (submitButton.disabled) {
                    return;
                }

                clearFieldErrors();
                feedback.classList.add('d-none');
                submitButton.disabled = true;
                submitButton.setAttribute('aria-busy', 'true');
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Enviando...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(form)
                    });
                    let result;

                    try {
                        result = await response.json();
                    } catch (error) {
                        throw new Error('Não foi possível interpretar a resposta do servidor.');
                    }

                    if (response.status === 422 && result.errors) {
                        let firstInvalidField = null;
                        const messages = [];

                        Object.entries(result.errors).forEach(function (entry) {
                            const fieldName = entry[0];
                            const fieldMessages = entry[1];
                            const field = form.elements.namedItem(fieldName);
                            const message = Array.isArray(fieldMessages) ? fieldMessages[0] : String(fieldMessages);

                            messages.push(message);

                            if (field instanceof HTMLElement) {
                                field.classList.add('is-invalid');
                                const error = document.createElement('div');
                                error.className = 'invalid-feedback d-block interest-field-error';
                                error.textContent = message;
                                field.insertAdjacentElement('afterend', error);
                                firstInvalidField = firstInvalidField || field;
                            }
                        });

                        showFeedback(messages[0] || result.message || 'Verifique os dados informados.', 'danger');

                        if (firstInvalidField) {
                            firstInvalidField.focus();
                        }

                        return;
                    }

                    if (!response.ok || result.success !== true) {
                        throw new Error(result.message || 'Não foi possível enviar seu interesse. Tente novamente.');
                    }

                    showFeedback(result.message || 'Seu interesse foi enviado com sucesso.', 'success');
                    form.reset();
                    form.elements.namedItem('name').value = '';
                    form.elements.namedItem('email').value = '';
                    form.elements.namedItem('phone').value = '';
                    form.elements.namedItem('interest').selectedIndex = 0;
                } catch (error) {
                    showFeedback(error.message || 'Não foi possível enviar seu interesse. Tente novamente.', 'danger');
                } finally {
                    submitButton.disabled = false;
                    submitButton.removeAttribute('aria-busy');
                    submitButton.innerHTML = originalButtonContent;
                }
            });
        })();
    </script>

    <style>
        
    </style>
@endsection