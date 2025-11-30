document.querySelectorAll('.event-card__quick').forEach(btn => {
    btn.addEventListener('click', e => {
        e.stopPropagation();
        const id = btn.dataset.id;

        fetch(`/public/event_detail_api.php?id=${id}`)
            .then(r => r.json())
            .then(ev => {
                const box = document.getElementById('quickview');
                box.querySelector('.q-title').innerText = ev.title;
                box.querySelector('.q-city').innerText = ev.city;
                box.querySelector('.q-date').innerText = ev.date_time;
                box.querySelector('.q-desc').innerText = ev.description;

                box.classList.add('open');
            });
    });
});

document.querySelector('.quickview-close button').onclick = () => {
    document.getElementById('quickview').classList.remove('open');
};
