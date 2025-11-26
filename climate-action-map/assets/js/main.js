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

/* --------- codex: new features --------- */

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

document.addEventListener('DOMContentLoaded', () => {
    attachAutoResizeTextareas();
    initPasswordToggles();
    initAnimatedCards();
    initSmoothScroll();
});

document.addEventListener("DOMContentLoaded", () => {
    // hero içerisine ekstra küçük hareketli noktalar ekleyelim
    const hero = document.querySelector(".hero");
    for (let i = 0; i < 10; i++) {
        const dot = document.createElement("div");
        dot.classList.add("particle");
        dot.style.left = Math.random() * 100 + "%";
        dot.style.top = Math.random() * 100 + "%";
        dot.style.animationDuration = (4 + Math.random() * 4) + "s";
        hero.appendChild(dot);
    }
});

// --- CITY AUTOCOMPLETE ---
document.addEventListener("DOMContentLoaded", () => {
    const input = document.getElementById("city-input");
    const dropdown = document.getElementById("city-dropdown");

    if (!input || !dropdown) return;

    const cities = [
        "Adana", "Adıyaman", "Afyonkarahisar", "Ağrı", "Aksaray", "Amasya", "Ankara", "Antalya",
        "Ardahan", "Artvin", "Aydın", "Balıkesir", "Bartın", "Batman", "Bayburt", "Bilecik", "Bingöl",
        "Bitlis", "Bolu", "Burdur", "Bursa", "Çanakkale", "Çankırı", "Çorum", "Denizli"
        // tüm şehirleri buraya ekleyebilirim istersen
    ];

    input.addEventListener("input", () => {
        const q = input.value.toLowerCase();
        dropdown.innerHTML = "";

        if (!q) { dropdown.classList.remove("show"); return; }

        const matches = cities.filter(c => c.toLowerCase().includes(q));
        if (!matches.length) { dropdown.classList.remove("show"); return; }

        matches.forEach(city => {
            const li = document.createElement("li");
            li.textContent = city;
            li.onclick = () => {
                input.value = city;
                dropdown.classList.remove("show");
            };
            dropdown.appendChild(li);
        });

        dropdown.classList.add("show");
    });

    document.addEventListener("click", (e) => {
        if (!dropdown.contains(e.target) && e.target !== input) dropdown.classList.remove("show");
    });
});


function spawnLeaves() {
    for (let i = 0; i < 20; i++) {
        const leaf = document.createElement("div");
        leaf.classList.add("leaf");
        leaf.style.left = Math.random() * 100 + "vw";
        leaf.style.animationDuration = (6 + Math.random() * 7) + "s";
        leaf.style.opacity = 0.4 + Math.random() * 0.6;
        document.body.appendChild(leaf);
    }
}

document.addEventListener("DOMContentLoaded", spawnLeaves);

