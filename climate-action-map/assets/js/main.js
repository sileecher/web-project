// Basic client-side helpers for common forms
function validateRegister() {
    const name = document.querySelector('input[name="name"]').value.trim();
    const email = document.querySelector('input[name="email"]').value.trim();
    const pwd = document.querySelector('input[name="password"]').value;
    const confirm = document.querySelector('input[name="confirm"]').value;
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
    const email = document.querySelector('input[name="email"]').value.trim();
    const pwd = document.querySelector('input[name="password"]').value;
    if (!email || !pwd) {
        alert('Email and password are required');
        return false;
    }
    return true;
}

function attachAutoResizeTextareas() {
    document.querySelectorAll('textarea').forEach((area) => {
        const resize = () => {
            area.style.height = 'auto';
            area.style.height = area.scrollHeight + 'px';
        };
        area.addEventListener('input', resize);
        resize();
    });
}

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle="password"]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? '🙈' : '👁';
        });
    });
}

function initAnimatedCards() {
    document.querySelectorAll('.card').forEach((card) => {
        card.addEventListener('mouseenter', () => card.classList.add('elevated'));
        card.addEventListener('mouseleave', () => card.classList.remove('elevated'));
    });
}

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
}

// Seasonal falling leaves for a gentle climate-change-inspired effect
function initFallingLeaves() {
    const container = document.getElementById('leaf-layer');
    if (!container) return;
    const leafTypes = ['🍂', '🍃', '🍁'];
    const spawnLeaf = () => {
        const leaf = document.createElement('span');
        leaf.className = 'leaf';
        leaf.textContent = leafTypes[Math.floor(Math.random() * leafTypes.length)];
        const startLeft = Math.random() * 100;
        const drift = (Math.random() * 40 - 20) + 'vw';
        const rotation = (Math.random() * 260 - 130) + 'deg';
        const size = 14 + Math.random() * 10;
        leaf.style.left = startLeft + 'vw';
        leaf.style.fontSize = size + 'px';
        leaf.style.setProperty('--x-move', drift);
        leaf.style.setProperty('--rot', rotation);
        const duration = 8 + Math.random() * 8;
        leaf.style.animationDuration = duration + 's';
        container.appendChild(leaf);
        setTimeout(() => container.removeChild(leaf), duration * 1000);
    };

    for (let i = 0; i < 12; i++) {
        setTimeout(spawnLeaf, i * 600);
    }
    setInterval(spawnLeaf, 1500);
}

function initCityAutocomplete() {
    const cityInput = document.querySelector('input[name="city"]');
    const datalist = document.getElementById('city-list');
    if (!cityInput || !datalist) return;
    cityInput.addEventListener('input', () => {
        const filter = cityInput.value.toLowerCase();
        datalist.querySelectorAll('option').forEach((opt) => {
            opt.hidden = filter && !opt.value.toLowerCase().startsWith(filter);
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    attachAutoResizeTextareas();
    initPasswordToggles();
    initAnimatedCards();
    initSmoothScroll();
    initFallingLeaves();
    initCityAutocomplete();
});
