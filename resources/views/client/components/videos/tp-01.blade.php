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

<style>
    .video-section {
    width: 100%;
    background: #000;
    }

    .video-container {
    width: 100%;
    aspect-ratio: 16 / 9;
    overflow: hidden;
    height: 543px;
    }

    .video-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    }

    /* BotÃ£o Play */
    .video-play-btn {
    position: absolute;
    inset: 0;
    margin: auto;
    width: 90px;
    height: 90px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 0, 0, 0.95);
    cursor: pointer;
    transition: transform .3s ease, box-shadow .3s ease;
    }

    .video-play-btn::before {
    content: '';
    position: absolute;
    left: 36px;
    top: 28px;
    width: 0;
    height: 0;
    border-left: 28px solid #fff;
    border-top: 18px solid transparent;
    border-bottom: 18px solid transparent;
    }

    .video-play-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 0 0 12px rgba(255, 0, 0, 0.25);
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