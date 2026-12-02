<div class="position-relative col-12">
    <!-- Carrossel Infinito (Estilo Timeline Continuous) -->
    <div class="swiper partners-swiper overflow-hidden my-4">
        <div class="swiper-wrapper ease-linear-wrapper">
            @foreach ($partners as $partner)
                <div class="swiper-slide d-flex justify-content-center align-items-center">
                    <div class="partner-card border-0 d-flex justify-content-center align-items-center">
                        @if (isset($partner->path_image) && $partner->path_image <> null)
                            <img src="{{ asset('storage/'.$partner->path_image) }}" alt="Logo do parceiro" loading="lazy" class="partner-logo"/>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
</div>
</div>

<style>
    .partner-logo {
        max-height: 48px;
        width: auto;
        object-fit: contain;
        filter: opacity(.85);
        transition: filter .3s;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.partners-swiper', {
            loop: true,
            loopAdditionalSlides: 5, // Duplica os slides na fila para não dar "tranco" ou parar
            freeMode: {
                enabled: true,
                momentum: false,
            },
            slidesPerView: 3,
            spaceBetween: 30,
            speed: 4000, // Velocidade do deslizamento
            autoplay: {
                delay: 0,
                disableOnInteraction: true, // Para o carrossel assim que o usuário clicar/interagir
                pauseOnMouseEnter: false,   // Altere para true se quiser que pare apenas ao passar o mouse
            },
            breakpoints: {
                576: {
                    slidesPerView: 4,
                    spaceBetween: 40,
                },
                768: {
                    slidesPerView: 6,
                    spaceBetween: 50,
                },
                1200: {
                    slidesPerView: 6,
                    spaceBetween: 60,
                }
            }
        });
    });
</script>