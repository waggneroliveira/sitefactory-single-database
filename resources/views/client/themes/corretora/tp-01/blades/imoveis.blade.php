@extends($theme->core('client'))

@section('content')
    @if ($bannerInner)
        @include('client.components.banner-inner.tp-01')
    @endif

    <section class="py-5 position-relative" id="imoveis">
        <div class="position-absolute end-0 top-0" style="z-index: -1">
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
            <div class="mb-4">
                @if ($realEstateSection && $realEstateSection->tag)
                    <span class="font-changa font-16 font-semibold text-uppercase color-green">
                        {{ $realEstateSection->tag }}
                    </span>
                @endif
                <h1 class="font-changa font-40 font-bold color-yellow mb-2">
                    {{ $realEstateSection->title ?? 'Imóveis disponíveis' }}
                </h1>
                @if ($realEstateSection && $realEstateSection->description)
                    <p class="font-changa font-16 text-muted mb-0">
                        {{ $realEstateSection->description }}
                    </p>
                @endif
            </div>

            @include('client.components.real-estate-search.tp-01')

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <p class="text-muted mb-0" aria-live="polite">
                    {{ $realEstates->total() }} {{ $realEstates->total() === 1 ? 'imóvel encontrado' : 'imóveis encontrados' }}
                </p>
                @if ($filters['q'] || $filters['tag_id'] || isset($filters['min_price']) || isset($filters['max_price']))
                    <a href="{{ route('imoveis') }}#imoveis" class="small">Remover filtros</a>
                @endif
            </div>

            @if ($realEstates->isNotEmpty())
                <div class="row g-4">
                    @include('client.components.imovel-box.tp-01')
                </div>
            @else
                <div class="alert alert-light border text-center py-4" role="status">
                    Nenhum imóvel encontrado com esses filtros. Tente alterar os critérios da busca.
                </div>
            @endif

            @if ($realEstates->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $realEstates->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>

    @if ($contact)
        @include('client.components.contact.section.tp-01')
    @endif
@endsection