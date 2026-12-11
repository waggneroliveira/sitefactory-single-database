<section class="hero-section module-section" id="inicio">
    <img class="hero-image" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=2000&q=90" alt="Cuidado e carinho">
    <div class="container">
        <div class="hero-content">
            <span class="section-label hero-label">Amor que transforma</span>
            <h1 class="hero-title">Quem nos criou merece um cuidado <span>incondicional.</span></h1>
            <p class="hero-description">Mais do que acolher, queremos proporcionar uma vida repleta de carinho, dignidade, respeito e momentos felizes.</p>
            <div class="hero-buttons">
                <a href="#sobre" class="btn-main">Conheça nossa história <i class="bi bi-arrow-right"></i></a>
                <a href="#doacao" class="btn-outline">Como ajudar?</a>
            </div>
        </div>
    </div>
</section>

<style>
    .hero-section {
     min-height: 670px;
     padding-top: 78px;
     display: flex;
     align-items: center;
     overflow: hidden;
     background: #e9eddf;
}
 .hero-image {
     position: absolute;
     inset: 0;
     width: 100%;
     height: 100%;
     object-fit: cover;
     object-position: center 40%;
}
 .hero-section::after {
     content: '';
     position: absolute;
     inset: 0;
     background: linear-gradient(90deg,#f4f9e9f5 0%,#f4f9e9e0 35%,#f4f9e933 75%,#f4f9e90d 100%);
     pointer-events: none;
}
 .hero-content {
     position: relative;
     z-index: 2;
     max-width: 580px;
     padding: 80px 0;
}
 .hero-title {
     font-family: var(--font-heading);
     font-size: clamp(45px,6vw,76px);
     font-weight: 600;
     color: var(--primary);
     line-height: 1.02;
     letter-spacing: -2px;
     margin-bottom: 25px;
}
 .hero-title span {
     color: #83bb61;
}
 .hero-description {
     color: #68766a;
     font-size: 15px;
     line-height: 1.8;
     max-width: 390px;
     margin-bottom: 30px;
}
 .hero-buttons {
     display: flex;
     align-items: center;
     gap: 15px;
     flex-wrap: wrap;
}
 @media (max-width:767px) {
     .hero-section {
         min-height: 680px;
         align-items: end;
    }
     .hero-image {
         object-position: 62% center;
    }
     .hero-section::after {
         background: linear-gradient(0deg,#f4f9e9fa 0%,#f4f9e9e0 40%,#f4f9e91a 100%);
    }
     .hero-content {
         padding: 100px 0 70px;
    }
     .hero-title {
         font-size: 48px;
    }
}
</style>

<script>
    (function() {
    const section = document.querySelector('.hero-section');
    if (!section || section.dataset.initialized) return;
    section.dataset.initialized = 'true';
    if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const tl = gsap.timeline({
        defaults: {
            ease: 'power3.out'
        }
    });
    tl.from(section.querySelector('.hero-image'), {
            scale: 1.12,
            duration: 1.5
        })
        .from(section.querySelector('.hero-label'), {
            y: 20,
            opacity: 0,
            duration: .6
        }, '-=1')
        .from(section.querySelector('.hero-title'), {
            y: 35,
            opacity: 0,
            duration: .8
        }, '-=.4')
        .from(section.querySelector('.hero-description'), {
            y: 20,
            opacity: 0,
            duration: .6
        }, '-=.45')
        .from(section.querySelector('.hero-buttons'), {
            y: 15,
            opacity: 0,
            duration: .5
        }, '-=.35');
    if (window.ScrollTrigger) gsap.to(section.querySelector('.hero-image'), {
        yPercent: 10,
        ease: 'none',
        scrollTrigger: {
            trigger: section,
            start: 'top top',
            end: 'bottom top',
            scrub: true
        }
    });
})();
</script>