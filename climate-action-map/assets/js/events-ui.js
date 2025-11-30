document.querySelectorAll(".quick-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const id = btn.dataset.id;
        document.getElementById("quickViewOverlay").style.display = "block";

        fetch("/public/event_detail_quick.php?id=" + id)
            .then(r => r.text())
            .then(html => {
                document.getElementById("quickContent").innerHTML = html;
            });
    });
});

document.getElementById("closeQuick").onclick = () =>
    document.getElementById("quickViewOverlay").style.display = "none";
