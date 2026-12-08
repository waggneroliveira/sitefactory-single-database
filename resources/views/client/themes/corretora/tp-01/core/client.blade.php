<!DOCTYPE html>
<html lang="pt-BR">
<head>
    @php
        $seoTitle = $seoGoogle->title ?? '';
        $seoDescription = $seoGoogle->description ?? '';
        $seoKeywords = $seoGoogle->keywords ?? '';

        $socialImage = !empty($seoGoogle->social_image) ? asset('storage/' . $seoGoogle->social_image) : null;
        $organizationLogo = !empty($seoGoogle->organization_logo) ? asset('storage/' . $seoGoogle->organization_logo) : null;
        $favicon = !empty($seoGoogle->favicon) ? asset('storage/' . $seoGoogle->favicon) : null;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => '#organization',
        ];

        if (!empty($seoGoogle->organization_name)) $schema['name'] = $seoGoogle->organization_name;
        if (!empty($seoGoogle->legal_name)) $schema['legalName'] = $seoGoogle->legal_name;
        if (!empty($seoGoogle->organization_url)) $schema['url'] = $seoGoogle->organization_url;

        if ($organizationLogo) {
            $schema['logo'] = $organizationLogo;
            $schema['image'] = $organizationLogo;
        } elseif ($socialImage) {
            $schema['logo'] = $socialImage;
            $schema['image'] = $socialImage;
        }

        if (!empty($seoGoogle->organization_description)) $schema['description'] = $seoGoogle->organization_description;

        if (!empty($seoGoogle->founding_date)) {
            $schema['foundingDate'] = $seoGoogle->founding_date instanceof \Carbon\Carbon ? $seoGoogle->founding_date->format('Y-m-d') : $seoGoogle->founding_date;
        }

        if (!empty($seoGoogle->email)) $schema['email'] = $seoGoogle->email;
        if (!empty($seoGoogle->telephone)) $schema['telephone'] = $seoGoogle->telephone;

        $address = [];

        if (!empty($seoGoogle->street_address)) $address['streetAddress'] = $seoGoogle->street_address;
        if (!empty($seoGoogle->address_locality)) $address['addressLocality'] = $seoGoogle->address_locality;
        if (!empty($seoGoogle->address_region)) $address['addressRegion'] = $seoGoogle->address_region;
        if (!empty($seoGoogle->postal_code)) $address['postalCode'] = $seoGoogle->postal_code;
        if (!empty($seoGoogle->address_country)) $address['addressCountry'] = $seoGoogle->address_country;

        if (!empty($address)) $schema['address'] = array_merge(['@type' => 'PostalAddress'], $address);

        $contactPoint = [];

        if (!empty($seoGoogle->telephone)) $contactPoint['telephone'] = $seoGoogle->telephone;
        if (!empty($seoGoogle->contact_type)) $contactPoint['contactType'] = $seoGoogle->contact_type;
        if (!empty($seoGoogle->email)) $contactPoint['email'] = $seoGoogle->email;
        if (!empty($seoGoogle->area_served)) $contactPoint['areaServed'] = $seoGoogle->area_served;

        if (!empty($seoGoogle->available_languages)) {
            $languages = is_array($seoGoogle->available_languages) ? $seoGoogle->available_languages : array_map('trim', explode(',', $seoGoogle->available_languages));
            $languages = array_values(array_filter($languages));
            if (!empty($languages)) $contactPoint['availableLanguage'] = $languages;
        }

        if (!empty($contactPoint)) $schema['contactPoint'] = array_merge(['@type' => 'ContactPoint'], $contactPoint);

        if (!empty($seoGoogle->opening_hours)) {
            $openingHours = $seoGoogle->opening_hours;

            if (is_string($openingHours)) {
                $decodedOpeningHours = json_decode($openingHours, true);
                if (json_last_error() === JSON_ERROR_NONE) $openingHours = $decodedOpeningHours;
            }

            if (!empty($openingHours)) $schema['openingHoursSpecification'] = $openingHours;
        }

        if (!empty($seoGoogle->slogan)) $schema['slogan'] = $seoGoogle->slogan;

        if (!empty($seoGoogle->organization_keywords)) {
            $organizationKeywords = is_array($seoGoogle->organization_keywords) ? $seoGoogle->organization_keywords : array_map('trim', explode(',', $seoGoogle->organization_keywords));
            $organizationKeywords = array_values(array_filter($organizationKeywords));
            if (!empty($organizationKeywords)) $schema['keywords'] = $organizationKeywords;
        }
    @endphp

    <title>{{ isset($blogInner) && !empty($blogInner->title) ? $blogInner->title : $seoTitle }}</title>
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no">

    @include('client/script-seo-google/script-head')
    
    @if(isset($blogInner))

        @php
            $blogDescription = Str::limit(strip_tags($blogInner->text ?? $seoDescription), 150);
            $blogImage = !empty($blogInner->path_image_thumbnail) ? asset('storage/' . $blogInner->path_image_thumbnail) : $socialImage;
        @endphp

        @if(!empty($blogDescription))
            <meta name="description" content="{{ $blogDescription }}">
        @endif

        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $blogInner->title ?? $seoTitle }}">
        <meta property="og:description" content="{{ $blogDescription }}">

        @if($blogImage)
            <meta property="og:image" content="{{ $blogImage }}">
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $blogInner->title ?? $seoTitle }}">
        <meta name="twitter:description" content="{{ $blogDescription }}">
            
        @if($blogImage)
            <meta name="twitter:image" content="{{ $blogImage }}">
        @endif

        @elseif(isset($templateThemeInner))

            @php
                $templateImage = !empty($templateThemeInner->preview[0])
                    ? asset('storage/' . $templateThemeInner->preview[0])
                    : $socialImage;

                $templateTitle = $templateThemeInner->title ?? $seoTitle;
                $templateDescription = $templateThemeInner->description ? $templateThemeInner->description : 'Confira este template na plataforma Whi Web.';        
            @endphp

            <meta name="description" content="{{ $templateDescription }}">

            <meta property="og:url" content="{{ url()->current() }}">
            <meta property="og:type" content="website">
            <meta property="og:title" content="{{ $templateTitle }}">
            <meta property="og:description" content="{{ $templateDescription }}">

            @if($templateImage)
                <meta property="og:image" content="{{ $templateImage }}">
            @endif

            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:url" content="{{ url()->current() }}">
            <meta name="twitter:title" content="{{ $templateTitle }}">
            <meta name="twitter:description" content="{{ $templateDescription }}">

            @if($templateImage)
                <meta name="twitter:image" content="{{ $templateImage }}">
            @endif

        @else

        @if(!empty($seoDescription))
            <meta name="description" content="{{ $seoDescription }}">
        @endif

        @if(!empty($seoKeywords))
            <meta name="keywords" content="{{ $seoKeywords }}">
        @endif

        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">

        @if($socialImage)
            <meta property="og:image" content="{{ $socialImage }}">
        @elseif($organizationLogo)
            <meta property="og:image" content="{{ $organizationLogo }}">
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:url" content="{{ url()->current() }}">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">

        @if($socialImage)
            <meta name="twitter:image" content="{{ $socialImage }}">
        @elseif($organizationLogo)
            <meta name="twitter:image" content="{{ $organizationLogo }}">
        @endif

    @endif
    
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="copyright" content="Direitos reservados WHI">
    <meta name="author" content="WHI">

    @if($favicon)
        <link rel="shortcut icon" href="{{ $favicon }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap" onload="this.onload=null;this.rel='stylesheet'">

    <noscript>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@200..800&display=swap">
    </noscript>

    <link href="{{ asset('build/client/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('build/client/themes/corretora/tp-01/css/style.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('build/client/themes/corretora/tp-01/css/responsivo.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('build/client/css/default.css') }}" rel="stylesheet" type="text/css">
    <link rel="preload" href="{{ asset('build/client/lgpd/style.css') }}" as="style"  onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet"  href="{{ asset('build/client/lgpd/style.css') }}">
    </noscript>

    <link rel="preload" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"></noscript>

    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></noscript>

    <link href="{{ asset('build/client/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link rel="preload" href="{{ asset('build/client/bootstrap-icons/bootstrap-icons.css') }}" as="style" onload="this.rel='stylesheet'">

    <!-- Lucide Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.4.47/css/materialdesignicons.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

    
    <style>
        :root {
            /* Cores Gerais */
            --primary-color: {{ $tenantTheme->primary_color ? $tenantTheme->primary_color : '#10513D' }};
            --secondary-color: {{ $tenantTheme->secondary_color ? $tenantTheme->secondary_color : '#FDC20C' }};
            --accent-color: {{ $tenantTheme->accent_color ? $tenantTheme->accent_color : 'rgba(16, 81, 61, 0.5)' }};
            --text-color: {{ $tenantTheme->text_color ? $tenantTheme->text_color : '#565656' }};
            
            /* Header */
            --text-color-header: {{ $tenantTheme->text_color_header ? $tenantTheme->text_color_header : '#FFFFFF' }};
            --bg-header: {{ $tenantTheme->bg_header ? $tenantTheme->bg_header : '#10513D' }};

            /* Footer */
            --text-color-footer: {{ $tenantTheme->text_color_footer ? $tenantTheme->text_color_footer : '#FFFFFF' }};
            --bg-footer: {{ $tenantTheme->bg_footer ? $tenantTheme->bg_footer : '#10513D' }};
            
            /* Footer */
            --bg-scroll: {{ $tenantTheme->bg_scroll ? $tenantTheme->bg_scroll : '#F8F9FA' }};
            
            /* Botões */
            --color-button-one: {{ $tenantTheme->color_button_one ? $tenantTheme->color_button_one : "#FFF" }};
            --color-button-two: {{ $tenantTheme->color_button_two ? $tenantTheme->color_button_two : '#000' }};
            --text-button-one: {{ $tenantTheme->text_button_one ? $tenantTheme->text_button_one : 'Botão 1' }};
            --bg-button-one: {{ $tenantTheme->bg_button_one ? $tenantTheme->bg_button_one : '#10513D' }};
            --text-button-two: {{ $tenantTheme->text_button_two ? $tenantTheme->text_button_two : 'Botão 2' }};
            --bg-button-two: {{ $tenantTheme->bg_button_two ? $tenantTheme->bg_button_two : '#FDC20C' }};
            
            /* Copyright */
            --copyright-text: {{ $tenantTheme->copyright ? $tenantTheme->copyright  : '© 2024 Todos os direitos reservados' }};
        }
        body{
            background: #fff;
        }
        /* ===== CORES (Text Colors) ===== */
        @media (max-width: 575.98px) {
            .hero-title.font-50{
                font-size: 1.3rem !important
            }
            .font-45{
                font-size: 1.8125rem !important;
            }
        }
        .feature-card p{
            font-size: 0.95rem;
        }
        .primary-color {
            color: var(--primary-color);
        }

        .secondary-color {
            color: var(--secondary-color);
        }

        .accent-color {
            color: var(--accent-color);
        }

        .text-color {
            color: var(--text-color);
        }
        .text-grey{
            color: #565656;
        }
        .text-color-header {
            color: var(--text-color-header);
        }
        .text-color-footer {
            color: var(--text-color-footer);
        }
        .color-button-one {
            color: var(--color-button-one);
        }
        .color-button-two {
            color: var(--color-button-two);
        }

        /* ===== BACKGROUNDS ===== */
        .bg-primary-color {
            background: var(--primary-color);
        }

        .bg-secondary-color {
            background: var(--secondary-color);
        }

        .bg-accent-color {
            background: var(--accent-color);
        }

        .bg-header {
            background: var(--bg-header);
        }

        .bg-footer {
            background: var(--bg-footer);
        }

        .bg-scroll {
            background: var(--bg-scroll);
        }

        .bg-button-one {
            background: var(--bg-button-one);
        }

        .bg-button-two {
            background: var(--bg-button-two);
        }
        .bg-grey-light{
            background: #E9E9E9;
        }
    </style>
