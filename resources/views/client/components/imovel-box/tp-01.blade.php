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
    <div class="col-md-6 col-lg-3">
        <div class="card bg-transparent border-1 shadow-sm card-shadow h-100">
            <div class="image position-relative">
                <div class="status d-flex justify-content-between align-items-start position-absolute">
                    <span class="badge badge-featured rounded-2 text-uppercase font-changa font-12 font-semibold color-yellow"></i> {{$realEstate->tag->name}}</span>
                </div>
                <img src="{{asset('build/client/themes/corretora/tp-01/images/slide.jpg')}}" class="card-img-top property-img" alt="Apartamento moderno">
            </div>
            <div class="card-body bg-transparent">
                <h5 class="card-title font-changa font-15 font-semibold color-yellow my-0">{{$realEstate->title}}</h5>
                <p class="card-text text-muted small"> {!! substr(strip_tags($realEstate->description), 0, 100) !!}...</p>
                <div class="d-flex flex-wrap gap-3 mb-3 small">
                    @foreach ($realEstate->features ?? [] as $feature)
                        <div class="d-flex align-items-center gap-1">
                            @if (!empty($feature['icon']))
                                <i class="mdi {{ $feature['icon'] }} font-18"></i>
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
                    <div class="d-flex flex-column">
                        <small>{{$realEstate->feature_price_title}}</small>
                        <span class="font-changa font-20 font-semibold color-yellow text-accent">R$ {{ number_format($realEstate->feature_price, 2, ',', '.') }}</span>
                    </div>
                    <a href="#" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detalhes <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endforeach         
