<section class="intro-section module-section position-relative" id="sobre">
    <div class="conatinar-fluid intro-section-bg section-padding position-relative">
        <div class="position-absolute end-0 top-0 mt-5">
            <svg class="opacity-25" width="101" height="302" viewBox="0 0 101 302" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M20.3973 1.19999C181.525 1.19999 250.58 127.801 250.58 300.438C77.943 300.438 -48.6575 173.837 20.3973 1.19999Z" stroke-width="2.4" stroke-linejoin="round" stroke="#98E25A"/>
            <path d="M20.3973 1.19999C89.4521 116.291 158.507 208.365 250.58 300.438" stroke-width="2" stroke-linecap="round" stroke="#98E25A"/>
            <path d="M89.4512 116.292L27.3018 132.404" stroke-width="1.76" stroke-linecap="round" stroke="#29C5DF"/>
            <path d="M142.396 192.252L82.549 215.27" stroke-width="1.76" stroke-linecap="round" stroke="#FF73B9"/>
            </svg>
    
        </div>
        <div class="intro-heading module-reveal col-12 col-lg-5 text-start">
            <h2 class="font-103 font-changa font-regular">Um gesto <span class="font-86 font-changa font-regular fst-italic">floresce um dia inteiro</span> de quem já deu tudo.</h2>
            <p class="font-15 font-changa font-regular col-12 col-lg-8">Quatro coisas que a sua doação garante para continuarmos nosso trabalho, sem rodeios.</p>
        </div>
        <div class="position-absolute start-0" style="bottom: 100px;">
            <svg class="opacity-25" width="128" height="302" viewBox="0 0 128 302" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M-103.802 1.19999C57.326 1.19999 126.381 127.801 126.381 300.438C-46.2562 300.438 -172.857 173.837 -103.802 1.19999Z" stroke-width="2.4" stroke-linejoin="round" stroke="#98E25A"/>
            <path d="M-103.802 1.19999C-34.7471 116.291 34.3077 208.365 126.381 300.438" stroke-width="2" stroke-linecap="round" stroke="#98E25A"/>
            <path d="M18.1973 192.252L-41.6503 215.27" stroke-width="1.76" stroke-linecap="round" stroke="#FF73B9"/>
            <path d="M-18.6346 141.612L41.2129 116.292" stroke-width="1.76" stroke-linecap="round" stroke="#98E25A"/>
            </svg>
        </div>
    </div>

    <div class="container mt-negativa">
        <div class="swiper activity-swiper">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><article class="activity-card"><div class="activity-image"><img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=85" alt="Convivência"></div><h3>Momentos de convivência</h3><p>Promovemos encontros, amizades e experiências que tornam cada dia mais especial.</p></article></div>
                <div class="swiper-slide"><article class="activity-card"><div class="activity-image"><img src="https://images.unsplash.com/photo-1573497620053-ea5300f94f21?auto=format&fit=crop&w=700&q=85" alt="Atividades"></div><h3>Atividades e cuidados</h3><p>Incentivamos o bem-estar físico e emocional por meio de atividades e atenção diária.</p></article></div>
                <div class="swiper-slide"><article class="activity-card"><div class="activity-image"><img src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?auto=format&fit=crop&w=700&q=85" alt="Acolhimento"></div><h3>Amor e acolhimento</h3><p>Um ambiente preparado para oferecer segurança, carinho e qualidade de vida.</p></article></div>
                <div class="swiper-slide"><article class="activity-card"><div class="activity-image"><img src="https://images.unsplash.com/photo-1511988617509-a57c8a288659?auto=format&fit=crop&w=700&q=85" alt="Família"></div><h3>Laços que transformam</h3><p>Valorizamos os vínculos familiares e a construção de novas histórias.</p></article></div>
                <div class="swiper-slide"><article class="activity-card"><div class="activity-image"><img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?auto=format&fit=crop&w=700&q=85" alt="Convivência"></div><h3>Momentos de convivência</h3><p>Promovemos encontros, amizades e experiências que tornam cada dia mais especial.</p></article></div>
            </div>
            <div class="activity-pagination swiper-pagination"></div>
        </div>
    </div>

