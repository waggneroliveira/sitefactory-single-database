<!-- Card 1 -->
@foreach($realEstates as $realEstate)
    <div class="col-md-6 col-lg-3">
        <div class="card bg-transparent border-1 shadow-sm card-shadow h-100">
            <div class="image position-relative">
                <div class="status d-flex justify-content-between align-items-start position-absolute">
                    <span class="badge badge-featured rounded-2 text-uppercase font-changa font-12 font-semibold color-yellow"></i> {{$realEstate->tag}}</span>
                </div>
                <img src="{{asset('build/client/themes/corretora/tp-01/images/slide.jpg')}}" class="card-img-top property-img" alt="Apartamento moderno">
            </div>
            <div class="card-body bg-transparent">
                <h5 class="card-title font-changa font-15 font-semibold color-yellow my-0">{{$realEstate->title}}</h5>
                <p class="card-text text-muted small"> {{$realEstate->description}}</p>
                <div class="d-flex gap-3 mb-3 small">
                    <span><i class="bi bi-arrows-expand"></i> 84m²</span>
                    <span><i class="bi bi-bed"></i> 3</span>
                    <span><i class="bi bi-car-front"></i> 2 vagas</span>
                </div>
                <div class="d-flex justify-content-between align-items-end">
                    <div class="d-flex flex-column">
                        <small>a partir de</small>
                        <span class="font-changa font-20 font-semibold color-yellow text-accent">R$ 250.000</span>
                    </div>
                    <a href="#" class="btn btn-sm btn-outline-dark rounded-pill px-3">Detalhes <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endforeach         
