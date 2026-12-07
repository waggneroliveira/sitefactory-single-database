
@if ($announcements->isNotEmpty())
    <div class="featured-banner py-5">
        <div class="container">

            <div class="swiper featured-banner__swiper">
                <div class="swiper-wrapper">

                    @foreach ($announcements as $item)
                        <div class="swiper-slide">

                            @if ($item->link)
                                <a
                                    href="{{ $item->link }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="d-block position-relative rounded-4 featured-banner__card"
                                >
                            @else
                                <div class="position-relative rounded-4 featured-banner__card">
                            @endif

                                {{-- Imagem de fundo --}}
                                <picture class="featured-banner__image">
                                    @if ($item->path_image_mobile <> null)
                                        <source
                                            media="(max-width: 767.98px)"
                                            srcset="{{ asset('storage/' . $item->path_image_mobile) }}"
                                        >
                                    @endif

                                    <img
                                        src="{{ asset('storage/' . $item->path_image) }}"
                                        class="d-block w-100 h-100"
                                        alt="{{ $item->title ?? 'Anúncio' }}"
                                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                    >
                                </picture>

                                {{-- Overlay --}}
                                <div class="featured-banner__overlay">

                                    <div class="d-flex align-items-center h-100 position-relative z-3">

                                        {{-- Conteúdo --}}
                                        <div class="col-lg-4">

                                            <span class="featured-banner__tag d-block font-changa font-12 font-semibold text-uppercase text-white opacity-75 mb-1">
                                                {{ $item->subtitle }}
                                            </span>

                                            <h2 class="featured-banner__title font-changa font-24 font-semibold text-white mb-3">
                                                {{ $item->title }}
                                            </h2>

                                            <div class="featured-banner__description font-changa font-15 font-regular text-white opacity-75">
                                                {!! $item->text !!}
                                            </div>

                                            @if ($item->description)
                                                <span class="btn featured-banner__button font-15 font-regular rounded-2 px-3">
                                                    {{ $item->description }}
                                                </span>
                                            @endif

                                        </div>

                                        @if ($item->path_image_mobile <> null)                                            
                                            {{-- Logo / imagem central --}}
                                            <div class="col-lg-4 text-center d-none">

                                                <img
                                                    src="{{ asset('storage/' . $item->path_image_mobile) }}"
                                                    class="featured-banner__logo"
                                                    alt="{{ $item->title ?? 'Destaque' }}"
                                                    loading="lazy"
                                                >

                                            </div>
                                        @endif

                                        {{-- Espaço para imagem --}}
                                        <div class="col-lg-4">
                                        </div>

                                    </div>

                                </div>

                            @if ($item->link)
                                </a>
                            @else
                                </div>
                            @endif

                        </div>
                    @endforeach

                </div>

            </div>

        </div>
    </div>
@endif

<style>
    .featured-banner {
        overflow: hidden;
    }

    .featured-banner__swiper {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
    }

    .featured-banner__swiper .swiper-slide {
        height: auto;
    }

    .featured-banner__card {
        position: relative;
        display: block;
        height: 260px;
        overflow: hidden;
        text-decoration: none;
        color: inherit;
        border-radius: 1rem;
        background: #19aad2;
    }

    /* Imagem de fundo */

    .featured-banner__image {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .featured-banner__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .8s ease;
    }

    .featured-banner__card:hover .featured-banner__image img {
        transform: scale(1.06);
    }

    /* Overlay */

    .featured-banner__overlay {
        position: absolute;
        inset: 0;
        z-index: 2;
        padding: 45px;
        background: linear-gradient(
            90deg,
            rgba(25, 170, 210, .95) 0%,
            rgba(25, 170, 210, .85) 30%,
            rgba(25, 170, 210, .45) 55%,
            rgba(0, 0, 0, 0) 80%
        );
    }

    .featured-banner__overlay::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(
            circle at left,
            var(--primary-color),
            transparent 45%
        );
        pointer-events: none;
    }

    /* Conteúdo */

    .featured-banner__tag {
        letter-spacing: 1px;
    }

    .featured-banner__title {
        line-height: 1.2;
    }

    .featured-banner__description {
        color: #eefcff;
        max-width: 340px;
        margin-bottom: 28px;
    }

    .featured-banner__button {
        background: var(--bg-button-one);
        color: var(--color-button-one);
        border: none;
        transition: .3s ease;
    }

    .featured-banner__button:hover {
        background: var(--primary-color);
        color: #fff;
    }

    .featured-banner__logo {
        max-width: 150px;
        width: 100%;
        filter: drop-shadow(0 10px 20px rgba(0, 0, 0, .25));
    }

    /* Responsividade */

    @media (max-width: 991.98px) {
        .featured-banner__card {
            min-height: 340px;
        }

        .featured-banner__overlay {
            padding: 35px;
        }

        .featured-banner__logo {
            max-width: 140px;
        }
    }

    @media (max-width: 767.98px) {
        .featured-banner {
            padding-top: 20px !important;
            padding-bottom: 20px !important;
        }

        .featured-banner__card {
            min-height: 440px;
        }

        .featured-banner__overlay {
            padding: 35px 25px 55px;
            background: linear-gradient(
                90deg,
                rgba(25, 170, 210, .92) 0%,
                rgba(25, 170, 210, .78) 65%,
                rgba(25, 170, 210, .35) 100%
            );
        }

        .featured-banner__overlay .row {
            align-content: center;
        }

        .featured-banner__overlay .col-lg-4 {
            width: 100%;
        }

        .featured-banner__logo {
            display: none;
        }

        .featured-banner__description {
            max-width: 100%;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const bannerElement = document.querySelector('.featured-banner__swiper');

        if (!bannerElement) return;

        const totalSlides = bannerElement.querySelectorAll('.swiper-slide').length;

        new Swiper('.featured-banner__swiper', {
            slidesPerView: 1,
            spaceBetween: 0,

            loop: totalSlides > 1,

            speed: 800,

            autoplay: totalSlides > 1 ? {
                delay: 7000,
                disableOnInteraction: false,
                pauseOnMouseEnter: false,
            } : false,

            effect: 'slide',

            allowTouchMove: false,
            simulateTouch: false,
            grabCursor: false,

            observer: true,
            observeParents: true,
        });

    });
</script>
