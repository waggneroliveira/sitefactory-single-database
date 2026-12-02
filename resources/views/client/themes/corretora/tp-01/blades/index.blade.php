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
                                                <span class="font-changa font-15 font-semibold text-uppercase color-green">{{ $slide->subtitle }}</span>
                                                <h1 class="hero-title font-changa font-56 font-bold mb-1 mt-3">
                                                    {{ $slide->title }}
                                                </h1>

                                                <span class="description font-changa font-15 font-regular">
                                                    {!! $slide->description !!}
                                                </span>


                                                <div class="hero-actions d-flex">
                                                    @if ($slide->link != null)                                    
                                                        <a href="{{ $slide->link }}" target="_blank" rel="noopener noreferrer" class="btn-one rounded-3 px-4 btn-hero btn font-changa bg-yellow color-green font-15 font-medium text-decoration-none">
                                                            {{ $slide->btn_title }}
                                                            <svg class="ms-2" width="9" height="13" viewBox="0 0 9 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M1.78794 12.474L8.02494 6.237L1.78794 -1.90735e-06L0.02079 1.76715L4.46985 6.237L0 10.7068L1.78794 12.474Z" fill="var(--green-color)"/>
                                                            </svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-lg-5 d-flex justify-content-end align-items-center mt-150">
                                                <div class="card border-0 rounded-4 overflow-hidden position-relative text-white shadow-sm" style="max-width: 350px; background: linear-gradient(180deg, rgba(8,36,74,.95) 0%, rgba(4,26,57,.98) 100%);">
                                                    <div class="card-body p-4">

                                                        <small class="text-warning fw-semibold text-uppercase d-block mb-3" style="letter-spacing:.5px;">
                                                            {{ $slide->tag }}
                                                        </small>

                                                        <h3 class="fw-bold mb-3">
                                                            {{ $slide->feature_title }}
                                                        </h3>

                                                        <p class="text-light opacity-75 mb-4">
                                                            {{ $slide->feature_description }}
                                                        </p>

                                                        <small class="d-block text-light opacity-75">
                                                            {{ $slide->feature_price_title }}
                                                        </small>

                                                        <div class="display-6 fw-bold lh-1 mb-4">
                                                            R$ {{ number_format($slide->feature_price ?? 0, 2, ',', '.') }}<span style="font-size:.55em;">*</span>
                                                        </div>

                                                        @if ($slide->feature_link <> null)                                                            
                                                            <a href="{{ $slide->feature_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-info text-dark fw-semibold rounded-2 px-4 py-2">
                                                                {{ $slide->btn_title }}
                                                            </a>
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
    
    <section id="search" class="col-8 position-relative bg-white shadow-lg mt-negative rounded-3">
        <div class="property-search p-3">
            <div class="row align-items-center g-0">
        
                <!-- Tipo -->
                <div class="col-lg-3 col-md-6">
                    <div class="property-search__item d-flex justify-content-center align-items-center gap-0">
        
                        <div class="property-search__icon">
                            <i class="bi bi-building font-30"></i>
                        </div>
        
                        <div class="property-search__content">
                            <small class="label-imovel font-changa font-15 font-regular">Tipo de imóvel</small>
        
                            <select class="form-select border-0 shadow-none pt-0">
                                <option class="font-changa font-15 font-regular">Todos</option>
                                <option class="font-changa font-15 font-regular">Apartamento</option>
                                <option class="font-changa font-15 font-regular">Casa</option>
                                <option class="font-changa font-15 font-regular">Terreno</option>
                                <option class="font-changa font-15 font-regular">Sala Comercial</option>
                            </select>
                        </div>
        
                    </div>
                </div>
        
                <!-- Cidade -->
                <div class="col-lg-3 col-md-6">
                    <div class="property-search__item d-flex justify-content-center align-items-center gap-0">
        
                        <div class="property-search__icon">
                            <i class="bi bi-geo-alt font-30"></i>
                        </div>
        
                        <div class="property-search__content">
                            <small class="label-imovel font-changa font-15 font-regular">Cidade / Bairro</small>
        
                            <select class="form-select border-0 shadow-none pt-0">
                                <option class="font-changa font-15 font-regular">Selecione</option>
                            </select>
                        </div>
        
                    </div>
                </div>
        
                <!-- Faixa de preço -->
                <div class="col-lg-3 col-md-6">
                    <div class="property-search__item d-flex justify-content-center align-items-center gap-0">
        
                        <div class="property-search__icon">
                            <i class="bi bi-currency-dollar font-30"></i>
                        </div>
        
                        <div class="property-search__content">
                            <small class="label-imovel font-changa font-15 font-regular">Faixa de preço</small>
        
                            <select class="form-select border-0 shadow-none pt-0">
                                <option class="font-changa font-15 font-regular">Selecione</option>
                            </select>
                        </div>
        
                    </div>
                </div>
        
                <!-- Botão -->
                <div class="col-lg-3 col-md-6 d-flex justify-content-center">
                    <div class="property-search__button w-100">
        
                        <button type="submit" class="btn-search rounded-3 py-2 px-4 w-100 text-white text-center font-changa font-15 font-regular">
                            Buscar imóveis
                            <i class="bi bi-search ms-2"></i>
                        </button>
        
                    </div>
                </div>
        
            </div>
        </div>
    </section>

    <!-- IMÓVEIS EM DESTAQUE / DIVULGAÇÃO -->
    <section id="imoveis" class="section-padding mt-5">
        <div class="container">
            @if (isset($realEstateSection) && (!empty($realEstateSection->tag) || !empty($realEstateSection->title) || !empty($realEstateSection->description)))
                <div class="text-start mb-5">
                    @if (!empty($realEstateSection->tag))
                        <span class="font-changa font-18 font-semibold color-green mb-2 text-uppercase">
                            {{ $realEstateSection->tag }}
                        </span>
                    @endif

                    @if (!empty($realEstateSection->title))
                        <h2 class="font-changa font-40 font-bold mb-2 color-yellow section-title">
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
            <div class="text-center text-lg-end mt-5">
                <a href="#" class="bg-button-one border text-decoration-none color-button-one border-white px-5 py-3 rounded-3 font-changa font-16 font-semibold">Ver todos os imóveis <i class="bi bi-chevron-right"></i></a>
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

    <section class="py-0">
        <div class="container-fluid px-0" style="background:#011244;">

            <div class="col-12 col-lg-8 m-auto">
                <div class="d-flex flex-column flex-lg-row align-items-center justify-content-between gap-4 px-0 pt-4">

                    <!-- Conteúdo -->
                    <div class="d-flex align-items-center text-center text-lg-start">
        
                        <div class="text-white">
                            <h3 class="font-changa font-28 font-bold mb-1">
                                Fale agora com um especialista
                            </h3>
        
                            <p class="mb-0 font-changa font-15 font-regular text-white-50">
                                Descubra como investir com a SCR garante retornos duradouros.
                            </p>
                        </div>
        
                    </div>
        
                    <!-- Botão -->
                    <div class="text-center">
                        <a href="#" class="bg-button-one text-decoration-none color-button-one px-5 py-3 rounded-3 font-changa font-15 font-regular">Investir agora <i class="bi bi-chevron-right"></i></a>
                    </div>
                </div>
            </div>

            <svg class="wh-100" width="1886" height="73" viewBox="0 0 1886 73" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1886 41.052C1414.5 -2.3237 875.643 72.0347 404.143 16.2659C202.072 -8.52024 67.3572 0.774567 0 6.9711V72.0347H1886V41.052Z" fill="url(#paint0_linear_5789_625)"/>
            <path d="M1886 52.2079C1347.14 9.24897 808.286 78.6441 336.786 29.0761C161.657 12.5535 67.3572 19.1626 0 22.4671V72.035H1886V52.2079Z" fill="url(#paint1_linear_5789_625)"/>
            <defs>
            <linearGradient id="paint0_linear_5789_625" x1="1886" y1="36.0174" x2="0" y2="36.0174" gradientUnits="userSpaceOnUse">
            <stop stop-color="#041633" stop-opacity="0.8"/>
            <stop offset="0.5" stop-color="#0097A7" stop-opacity="0.15"/>
            <stop offset="1" stop-color="#041633" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="paint1_linear_5789_625" x1="1886" y1="18.3364" x2="1882.94" y2="125.647" gradientUnits="userSpaceOnUse">
            <stop stop-color="#0097A7" stop-opacity="0.5"/>
            <stop offset="1" stop-color="#0097A7" stop-opacity="0.15"/>
            </linearGradient>
            </defs>
            </svg>
        </div>
    </section>

    <style>
        .wh-100{
            width: 100%;
            height: 100%;
        }

        .channel-info {
    display: flex;
    align-items: center;
    gap: 16px;
}

.channel-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    background: rgba(87, 63, 208, 0.15);
    border: 1px solid rgba(87, 63, 208, 0.3);
    color: #a393ff;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.channel-details .h4 {
    font-size: 14px;
    color: #94a3b8;
    margin: 0 0 4px 0;
    font-weight: 500;
}