</head>

<body>
    <div id="organization" hidden></div>

    <header class="{{ request()->routeIs('index') ? 'bg-transparent' : 'bg-header' }} position-relative" style="z-index: 10;">
        <nav class="navbar navbar-expand-lg navbar-light py-2">
            <div class="container">

                <!-- Logo -->
                <a class="navbar-brand me-5" href="{{route('index')}}">
                    <img src="{{asset('storage/' .$tenantTheme->path_image_logo_header)}}" alt="Girollato" height="70">
                </a>

                <!-- Mobile -->
                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarSite">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse align-items-baseline mt-4" id="navbarSite">

                    <ul class="navbar-nav mx-auto align-items-lg-center gap-1">

                        <li class="nav-item">
                            <a class="nav-link font-changa font-18 font-semibold font-header text-color-header font-md {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">
                                Home
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-changa font-18 font-semibold font-header text-color-header font-md {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                                Quem Somos
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-changa font-18 font-semibold font-header text-color-header font-md {{ request()->routeIs('imoveis', 'imovel.detail') ? 'active' : '' }}" href="{{ route('imoveis') }}">
                                Imóveis
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link font-changa font-18 font-semibold font-header text-color-header font-md {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                                Contato
                            </a>
                        </li>

                    </ul>

                    <div class="d-flex flex-column col-auto col-lg-2 gap-2 justify-content-center align-items-center">
                        @if ($tenantTheme->link_header)                        
                            <!-- Botões -->
                            <div class="col-12 col-lg-10 d-flex justify-content-center gap-2 align-items-center btn-header bg-button-one rounded-2 py-2 px-3 px-lg-3 hover-zoom">
                                <a href="{{$tenantTheme->link_header}}" target="_blank" rel="noopener noreferrer" class="font-changa font-15 font-medium text-decoration-none color-button-one">
                                    {{ $tenantTheme->btn_title_header }}
                                </a>
    
                                <svg width="9" height="13" viewBox="0 0 9 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.78794 12.474L8.02494 6.237L1.78794 0L0.02079 1.76715L4.46985 6.237L0 10.7069L1.78794 12.474Z" fill="var(--color-button-one)"/>
                                </svg>
    
                            </div>
                        @endif
    
                        @if ($tenantTheme->link_condomino || $tenantTheme->link_cadastro)
                            <div class="links-uteis d-flex justify-content-between align-items-center col-12">
                                @if ($tenantTheme->link_condomino)
                                    <div class="condomino d-flex gap-2 justify-content-center align-items-center">
                                <svg width="10" height="10" viewBox="0 0 10 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_5466_1401)">
                                <path d="M8.43469 -0.0297852H4.32585C3.486 -0.0288552 2.80562 0.667763 2.80469 1.5276V3.17474C2.80469 3.43794 3.01272 3.65093 3.2698 3.65093C3.52689 3.65093 3.73492 3.43794 3.73492 3.17474V1.5276C3.73537 1.1937 3.99972 0.92306 4.32585 0.922596H8.43469C8.76082 0.923061 9.02516 1.1937 9.02562 1.5276V8.47236C9.02516 8.80625 8.76082 9.07689 8.43469 9.07736H4.32585C3.99972 9.07689 3.73537 8.80625 3.73492 8.47236V6.82522C3.73492 6.56201 3.52689 6.34902 3.2698 6.34902C3.01272 6.34902 2.80469 6.56201 2.80469 6.82522V8.47236C2.8056 9.3322 3.48601 10.0288 4.32585 10.0297H8.43469C9.27454 10.0288 9.95492 9.33219 9.95585 8.47236V1.5276C9.95494 0.667751 9.27452 -0.0288328 8.43469 -0.0297852Z" fill="#E9E9E9"/>
                                <path d="M5.01211 5.83154C4.83042 6.01755 4.83042 6.31889 5.01211 6.50489C5.19379 6.69089 5.48813 6.6909 5.66981 6.50489L6.81079 5.33674C6.81261 5.33488 6.81397 5.33255 6.81579 5.33069C6.83532 5.31023 6.85304 5.28791 6.86848 5.26419C6.87665 5.25164 6.88211 5.23862 6.88892 5.2256H6.88937C6.90709 5.19723 6.91981 5.16561 6.92662 5.13212C6.93025 5.1191 6.93525 5.10655 6.93797 5.09306V5.09353C6.94978 5.03168 6.94978 4.96843 6.93797 4.90659C6.93525 4.8931 6.93025 4.88054 6.92662 4.86752V4.86799C6.9198 4.83451 6.90709 4.80288 6.88937 4.77452C6.88256 4.7615 6.87711 4.74801 6.86893 4.73592H6.86848C6.85304 4.7122 6.83532 4.68988 6.81579 4.66942C6.81397 4.66756 6.81261 4.66524 6.81079 4.66338L5.66981 3.49522C5.48812 3.30921 5.19378 3.30921 5.01211 3.49522C4.83043 3.68123 4.83042 3.98258 5.01211 4.16858L5.35913 4.52386H0.508085C0.251004 4.52386 0.0429688 4.73685 0.0429688 5.00005C0.0429688 5.26326 0.251004 5.47625 0.508085 5.47625H5.35913L5.01211 5.83154Z" fill="#E9E9E9"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_5466_1401">
                                <rect width="10" height="10" fill="white"/>
                                </clipPath>
                                </defs>
                                </svg>
    
                                        <a href="{{ $tenantTheme->link_condomino }}" class="font-changa font-12 font-regular font-header text-color-header text-decoration-none" target="_blank" rel="noopener noreferrer">{{ $tenantTheme->name_condomino ?: 'Condômino' }}</a>
                                    </div>
                                @endif
                                @if ($tenantTheme->link_cadastro)
                                    <div class="cadastro d-flex gap-2 justify-content-center align-items-center">
                                <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_5466_1384)">
                                <path d="M5.48828 0C7.00589 0 8.23828 1.23239 8.23828 2.75C8.23828 4.26761 7.00589 5.5 5.48828 5.5C3.97067 5.5 2.73828 4.26761 2.73828 2.75C2.73828 1.23239 3.97067 0 5.48828 0ZM5.48828 0.785714C4.404 0.785714 3.524 1.66571 3.524 2.75C3.524 3.83429 4.404 4.71429 5.48828 4.71429C6.57257 4.71429 7.45257 3.83429 7.45257 2.75C7.45257 1.66571 6.57257 0.785714 5.48828 0.785714Z" fill-rule="evenodd" clip-rule="evenodd" fill="#E9E9E9"/>
                                <path d="M10.1374 9.82144C10.1374 9.60439 10.3136 9.42819 10.5307 9.42819C10.7469 9.42819 10.9231 9.60439 10.9231 9.82144C10.9231 10.0947 10.8269 10.3611 10.649 10.5739C10.4268 10.8378 10.1 10.9901 9.75692 10.9901C7.83408 11.0003 3.15678 11.0003 1.23394 11.0003C0.885799 11.0003 0.555539 10.8463 0.331675 10.5799C0.107812 10.3143 0.0124847 9.96274 0.0720681 9.61971C0.0720681 9.61801 0.0729123 9.6163 0.0729123 9.6146C0.550431 7.05336 2.79673 5.10669 5.49416 5.10669C5.71121 5.10669 5.88741 5.28289 5.88741 5.49994C5.88741 5.71699 5.71121 5.89319 5.49416 5.89319C3.18232 5.89319 1.25607 7.56068 0.845799 9.7576C0.827072 9.87081 0.858571 9.98657 0.932624 10.0742C1.00753 10.1628 1.11732 10.2138 1.23394 10.2138C3.15508 10.2138 7.83068 10.2138 9.75267 10.2036H9.75438C9.86758 10.2036 9.97483 10.1543 10.0472 10.0674C10.1059 9.99849 10.1374 9.91082 10.1374 9.82144Z" fill-rule="evenodd" clip-rule="evenodd" fill="#E9E9E9"/>
                                <path d="M6.99817 5.59387C7.90902 4.68302 9.38834 4.68302 10.2992 5.59387C11.21 6.50472 11.21 7.98405 10.2992 8.8949C9.38834 9.80575 7.90902 9.80575 6.99817 8.8949C6.08732 7.98405 6.08732 6.50472 6.99817 5.59387ZM7.5539 6.1496C6.94954 6.75396 6.94954 7.73481 7.5539 8.33917C8.15826 8.94352 9.13911 8.94353 9.74347 8.33917C10.3478 7.73481 10.3478 6.75396 9.74347 6.1496C9.13911 5.54524 8.15825 5.54524 7.5539 6.1496Z" fill-rule="evenodd" clip-rule="evenodd" fill="#E9E9E9"/>
                                <path d="M9.34971 6.85127C9.56673 6.85127 9.74281 7.02734 9.74281 7.24436C9.74281 7.46138 9.56673 7.63745 9.34971 7.63745H7.94779C7.73077 7.63745 7.55469 7.46138 7.55469 7.24436C7.55469 7.02734 7.73077 6.85127 7.94779 6.85127H9.34971Z" fill-rule="evenodd" clip-rule="evenodd" fill="#E9E9E9"/>
                                <path d="M9.04009 7.94541C9.04009 8.16243 8.86402 8.33851 8.647 8.33851C8.42998 8.33851 8.25391 8.16243 8.25391 7.94541V6.54349C8.25391 6.32647 8.42998 6.15039 8.647 6.15039C8.86402 6.15039 9.04009 6.32647 9.04009 6.54349V7.94541Z" fill-rule="evenodd" clip-rule="evenodd" fill="#E9E9E9"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_5466_1384">
                                <rect width="11" height="11" fill="white"/>
                                </clipPath>
                                </defs>
                                </svg>
    
                                        <a href="{{ $tenantTheme->link_cadastro }}" class="font-changa font-12 font-regular font-header text-color-header text-decoration-none" target="_blank" rel="noopener noreferrer">{{ $tenantTheme->name_cadastro ?: 'Cadastre-se' }}</a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </nav>
    </header>

    <main>
        @yield('content') 
    </main>

    <!-- Toast de Notificação -->
    <div id="cta-toast" class="cta-toast">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
      <span id="toast-message">Copiado com sucesso!</span>
    </div>

    {{-- footer tp-01 --}}
    <footer class="bg-footer border-top pt-3 pt-lg-5 pb-3">
        <div class="container">

            <!-- Linha principal -->
            <div class="row align-items-start justify-content-between">

                <!-- Logo + botão -->
                <div class="col-lg-3 mb-4 mb-lg-0">
                    {{-- Pegar tamanho/proporção da logo --}}
                    @php
                        $logoPath = storage_path('app/public/' . $tenantTheme->path_image_logo_footer);
                        $dimensions = file_exists($logoPath) ? @getimagesize($logoPath) : null;
                    @endphp

                    <img src="{{asset('storage/' .$tenantTheme->path_image_logo_footer)}}" alt="{{ $tenantTheme->name }}" width="{{ $dimensions[0] ?? 200 }}" height="{{ $dimensions[1] ?? 60 }}" loading="lazy" style="max-width:100%;height:auto;">

                    @if ($tenantTheme->link <> null)                        
                        <div class="mt-3 mt-lg-5">
                            <a href="{{ $tenantTheme->link }}" target="_blank" rel="noopener noreferrer" class="bg-button-two color-button-two px-4 py-2 font-changa font-16 font-medium text-decoration-none hover-zoom">
                                {{$tenantTheme->btn_title}}
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Mapa do site -->
                <div class="col-lg-4 mb-4 mb-0 text-start">
                    <div class="text-color-footer mb-3 position-relative d-inline-block font-changa font-16 font-bold map-footer">
                        Mapa do Site
                        <span class="d-block bg-accent-color mt-1" style="height:3px; width:40px;"></span>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li><a href="{{route('index')}}" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Início</a></li>
                                <li><a href="{{route('index')}}#why_sec" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Como funciona</a></li>
                                <li><a href="{{route('index')}}#plans" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Planos</a></li>
                            </ul>
                        </div>

                        <div class="col-6">
                            <ul class="list-unstyled">
                                <li><a href="{{route('index')}}#templates" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Modelos</a></li>
                                <li><a href="{{ request()->routeIs('index') ? '#depoiment' : route('index') . '#depoiment' }}" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Depoimentos</a></li>
                                <li><a href="{{ request()->routeIs('index') ? '#faq' : route('index') . '#faq' }}" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">FAQ</a></li>
                                <li><a href="{{route('index')}}#contact_sec" class="text-start text-color-footer font-changa font-16 font-regular text-decoration-none d-block mb-2">Contato</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 col-12 text-start">

                    @includeIf('client.components.newsletter.tp-01') 

                </div>
            </div>

            <!-- Linha inferior -->
            <hr class="border-light opacity-25 my-0 mb-3 my-lg-4 border-color-footer">

            <div class="row align-items-center">
                @php
                    $cnpj = !empty($tenantTheme->cnpj) ? preg_replace('/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/', '$1.$2.$3/$4-$5', preg_replace('/\D/', '', $tenantTheme->cnpj)) : '';
                @endphp

                <div class="row align-items-center g-4 m-0">
                    <div class="col-12 col-lg-5 text-center text-lg-start small text-color-footer m-0 p-0">
                        <p id="footer-text" class="mb-0 text-color-footer"></p>
                    </div>

                    <div class="col-12 col-lg-3 text-center small text-color-footer mt-0">
                        @if ($tenantTheme->privacy_policy <> null)                            
                            <a href="#" class="text-color-footer text-decoration-none" data-bs-toggle="modal" data-bs-target="#privacyModal">Política de Privacidade</a>
                            <span class="mx-1">|</span>
                        @endif
                        @if ($tenantTheme->terms_of_use <> null)                            
                            <a href="#" class="text-color-footer text-decoration-none" data-bs-toggle="modal" data-bs-target="#termsModal">Termos de Uso</a>
                        @endif
                    </div>

                    <div class="col-12 col-lg-4 m-0 p-0">
                        <div class="d-flex justify-content-center justify-content-lg-end align-items-center gap-3">
                            <a href="http://whiweb.com.br/" target="_blank" rel="noopener noreferrer" class="text-color-footer text-decoration-none d-flex align-items-center gap-2">
                                <span class="font-13">Sistema</span>
                                <img src="{{asset('build/client/themes/default/images/whi-web.png')}}" title="Whi Web" alt="WHI Web" height="50" class="logo-system" loading="lazy">
                            </a>

                            <span class="text-color-footer opacity-50">|</span>

                            <a href="https://www.whi.dev.br/" target="_blank" rel="noopener noreferrer" class="text-color-footer text-decoration-none d-flex align-items-center gap-2">
                                <span class="font-13">Desenvolvido por</span>
                                <img src="{{asset('build/client/themes/default/images/whi.png')}}" title="Agência WHI" alt="WHI" height="25" class="logo-system" loading="lazy">
                            </a>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const currentYear = new Date().getFullYear();
                        const footerText = document.getElementById('footer-text');

                        if (footerText) {
                            footerText.innerHTML = `© ${currentYear} <span>{{ $tenantTheme->copyright }} - Todos os direitos reservados{{ $cnpj ? ' | ' . $cnpj : '' }}.</span>`;
                        }
                    });
                </script>
            </div>

        </div>
    </footer>

    <!-- Modal Política de Privacidade -->
    <div class="modal fade" id="privacyModal" tabindex="-1" aria-labelledby="privacyModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="privacyModalLabel">Política de Privacidade</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    {!! $tenantTheme->privacy_policy !!}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Termos de Uso -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Termos de Uso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    {!! $tenantTheme->terms_of_use !!}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <a href="#" id="scroll-top" class="scroll-top bg-accent-color d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('build/client/bootstrap/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('build/client/lgpd/script.js') }}"></script>
    <script src="{{ asset('build/client/themes/corretora/tp-01/js/default.js') }}"></script>
    <script src="{{ asset('build/client/js/default.js') }}"></script>

</body>
</html>
