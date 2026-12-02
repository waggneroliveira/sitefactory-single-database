@extends($theme->core('client'))

@section('content')
    <div class="banner-inner container-fluid d-flex justify-content-center align-items-center flex-column position-relative" style="--banner-bg: url('../images/banner-sobre.png');">
        <span class="color-yellow font-changa font-16 font-bold position-relative z-3">Quem somos? </span>
        <h1 class="font-mobi font-changa font-40 font-bold text-white position-relative z-3 mt-2">Somos a Girollato</h1>
        <p class="font-changa font-15 font-regular text-white position-relative z-3">Conheça um pouco sobre a gente aqui!</p>
    </div>

    @includeIf('client.components.about.tp-01') 

    @includeIf('client.components.parameter.tp-01') 

    @includeIf('client.components.mission.tp-01') 

    @includeIf('client.components.partner-box.tp-01')
    
    @if (isset($directions) && $directions->count())
        <section id="team-section" class="team-section py-5 position-relative">
            <div class="container z-3 position-relative">
                <span class="about-subtitle font-changa font-16 font-bold d-block mb-2 m-auto ms-0 w-50">
                    NOSSA EQUIPE
                </span>

                <h3 class="about-title font-changa font-50 font-bold color-green mb-3 text-start">
                   Conheça quem faz parte da SCR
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

    @if (isset($video) && $video->link <> null)
        <section class="video-section">
            <div class="video-container position-relative" 
                data-video="{{$video->link}}">
                
                <img
                    alt="Vídeo institucional"
                    class="video-thumb"
                    loading="eager"
                >

                <button class="video-play-btn" aria-label="Reproduzir vídeo"></button>

            </div>
        </section>
    @endif
    @if (isset($serviceLocation))
        <section id="coverage-section" class="coverage-section py-5 position-relative">
            <div class="container">
                <div class="row align-items-center gy-4">
                    <!-- MAPA -->
                    <div class="col-12 col-lg-6 text-center">
                        <div class="text-center text-lg-end mb-4 col-12 col-lg-11">
                            <span class="about-subtitle color-yellow font-changa font-16 font-bold d-block mb-2 text-end m-0 z-3 position-relative w-100">
                                Distribuição
                            </span>

                            <h3 class="about-title font-changa font-50 font-bold color-green mb-3 position-relative">                            
                                {{$serviceLocation->title}}
                            </h3>
                        </div>
                        <img 
                            src="{{asset('storage/' .$serviceLocation->path_image)}}" 
                            alt="Mapa de cobertura"
                            class="img-fluid coverage-map"
                            >
                    </div>
                    <!-- LISTAS -->
                    <div class="col-12 col-lg-6 mt-0">
                        <!-- BAHIA -->
                        <div class="state-block mb-4">
                            <div class="row list-service col-11 col-lg-12 m-auto">
                                {!! $serviceLocation->description !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <img src="{{asset('build/client/themes/petshop/tp-01/images/firula-about.svg')}}" alt="Firula" class="position-absolute bottom-0 start-0">
        </section>
    @endif
    
    <style>
        .stat-number{
            color: var(--secondary-color);
        }
        .btn-team:hover {
            background: var(--bg-button-one);
        }
    </style>

    <script>
        // ===========================
        // Helpers
        // ===========================

        function norm(url) {
            if (!url) return "";
            return url.startsWith("//") ? window.location.protocol + url : url;
        }

        function toEmbed(rawUrl) {
            const urlStr = norm(rawUrl);
            if (!urlStr) return "";

            let u;
            try {
                u = new URL(urlStr);
            } catch {
                return urlStr;
            }

            const host = u.hostname.replace(/^www\./, "");

            // YouTube
            if (host.includes("youtube.com") || host.includes("youtu.be")) {

                if (u.pathname.startsWith("/embed/")) {
                    return u.toString();
                }

                if (host === "youtu.be") {
                    const id = u.pathname.split("/")[1];
                    return `https://www.youtube.com/embed/${id}`;
                }

                if (u.pathname.startsWith("/shorts/")) {
                    const id = u.pathname.split("/")[2];
                    return `https://www.youtube.com/embed/${id}`;
                }

                const v = u.searchParams.get("v");

                if (v) {
                    return `https://www.youtube.com/embed/${v}`;
                }
            }

            // Vimeo
            if (host.includes("vimeo.com")) {

                if (host === "player.vimeo.com") {
                    return u.toString();
                }

                const id = u.pathname.split("/").filter(Boolean).pop();

                if (/^\d+$/.test(id)) {
                    return `https://player.vimeo.com/video/${id}`;
                }
            }

            return urlStr;
        }

        function getYouTubeId(url) {

            try {

                const u = new URL(url);
                const host = u.hostname.replace(/^www\./, "");

                if (host === "youtu.be") {
                    return u.pathname.split("/")[1];
                }

                if (u.pathname.startsWith("/shorts/")) {
                    return u.pathname.split("/")[2];
                }

                return u.searchParams.get("v");

            } catch {
                return null;
            }
        }

        // ===========================
        // DOM Ready
        // ===========================

        document.addEventListener("DOMContentLoaded", function () {

            // ===========================
            // Vídeo
            // ===========================

            const playBtn = document.querySelector(".video-play-btn");

            if (playBtn) {

                playBtn.addEventListener("click", function () {

                    const container = this.closest(".video-container");

                    if (!container) return;

                    const embedUrl = toEmbed(container.dataset.video);

                    container.innerHTML = `
                        <iframe
                            src="${embedUrl}?autoplay=1"
                            frameborder="0"
                            allow="autoplay; encrypted-media"
                            allowfullscreen
                            style="width:100%;height:100%;">
                        </iframe>
                    `;
                });
            }

            const videoContainer = document.querySelector(".video-container");

            if (videoContainer) {

                const img = videoContainer.querySelector(".video-thumb");

                if (img) {

                    const id = getYouTubeId(videoContainer.dataset.video);

                    if (id) {
                        img.src = `https://img.youtube.com/vi/${id}/maxresdefault.jpg`;
                    }
                }
            }

            // ===========================
            // MVW
            // ===========================

            const section = document.getElementById("mvwSection");

            if (!section) return;

            const cards = section.querySelectorAll(".mvw-card");

            if (!cards.length) return;

            function changeBackground(card) {

                const bg = card.dataset.bg;

                if (!bg) return;

                section.style.backgroundImage = `url("${bg}")`;

                cards.forEach(c => c.classList.remove("active"));

                card.classList.add("active");
            }

            // imagem inicial
            changeBackground(cards[0]);

            cards.forEach(card => {

                // Desktop
                card.addEventListener("mouseenter", function () {

                    if (window.innerWidth > 768) {
                        changeBackground(this);
                    }

                });

                // Mobile
                card.addEventListener("click", function () {

                    if (window.innerWidth <= 768) {
                        changeBackground(this);
                    }

                });

            });

        });
    </script>
@endsection