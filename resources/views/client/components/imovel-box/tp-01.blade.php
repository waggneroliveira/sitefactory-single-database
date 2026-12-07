<!-- Card 1 -->
@foreach($realEstates as $realEstate)
    @php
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
    @endphp
    @php
        $imageUrl = $realEstate->about_path_image
            ? asset('storage/'.$realEstate->about_path_image)
            : ($realEstate->reason_path_image
                ? asset('storage/'.$realEstate->reason_path_image)
                : asset('build/client/themes/corretora/tp-01/images/slide.jpg'));
    @endphp
    <div class="col-md-6 col-lg-3">
        <div class="card bg-transparent border-1 shadow-sm card-shadow h-100">
            <div class="image position-relative">
                <div class="status d-flex justify-content-between align-items-start position-absolute">
                    @if ($realEstate->tag)
                        <span class="font-8 rounded-2 bg-button-one color-button-one py-1 px-2 text-uppercase font-changa font-semibold">
                            {{ $realEstate->tag->name }}
                        </span>
                    @endif
                </div>
                <img src="{{ $imageUrl }}" class="card-img-top property-img" alt="{{ $realEstate->title }}" loading="lazy">
            </div>
            <div class="card-body bg-transparent">
                <h5 class="card-title font-changa font-15 font-semibold color-yellow mt-0 mb-1">{{ $realEstate->title }}</h5>
                <p class="card-text text-muted font-12 text-muted">{{ \Illuminate\Support\Str::limit(strip_tags($realEstate->description ?? ''), 100) }}</p>
                <div class="d-flex flex-wrap gap-3 mb-3 font-12">
                    @foreach ($features as $feature)
                        <div class="d-flex align-items-center gap-1 text-muted">
                            @if (!empty($feature['icon']))
                                <i class="mdi accent-color {{ $feature['icon'] }} font-18"></i>
                            @endif

                            @if (!empty($feature['quantity']))
                                <span>{{ $feature['quantity'] }}</span>
                            @endif

                            @if (!empty($feature['name']))
                                <span>{{ $feature['name'] }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    @if ($realEstate->feature_price !== null)
                        <div class="d-flex flex-column">
                            <small class="text-muted">{{ $realEstate->feature_price_title }}</small>
                            <span class="font-changa font-20 font-semibold primary-color text-accent">R$ {{ number_format($realEstate->feature_price, 2, ',', '.') }}</span>
                        </div>
                    @endif
                    <a href="{{ route('imovel.detail', ['slug' => $realEstate->slug]) }}" class="hover-zoom bg-button-two color-button-two rounded-2 font-12 font-semibold text-decoration-none py-2 px-3">Ver imóvel <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endforeach         
