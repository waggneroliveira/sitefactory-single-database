@extends($theme->core('client'))

@section('content')
    @if ($bannerInner)
        @include('client.components.banner-inner.tp-01')
    @endif

    <section class="py-5" id="imoveis">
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