</section>


<style>
    .intro-section {
        position: relative;
        overflow: hidden;
    }
    .intro-section-bg{
        background: var(--cream);
    }
    .mt-negativa{
        margin-top: -100px;
    }
 .intro-heading {
     max-width: 650px;
     margin: 0 auto 60px;
     text-align: center;
     position: relative;
}
 .intro-heading h2 {
     font-family: var(--font-heading);
     letter-spacing: -2px;
     line-height: 98.5px;
}
 .intro-heading h2 span {
     display: block;
     color: #94c76b;
     line-height: 80px;
}
 .intro-heading p {
     margin-top: 20px;
     color: var(--text);
     font-size: 13px;
}
 .activity-card {
     position: relative;
     height: 100%;
}
 .activity-swiper {
     padding: 22px 0;
 }
 .activity-swiper .swiper-slide {
     height: auto;
 }
 .activity-swiper .swiper-slide:nth-child(odd) .activity-card {
     transform: translateY(-12px);
 }
 .activity-swiper .swiper-slide:nth-child(even) .activity-card {
     transform: translateY(12px);
 }
 .activity-pagination {
     position: relative;
     inset: auto;
     display: flex;
     justify-content: flex-end;
     gap: 2px;
     margin-top: 16px;
 }
.activity-pagination .swiper-pagination-bullet {
    background: var(--primary);
    opacity: .35;
    transition: all .4s ease-in-out;
}

.activity-pagination .swiper-pagination-bullet-active {
    opacity: 1;
    width: 25px;
    border-radius: 10px;
}
 .activity-image {
     height: 220px;
     overflow: hidden;
     border-radius: 12px;
     margin-bottom: 20px;
}
 .activity-image img {
     width: 100%;
     height: 100%;
     object-fit: cover;
     transition: transform .7s;
}
 .activity-card:hover .activity-image img {
     transform: scale(1.08);
}
 .activity-card h3 {
     font-size: 15px;
     font-weight: 800;
     color: var(--primary);
     margin-bottom: 10px;
}
 .activity-card p {
     font-size: 12px;
     color: var(--text);
     line-height: 1.8;
}
 @media(max-width:767px) {
     .intro-heading {
         margin-bottom: 40px;
    }
     .activity-image {
         height: 210px;
    }
}
</style>

<script>
    (function() {
    const section = document.querySelector('.intro-section');
    if (!section || section.dataset.initialized) return;
    section.dataset.initialized = 'true';
    if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    gsap.from(section.querySelector('.intro-heading'), {
        opacity: 0,
        y: 35,
        duration: .8,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: section,
            start: 'top 80%',
            once: true
        }
    });
    gsap.from(section.querySelectorAll('.activity-card'), {
        opacity: 0,
        y: 35,
        clearProps: 'transform',
        duration: .75,
        stagger: .12,
        ease: 'power3.out',
        scrollTrigger: {
            trigger: section.querySelector('.activity-swiper'),
            start: 'top 85%',
            once: true
        }
    });
})();

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.activity-swiper').forEach(function(swiperElement) {
        if (typeof window.Swiper !== 'function') {
            console.error('Swiper is required to display the activity carousel.');
            return;
        }

        new Swiper(swiperElement, {
            slidesPerView: 1.15,
            spaceBetween: 20,
            pagination: {
                el: swiperElement.querySelector('.activity-pagination'),
                clickable: true
            },
            breakpoints: {
                576: {
                    slidesPerView: 2,
                    spaceBetween: 24
                },
                992: {
                    slidesPerView: 4,
                    spaceBetween: 28
                }
            }
        });
    });
});
</script>