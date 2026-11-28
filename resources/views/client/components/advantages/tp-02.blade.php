
<section class="transparency-section py-5 position-relative">
    <img src="{{asset('build/client/images/themes/corretora/firu.png')}}" alt="Firula" class="firu position-absolute end-0 bottom-0">

    <div class="container position-relative z-10">

        <!-- Cabeçalho -->
        <div class="row align-items-center mb-4 mb-lg-5">
            <div class="col-lg-5 mb-3 mb-lg-0">
                <span class="font-changa font-15 font-bold text-uppercase">
                    POR QUE DEVO INVESTIR?
                </span>

                <h2 class="font-changa font-40 font-bold">
                    Transparência e confiança
                </h2>

                <a href="#" class="btn btn-transparency mt-2 font-changa font-15">
                    Investir agora
                    <i class="bi bi-arrow-right-short ms-1"></i>
                </a>
            </div>

            <div class="col-lg-7">
                <p class="font-changa font-15 font-regular mb-0">
                    Lorem Ipsum is simply dummy text of the printing
                    and typesetting industry. Lorem Ipsum has been
                    the industry's standard dummy text ever since
                    the 1500s, when an unknown printer took a galley
                    of type and scrambled it to make a type specimen book.
                </p>
            </div>
        </div>

        <!-- Cards -->
        <div class="row g-3">

            @foreach (range(1, 4) as $item)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="transparency-card h-100">

                        <div class="transparency-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <h3 class="font-changa font-18 font-semibold mb-2">Investimento Rentável</h3>

                        <p class="font-changa font-14 font-regular">
                            Lorem Ipsum is simply dummy text of the
                            printing and typesetting industry. Lorem
                            Ipsum has been the industry's standard
                            dummy text ever since the 1500s.
                        </p>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>


<style>
.firu{
    width: 317px;
    height: 100%;
    z-index: 0;
}

/* Transparency Section */
.transparency-section {
    background-color: #F8FAFC;
}

.btn-transparency {
    background-color: #00a9b8;
    color: #fff;
    font-weight: 600;
    padding: 9px 20px;
    border-radius: 4px;
    border: none;
}

.btn-transparency:hover {
    background-color: #008d9a;
    color: #fff;
}

.transparency-card {
    background-color: #f3f3f3;
    border-radius: 6px;
    padding: 15px;
    transition: all .3s ease;
}

.transparency-card:hover {
    transform: translateY(-4px);
    background-color: #ededed;
}

.transparency-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    background-color: #353535;
    color: #fff;
    border-radius: 5px;
    font-size: 18px;
    margin-bottom: 12px;
}


/* Responsividade */
@media (max-width: 767.98px) {

    .transparency-card {
        padding: 18px;
    }

    .transparency-card p {
        font-size: 11px;
    }
}

</style>