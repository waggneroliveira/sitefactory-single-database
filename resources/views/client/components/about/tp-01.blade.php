@foreach($abouts as $about)
    <section class="about">
        <div class="container">
            <div class="row align-items-start">
            @if (isset($about->path_image) && $about->path_image <> null)                    
                <!-- IMAGEM (fora do container) -->
                <div class="col-12 col-lg-5 about-image">
                    <img
                    src="{{asset('storage/'.$about->path_image)}}"
                    alt="{{$about->title}}"
                    class="img-fluid w-100 rounded-3"
                    loading="lazy"
                    >
                </div>
            @endif
            <!-- TEXTO (dentro do container) -->
            <div class="col-12 col-lg-7 mt-4 mt-lg-0 z-3">
                <div class="container position-relative">
                    <span class="about-subtitle text-dark font-changa font-16 font-bold d-block mb-2">
                        {{$about->subtitle}}
                    </span>

                    <h3 class="about-title font-changa font-50 font-bold mb-3 primary-color">
                        {{$about->title}}
                    </h3>

                    <!-- Conteúdo adicional opcional -->
                    <div class="description text-muted">
                        {!! $about->text !!}
                    </div>

                    @if ($about->link <> null)                        
                        <div class="btn-about my-4 d-flex justify-content-center justify-content-lg-start">
                            <a href="{{$about->link}}" class="d-flex justify-content-center gap-2 align-items-center btn-header bg-button-one color-button-one rounded-2 py-2 px-3 px-lg-3 text-decoration-none hover-zoom" rel="noopener noreferrer">
                                Conheça a SCR
                                <svg class="ms-2" width="9" height="13" viewBox="0 0 9 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.78794 12.474L8.02494 6.237L1.78794 -1.90735e-06L0.02079 1.76715L4.46985 6.237L0 10.7068L1.78794 12.474Z" fill="var(--color-button-one)"/>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            </div>
        </div>
    </section>
@endforeach