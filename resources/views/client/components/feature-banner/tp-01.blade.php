<div class="featured-banner py-5">
    <div class="container">

        <a href="#" class="d-block position-relative rounded-4 featured-banner__card">

            <!-- Imagem -->
            <img
                src="{{asset('build/client/themes/corretora/tp-01/images/slide.jpg')}}"
                class="featured-banner__image"
                alt="Marina Vista">

            <!-- Overlay -->
            <div class="featured-banner__overlay">

                <div class="row align-items-center h-100 position-relative z-3">

                    <div class="col-lg-4">

                        <span class="featured-banner__tag d-block font-changa font-15 font-semibold text-uppercase color-yellow p-0 text-start mb-3">
                            Lançamento
                        </span>

                        <h2 class="featured-banner__title font-changa font-24 font-semibold text-white">
                            Viva o extraordinário todos os dias
                        </h2>

                        <p class="featured-banner__description font-changa font-15 font-regular">
                            Apartamentos na planta com lazer completo,
                            localização privilegiada e condições especiais.
                        </p>

                        <button class="btn featured-banner__button font-15 font-regular bg-yellow color-green rounded-2 px-3">
                            Quero saber mais
                        </button>

                    </div>

                    <div class="col-lg-4 text-center">

                        <img
                            src="{{asset('build/client/themes/corretora/tp-01/images/lg.png')}}"
                            class="featured-banner__logo"
                            alt="Marina Vista">

                    </div>

                    <div class="col-lg-4">

                        <!-- Espaço vazio para destacar a imagem -->
                    </div>

                </div>

            </div>

        </a>

    </div>
</div>


<style>
    .featured-banner__card{
    overflow:hidden;
    min-height:280px;
    text-decoration:none;
}

.featured-banner__image{
    position:absolute;
    inset:0;
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.8s;
}

/* Overlay */

.featured-banner__overlay{
    position:absolute;
    inset:0;
    z-index:2;
    padding:45px;
    background:
    linear-gradient(
        90deg,
        rgba(25,170,210,.95) 0%,
        rgba(25,170,210,.85) 30%,
        rgba(25,170,210,.45) 55%,
        rgba(0,0,0,0) 80%
    );
}
.featured-banner__overlay::before{
    content:'';
    position:absolute;
    inset:0;
    background:
        radial-gradient(circle at left,var(--green-color),transparent 45%);
    pointer-events:none;
}

.featured-banner__card:hover .featured-banner__image{
    transform:scale(1.06);
}

.featured-banner__description{
    color:#eefcff;
    max-width:340px;
    margin-bottom:28px;
}

.featured-banner__button{
    background: var(--yellow-color);
}

.featured-banner__button:hover{
    background:var(--green-color);
}

.featured-banner__logo{
    max-width:180px;
    width:100%;
    filter:drop-shadow(0 10px 20px rgba(0,0,0,.25));
}

</style>