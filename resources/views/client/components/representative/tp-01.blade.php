@if (isset($directions) && $directions->count())
    <section id="team-section" class="team-section py-5 position-relative">
        <div class="container z-3 position-relative">
            <span class="about-subtitle font-changa font-16 font-bold d-block mb-2 m-auto ms-0 w-50">
                {{$directionSection->subtitle}}
            </span>

            <h3 class="about-title font-changa font-50 font-bold color-green mb-3 text-start">
                {{$directionSection->title}}
            </h3>
            <div class="row g-4 mt-4">
                <!-- Card -->
                @foreach ($directions as $representative)                    
                    <div class="col-6 col-sm-6 col-lg-3">
                        <div class="team-card position-relative rounded-3">
                            <div class="team-image">
                                <img class="w-100 h-100" src="{{asset('storage/' . $representative->path_image)}}" alt="{{$representative->title}}">
                            </div>
                            <div class="team-body text-center position-absolute col-11 z-3 bg-white bg-opacity-50 py-2 py-lg-3 px-1 px-lg-2">
                                <h6 class="mb-0 font-changa font-medium font-18 color-green">{{$representative->title}}</h6>
                                <small class="color-grey font-changa font-15 font-regular d-block mb-2">{{$representative->description}}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

<style>
    /* =========================
    TEAM
    ========================= */
    .team-section {
    background: #fff;
    }

    .team-card {
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    height: 416px;
    transition: transform .3s ease, box-shadow .3s ease;
    }

    .team-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.18);
    }

    .team-image {
        height: 100%;
        overflow: hidden;
    }

    .team-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .team-body {
        bottom: 0px;
        left: 0;
        width: 100%;
    }

    .btn-team {
    transition: background .3s ease;
    }

    .btn-team:hover {
    background: rgb(16 81 61 / 80%);
    }
</style>