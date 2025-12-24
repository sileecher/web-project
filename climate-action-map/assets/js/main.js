/* ============================================================
   FORM VALIDATION
============================================================ */

function validateRegister() {
    const name = document.querySelector('input[name="name"]')?.value.trim();
    const email = document.querySelector('input[name="email"]')?.value.trim();
    const pwd = document.querySelector('input[name="password"]')?.value;
    const confirm = document.querySelector('input[name="confirm"]')?.value;

    if (!name || !email) {
        alert('Name and email are required');
        return false;
    }
    if (!/^[^@]+@[^@]+\.[^@]+$/.test(email)) {
        alert('Please provide a valid email address');
        return false;
    }
    if (pwd.length < 6) {
        alert('Password should be at least 6 characters');
        return false;
    }
    if (pwd !== confirm) {
        alert('Passwords do not match');
        return false;
    }
    return true;
}

function validateLogin() {
    const email = document.querySelector('input[name="email"]')?.value.trim();
    const pwd = document.querySelector('input[name="password"]')?.value;

    if (!email || !pwd) {
        alert('Email and password are required');
        return false;
    }
    return true;
}

/* ============================================================
   TEXTAREA AUTO-RESIZE
============================================================ */

function attachAutoResizeTextareas() {
    document.querySelectorAll('textarea').forEach(area => {
        const resize = () => {
            area.style.height = 'auto';
            area.style.height = area.scrollHeight + 'px';
        };
        area.addEventListener('input', resize);
        resize();
    });
}

/* ============================================================
   PASSWORD TOGGLE
============================================================ */

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            if (!input) return;
            const hidden = input.type === 'password';
            input.type = hidden ? 'text' : 'password';
            btn.textContent = hidden ? '🙈' : '👁';
        });
    });
}

/* ============================================================
   CARD HOVER
============================================================ */

function initAnimatedCards() {
    document.querySelectorAll('.card').forEach(card => {
        card.addEventListener('mouseenter', () => card.classList.add('elevated'));
        card.addEventListener('mouseleave', () => card.classList.remove('elevated'));
    });
}

/* ============================================================
   SMOOTH SCROLL
============================================================ */

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', e => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

/* ============================================================
   REVEAL ON SCROLL (CORE FEATURE)
============================================================ */

function initRevealAnimations() {
    const observer = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                    if (entry.target.querySelector('.counter')) {
                        startCounterAnimation(entry.target);
                    }
                }
            });
        },
        { threshold: 0.1, rootMargin: "0px 0px -50px 0px" }
    );

    document.querySelectorAll('.reveal-on-scroll').forEach(el => observer.observe(el));
}

function startCounterAnimation(parent) {
    parent.querySelectorAll('.counter').forEach(counter => {
        const target = Number(counter.dataset.target);
        let current = 0;
        const step = Math.ceil(target / 200);

        const tick = () => {
            current += step;
            counter.textContent = current >= target ? target : current;
            if (current < target) requestAnimationFrame(tick);
        };
        tick();
    });
}

/* ============================================================
   HERO PARTICLES (OPTIONAL)
============================================================ */

function initHeroParticles() {
    const hero = document.querySelector('.hero-immersive');
    if (!hero) return;

    for (let i = 0; i < 8; i++) {
        const dot = document.createElement('div');
        dot.className = 'particle';
        dot.style.left = Math.random() * 100 + '%';
        dot.style.top = Math.random() * 100 + '%';
        dot.style.animationDuration = 4 + Math.random() * 4 + 's';
        hero.appendChild(dot);
    }
}

/* ============================================================
   QUICK VIEW (SADECE VARSA)
============================================================ */

function initQuickView() {
    document.querySelectorAll('.quick-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.dataset.id;
            const panel = document.getElementById('quickViewPanel');
            const loader = document.getElementById('quickViewLoader');
            const inner = document.getElementById('quickViewInner');
            if (!panel || !loader || !inner) return;

            loader.style.display = 'block';
            inner.innerHTML = '';
            panel.classList.add('open');

            fetch(`/web-project/climate-action-map/api/quick_event.php?id=${id}`)
                .then(r => r.json())
                .then(data => {
                    loader.style.display = 'none';
                    inner.innerHTML = `
                        <h2>${data.title}</h2>
                        <p>${data.city} • ${data.date}</p>
                        <p>${data.description}</p>
                        <a class="btn" href="/web-project/climate-action-map/public/event_detail.php?id=${data.id}">
                            Full details
                        </a>`;
                });
        });
    });
}

/* ============================================================
   BOOTSTRAP
============================================================ */

document.addEventListener('DOMContentLoaded', () => {
    attachAutoResizeTextareas();
    initPasswordToggles();
    initAnimatedCards();
    initSmoothScroll();
    initRevealAnimations();
    initHeroParticles();

    if (document.querySelector('.quick-view-btn')) {
        initQuickView();
    }
});

/* =========================
CARD CAROUSEL LOGIC
========================= */

document.addEventListener("DOMContentLoaded", () => {
    const track = document.getElementById("carouselTrack");
    const prev = document.getElementById("prevCard");
    const next = document.getElementById("nextCard");

    if (!track || !prev || !next) return;

    const cards = track.children.length;
    let index = 0;

    function update() {
        track.style.transform = `translateX(-${index * 100}%)`;
        prev.disabled = index === 0;
        next.disabled = index === cards - 1;
    }

    prev.onclick = () => {
        if (index > 0) {
            index--;
            update();
        }
    };

    next.onclick = () => {
        if (index < cards - 1) {
            index++;
            update();
        }
    };

    update();
});


const track = document.getElementById("sliderTrack");
const slides = document.querySelectorAll(".slide-card");
let index = 0;

document.getElementById("nextBtn").onclick = () => {
    index = (index + 1) % slides.length;
    track.style.transform = `translateX(-${index * 100}%)`;
};

document.getElementById("prevBtn").onclick = () => {
    index = (index - 1 + slides.length) % slides.length;
    track.style.transform = `translateX(-${index * 100}%)`;
};

function initRevealOnScroll() {
    const observer = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        },
        { threshold: 0.15 }
    );

    document
        .querySelectorAll('.reveal-on-scroll')
        .forEach(el => observer.observe(el));
}

document.addEventListener('DOMContentLoaded', () => {
    initRevealOnScroll();
});
