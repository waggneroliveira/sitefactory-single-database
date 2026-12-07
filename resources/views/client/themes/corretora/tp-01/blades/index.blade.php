@extends($theme->core('client'))
@section('content')
    @if(isset($slides) && count($slides) > 0)
        <section class="hero">
            <div class="swiper main-swiper">
                <div class="swiper-wrapper">
                    @foreach ($slides as $slide)
                        <div class="swiper-slide">
                            <div class="hero-slide">
                                <!-- Imagem full -->
                                <div class="hero-bg">
                                    <picture>
                                        <source srcset="{{ asset('storage/' . $slide->path_image_mobile) }}" media="(max-width: 530px)">
                                        <img src="{{ asset('storage/' . $slide->path_image) }}" alt="Distribuição PET" title="Distribuição PET">
                                    </picture>
                                </div>

                                <!-- Overlay -->
                                <div class="overflow"></div>

                                <!-- Conteúdo -->
                                <div class="hero-content mt-5 mt-lg-0">
                                    <div class="container">
                                        <div class="row justify-content-between vh align-items-center">
                                            <div class="col-lg-7">
                                                <span class="font-changa font-15 font-semibold text-uppercase text-muted">{{ $slide->subtitle }}</span>
                                                <h1 class="hero-title font-changa font-52 font-bold mb-1 mt-3 primary-color">
                                                    {{ $slide->title }}
                                                </h1>

                                                <span class="description font-changa font-15 font-regular text-muted">
                                                    {!! $slide->description !!}
                                                </span>


                                                <div class="hero-actions d-flex">
                                                    @if ($slide->link != null)                                    
                                                        <a href="{{ $slide->link }}" target="_blank" rel="noopener noreferrer" class="color-button-one bg-button-one rounded-2 font-15 font-medium px-3 py-2 text-decoration-none hover-zoom">
                                                            {{ $slide->btn_title }}
                                                            <svg class="ms-2" width="9" height="13" viewBox="0 0 9 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1.78794 12.474L8.02494 6.237L1.78794 -1.90735e-06L0.02079 1.76715L4.46985 6.237L0 10.7068L1.78794 12.474Z" fill="var(--color-button-one)"/>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-lg-5 d-flex justify-content-end align-items-center mt-150">
                                                <div class="card border-0 rounded-4 overflow-hidden position-relative text-white shadow-sm bg-primary-color" style="max-width: 350px;">
                                                    <div class="card-body p-4">

                                                        <small class="bg-button-one rounded-1 color-button-one font-10 font-semibold px-3 text-uppercase d-table mb-3" style="letter-spacing:.5px;">
                                                            {{ $slide->tag }}
                                                        </small>

                                                        <h3 class="font-changa font-22 font-bold mb-3">
                                                            {{ $slide->feature_title }}
                                                        </h3>

                                                        <p class="opacity-75 font-changa font-15 font-regular mb-4">
                                                            {{ $slide->feature_description }}
                                                        </p>

                                                        <small class="d-block opacity-50 font-changa font-12 font-regular">
                                                            {{ $slide->feature_price_title }}
                                                        </small>

                                                        <div class="font-changa font-38 font-bold lh-1 mb-4" style="color: var(--bg-button-one)">
                                                            R$ {{ number_format($slide->feature_price ?? 0, 2, ',', '.') }}<span style="font-size:.55em;">*</span>
                                                        </div>

                                                        @if ($slide->feature_link <> null) 
                                                            <div class="col-12 bg-button-one rounded-2 d-table text-center py-1 px-3 hover-zoom">
                                                                <a href="{{ $slide->feature_link }}" target="_blank" rel="noopener noreferrer" class="font-changa font-15 font-medium text-decoration-none color-button-one">
                                                                    {{ $slide->feature_btn_title }}
                                                                </a>
                                                            </div>                                                           
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Paginação -->
                <div class="swiper-pagination news"></div>
            </div>
        </section>
    @endif
    <style>
        .hero{
            margin-top: -128px;
        }
    </style>

    @include('client.components.real-estate-search.tp-01', ['homeSearch' => true])

    <!-- IMÓVEIS EM DESTAQUE / DIVULGAÇÃO -->
    <section id="imoveis" class="section-padding mt-5">
        <div class="container">
            @if (isset($realEstateSection) && (!empty($realEstateSection->tag) || !empty($realEstateSection->title) || !empty($realEstateSection->description)))
                <div class="text-start mb-5">
                    @if (!empty($realEstateSection->tag))
                        <span class="font-changa font-18 font-semibold mb-2 text-uppercase">
                            {{ $realEstateSection->tag }}
                        </span>
                    @endif

                    @if (!empty($realEstateSection->title))
                        <h2 class="font-changa font-40 font-bold mb-2 primary-color section-title">
                            {{ $realEstateSection->title }}
                        </h2>
                    @endif

                    @if (!empty($realEstateSection->description))
                        <p class="font-changa font-15 font-regular text-muted text-start section-subtitle">
                            {{ $realEstateSection->description }}
                        </p>
                    @endif
                </div>
            @endif
            <div class="row g-4">
                @includeIf('client.components.imovel-box.tp-01')    
            </div>
            <!-- chamada extra -->
            <div class="mt-5 d-table m-auto me-lg-0">
                <div class="bg-button-one px-3 py-2 rounded-3 hover-zoom d-table text-center">
                    <a href="{{ route('imoveis') }}" class="text-decoration-none color-button-one font-changa font-15 font-semibold">Ver todos os imóveis <i class="bi bi-chevron-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section id="feature-banner">
        @php
            $centerAnnouncements = $announcements['center-content'] ?? collect();
        @endphp

        @if ($centerAnnouncements->isNotEmpty())
            @includeIf('client.components.announcement.feature-banner.tp-01', [
                'announcements' => $centerAnnouncements
            ])
        @endif
    </section>   
    
    @includeIf('client.components.about.tp-01') 

    @includeIf('client.components.parameter.tp-01') 

    @includeIf('client.components.advantages.tp-02') 

    @includeIf('client.components.partner-box.tp-01') 

    @includeIf('client.components.faq.tp-01') 

    @includeIf('client.components.contact.section.tp-01') 

@endsection