.channel-details p {
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

.btn-channel-action {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #ffffff;
    padding: 10px 18px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-channel-action:hover {
    background: #ffffff;
    color: #000000;
    border-color: #ffffff;
}

.btn-channel-primary {
    background: var(--bg-button-one);
    border-color: var(--bg-button-one);
    color: #ffffff;
    box-shadow: 0 6px 20px rgba(87, 63, 208, 0.35);
}

.btn-channel-primary:hover {
    background: #452fb3;
    border-color: #452fb3;
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(87, 63, 208, 0.5);
}

.cta-toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: var(--bg-button-one);
    color: #ffffff;
    padding: 12px 24px;
    border-radius: 12px;
    font-weight: 700;
    font-size: 14px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    gap: 10px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    z-index: 9999;
    pointer-events: none;
}

.cta-toast.show {
    opacity: 1;
    transform: translateY(0);
}

footer {
    position: relative;
}

footer .top_footer {
    background: var(--black);
    padding: 200px 0 00px 0;
    position: relative;
    overflow: hidden;
}

footer .top_footer .logo {
    margin-bottom: 40px;
}

footer .top_footer .logo img {
    width: 210PX;
    border-radius: 8px;
}

footer .top_footer .abt_side li {
    padding: 0 0 20px 0;
}

footer .top_footer .abt_side p {
    padding: 0 80px 20px 0;
}

footer .news_letter form .form-group {
    max-width: 430px;
    position: relative;
}

footer .news_letter form .form-group .form-control {
    width: 100%;
    background: transparent;
    border: 1px solid var(--bg-button-one);
    border-radius: 10px;
    min-height: 60px;
    color: #000;
    font-weight: 500;
}

footer .news_letter form .form-group .form-control::placeholder {
    color: var(--bg-button-one);
}

footer .news_letter form .form-group button {
    position: absolute;
    right: 5px;
    top: 5px;
    background: var(--bg-button-one);
    color: var(--white);
    width: 50px;
    height: 50px;
    border-radius: 10px;
    font-size: 20px;
    transition: .4s all;
}

footer .news_letter form .form-group button:hover {
    background: var(--white);
    color: var(--bg-button-one);
}

footer .news_letter form .note {
    font-size: 14px;
}
footer .news_letter form .form-group button {
    position: absolute;
    right: 5px;
    top: 5px;
    background: var(--bg-button-one);
    color: var(--white);
    width: 50px;
    height: 50px;
    border-radius: 10px;
    font-size: 20px;
    transition: .4s all;
}

    </style>
@endsection
