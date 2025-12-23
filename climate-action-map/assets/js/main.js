/* ============================================================
   FORM VALIDATION
============================================================ */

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

/* ============================================================
   TEXTAREA AUTO-RESIZE
============================================================ */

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

/* ============================================================
   PASSWORD TOGGLE
============================================================ */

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

/* ============================================================
   CARD HOVER ANIMATIONS
============================================================ */

function initAnimatedCards() {
    document.querySelectorAll('.card').forEach((card) => {
        card.addEventListener('mouseenter', () => card.classList.add('elevated'));
        card.addEventListener('mouseleave', () => card.classList.remove('elevated'));
    });
}

/* ============================================================
   SMOOTH SCROLL LINKS
============================================================ */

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

/* ============================================================
                     FALLING LEAVES
============================================================ */

function initFallingLeaves() {
    const container = document.getElementById('leaf-layer');
    if (!container) return;

    const leafTypes = ['🍂', '🍃', '🍁'];

    const spawnLeaf = () => {
        const leaf = document.createElement('div'); 
        leaf.className = 'leaf';
        leaf.textContent = leafTypes[Math.floor(Math.random() * leafTypes.length)];

        const startLeft = Math.random() * 100;
        const drift = (Math.random() * 40 - 20) + 'vw';
        const rotation = (Math.random() * 360) + 'deg';

        leaf.style.left = startLeft + 'vw';
        leaf.style.top = '-10px'; 
        leaf.style.setProperty('--x-move', drift);
        leaf.style.setProperty('--rot', rotation);

        const duration = 7 + Math.random() * 5; 
        leaf.style.animationDuration = duration + 's';

        container.appendChild(leaf);

        setTimeout(() => {
            if (leaf.parentElement) {
                container.removeChild(leaf);
            }
        }, duration * 1000);
    };

    for (let i = 0; i < 8; i++) {
        setTimeout(spawnLeaf, i * 400);
    }

    setInterval(spawnLeaf, 2000);
}

/* ============================================================
   CITY AUTOCOMPLETE (datalist filtering)
============================================================ */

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

/* ============================================================
   HERO PARTICLE ANIMATION (from main branch)
============================================================ */

function initHeroParticles() {
    const hero = document.querySelector(".hero");
    if (!hero) return;

    for (let i = 0; i < 10; i++) {
        const dot = document.createElement("div");
        dot.classList.add("particle");
        dot.style.left = Math.random() * 100 + "%";
        dot.style.top = Math.random() * 100 + "%";
        dot.style.animationDuration = (4 + Math.random() * 4) + "s";
        hero.appendChild(dot);
    }
}

/* ============================================================
   GOOGLE-LIKE DROPDOWN (main branch)
============================================================ */

function initModernCityDropdown() {
    const input = document.getElementById("city-input");
    const dropdown = document.getElementById("city-dropdown");
    if (!input || !dropdown) return;

    const cities = [
        "Adana","Adıyaman","Afyonkarahisar","Ağrı","Aksaray","Amasya","Ankara","Antalya",
        "Ardahan","Artvin","Aydın","Balıkesir","Bartın","Batman","Bayburt","Bilecik","Bingöl",
        "Bitlis","Bolu","Burdur","Bursa","Çanakkale","Çankırı","Çorum","Denizli","Diyarbakır","Düzce",
        "Edirne","Elazığ","Erzincan","Erzurum","Eskişehir",
        "Gaziantep","Giresun","Gümüşhane",
        "Hakkari","Hatay","Iğdır","Isparta","İstanbul","İzmir",
        "Kahramanmaraş","Karabük","Karaman","Kars","Kastamonu","Kayseri","Kırıkkale","Kırklareli","Kırşehir",
        "Kilis","Kocaeli","Konya","Kütahya",
        "Malatya","Manisa","Mardin","Mersin","Muğla","Muş",
        "Nevşehir","Niğde","Ordu","Osmaniye",
        "Rize","Sakarya","Samsun","Siirt","Sinop","Sivas","Şırnak",
        "Tekirdağ","Tokat","Trabzon","Tunceli",
        "Şanlıurfa","Uşak","Van","Yalova","Yozgat","Zonguldak"
    ];

    input.addEventListener("input", () => {
        const q = input.value.toLowerCase().trim();
        dropdown.innerHTML = "";

        if (!q) {
            dropdown.classList.remove("show");
            return;
        }

        // BAŞLANGIÇ eşleşmesi (doğru olan bu)
        const matches = cities.filter(c =>
            c.toLowerCase().startsWith(q)
        );

        if (!matches.length) {
            dropdown.classList.remove("show");
            return;
        }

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
        if (!dropdown.contains(e.target) && e.target !== input) {
            dropdown.classList.remove("show");
        }
    });
}



/* ============================================================
   COMBINED DOMContentLoaded
============================================================ */

document.addEventListener('DOMContentLoaded', () => {
    attachAutoResizeTextareas();
    initPasswordToggles();
    initAnimatedCards();
    initSmoothScroll();

    initFallingLeaves();
    initCityAutocomplete();

    initHeroParticles();
    initModernCityDropdown();
});

document.addEventListener("DOMContentLoaded", () => {
    initModernCityDropdown();
});


document.querySelectorAll(".quick-view-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const id = btn.dataset.id;

        const panel = document.getElementById("quickViewPanel");
        const loader = document.getElementById("quickViewLoader");
        const inner = document.getElementById("quickViewInner");

        loader.style.display = "block";
        inner.innerHTML = "";

        panel.classList.add("open");

        fetch(`/web-project/climate-action-map/api/quick_event.php?id=${id}`)
            .then(r => r.json())
            .then(data => {
                loader.style.display = "none";

                inner.innerHTML = `
                    <h2>${data.title}</h2>
                    <p>${data.city} • ${data.date}</p>
                    <p>${data.description}</p>
                    <hr>
                    <p><strong>Remaining:</strong> ${data.remaining}</p>
                    <a class="btn" href="/web-project/climate-action-map/public/event_detail.php?id=${data.id}">
                        Full details
                    </a>
                `;
            });
    });
});

document.getElementById("closeQuickView").addEventListener("click", () => {
    document.getElementById("quickViewPanel").classList.remove("open");
});

document.querySelectorAll(".quick-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const id = btn.dataset.id;
        document.getElementById("quickViewOverlay").style.display = "block";

        fetch(`/public/event_detail_quick.php?id=${id}`)
            .then(r => r.text())
            .then(html => {
                document.getElementById("quickContent").innerHTML = html;
            });
    });
});

document.getElementById("closeQuick").onclick = () => {
    document.getElementById("quickViewOverlay").style.display = "none";
};
