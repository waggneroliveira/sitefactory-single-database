<section class="experiences-section section-padding module-section" id="experiencias">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-7 experiences-heading">
                <span class="section-label">Nossa rotina</span>
                <h2 class="section-title">
                    Acreditamos em<br /><span>pequenas histórias</span><br />de grandes sorrisos.
                </h2>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0 experiences-description">
                <p class="section-description">
                    Cada momento compartilhado representa uma oportunidade de criar memórias, fortalecer amizades e
                    proporcionar experiências inesquecíveis.
                </p>
            </div>
        </div>
        <div class="experience-feature">
            <div class="feature-image">
                <img
                    src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1200&q=90"
                    alt="Atividade em grupo"
                />
            </div>
            <div class="feature-content">
                <span class="section-label">Mais do que cuidar</span>
                <h3>Uma família construída com amor e dedicação.</h3>
                <p>
                    Nosso trabalho vai muito além da assistência. Construímos um ambiente onde cada pessoa é valorizada,
                    respeitada e incentivada a viver novas experiências.
                </p>
                <ul class="feature-list">
                    <li><i class="bi bi-check-circle-fill"></i>Atenção e cuidado individualizado</li>
                    <li><i class="bi bi-check-circle-fill"></i>Atividades de integração e lazer</li>
                    <li><i class="bi bi-check-circle-fill"></i>Ambiente acolhedor e familiar</li>
                    <li><i class="bi bi-check-circle-fill"></i>Respeito à história de cada pessoa</li>
                </ul>
                <a href="#contato" class="btn-outline">Conheça nossa casa <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?auto=format&fit=crop&w=700&q=85"
                    alt="Atividade de cuidado"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=85"
                    alt="Confraternização"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=700&q=85"
                    alt="Momento de carinho"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1511988617509-a57c8a288659?auto=format&fit=crop&w=700&q=85"
                    alt="Encontro"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=700&q=85"
                    alt="Espaço da instituição"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?auto=format&fit=crop&w=700&q=85"
                    alt="Momentos especiais"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=1000&q=85"
                    alt="Atividades em grupo"
                />
            </div>
            <div class="gallery-item">
                <img
                    src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?auto=format&fit=crop&w=700&q=85"
                    alt="Cuidado e dedicação"
                />
            </div>
        </div>
    </div>
</section>


<style>
    .experiences-section {
     padding-top: 25px;
}
 .experiences-heading span:not(.section-label) {
     color: #8dbd6d;
}
 .experience-feature {
     margin-top: 45px;
     display: grid;
     grid-template-columns: 1.5fr 1fr;
     gap: 55px;
     align-items: center;
}
 .feature-image {
     height: 390px;
     border-radius: 15px 15px 15px 80px;
     overflow: hidden;
}
 .feature-image img {
     width: 100%;
     height: 100%;
     object-fit: cover;
}
 .feature-content h3 {
     font-family: var(--font-heading);
     font-size: 30px;
     line-height: 1.2;
     margin-bottom: 20px;
}
 .feature-content p {
     color: var(--text);
     font-size: 13px;
     line-height: 1.9;
}
 .feature-list {
     list-style: none;
     padding: 0;
     margin: 25px 0;
}
 .feature-list li {
     font-size: 12px;
     color: var(--dark);
     margin-bottom: 14px;
}
 .feature-list i {
     color: #83bb61;
     margin-right: 8px;
}
 .gallery-grid {
     display: grid;
     grid-template-columns: repeat(4,1fr);
     grid-template-rows: repeat(2,190px);
     gap: 12px;
     margin-top: 65px;
}
 .gallery-item {
     position: relative;
     overflow: hidden;
     border-radius: 12px;
     cursor: pointer;
     opacity: 1;
     visibility: visible;
}
 .gallery-item img {
     width: 100%;
     height: 100%;
     object-fit: cover;
     opacity: 1;
     transition: transform .7s;
}
 .gallery-item:hover img {
     transform: scale(1.1);
}
 .gallery-item:nth-child(1), .gallery-item:nth-child(4) {
     grid-row: span 2;
}
 .gallery-item:nth-child(7) {
     grid-column: span 2;
}
 .gallery-item::after {
     content: '\\F52A';
     font-family: bootstrap-icons;
     position: absolute;
     right: 15px;
     bottom: 15px;
     width: 35px;
     height: 35px;
     border-radius: 50%;
     display: grid;
     place-items: center;
     background: var(--pink);
     color: #fff;
     opacity: 0;
     transform: translateY(10px);
     transition: .3s;
}
 .gallery-item:hover::after {
     opacity: 1;
     transform: translateY(0);
}
 @media(max-width:991px) {
     .experience-feature {
         grid-template-columns: 1fr;
         gap: 30px;
    }
     .feature-image {
         height: 350px;
    }
     .gallery-grid {
         grid-template-rows: repeat(2,160px);
    }
}
 @media(max-width:767px) {
     .feature-image {
         height: 280px;
         border-radius: 12px 12px 12px 45px;
    }
     .gallery-grid {
         grid-template-columns: repeat(2,1fr);
         grid-template-rows: repeat(4,145px);
         gap: 9px;
         margin-top: 35px;
    }
     .gallery-item:nth-child(1), .gallery-item:nth-child(4) {
         grid-row: span 2;
    }
     .gallery-item:nth-child(7) {
         grid-column: span 1;
    }
}

</style>

<script>
    (function() {
    const section = document.querySelector('.experiences-section');
    if (!section || section.dataset.initialized) return;
    section.dataset.initialized = 'true';
    if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const reveal = (selector, from, trigger) => {
        const targets = section.querySelectorAll(selector);
        if (!targets.length) return;
        gsap.fromTo(targets, from, {
            opacity: 1,
            x: 0,
            y: 0,
            duration: .85,
            stagger: .12,
            ease: 'power3.out',
            scrollTrigger: {
                trigger: trigger || targets[0],
                start: 'top 85%',
                once: true
            }
        });
    };
    reveal('.experiences-heading', {
        opacity: 0,
        x: -40
    });
    reveal('.experiences-description', {
        opacity: 0,
        x: 40
    });
    reveal('.feature-image', {
        opacity: 0,
        x: -35
    });
    reveal('.feature-content', {
        opacity: 0,
        x: 35
    });
    // Galeria tem animação exclusiva. Não usa classe/controle genérico .reveal.
    reveal('.gallery-item', {
        opacity: 0,
        y: 30,
        scale: .96
    }, section.querySelector('.gallery-grid'));
})();
</script>