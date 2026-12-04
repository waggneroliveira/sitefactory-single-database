@extends($theme->core('client'))

@section('content')
    @if ($bannerInner)
        @include('client.components.banner-inner.tp-01')
    @endif

    <section class="py-5">
        <div class="container">
            {{-- <div class="mb-4">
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
            </div> --}}

            @if ($realEstates->isNotEmpty())
                <div class="row g-4">
                    @include('client.components.imovel-box.tp-01')
                </div>
            @else
                <div class="alert alert-light border text-center py-4" role="status">
                    No momento, não há imóveis disponíveis.
                </div>
            @endif
        </div>
    </section>

    @if ($contact)
        @include('client.components.contact.section.tp-01')
    @endif
@endsection