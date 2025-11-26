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

document.addEventListener('DOMContentLoaded', () => {
    attachAutoResizeTextareas();
});
