    </main>
</div> <!-- page-container -->

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Climate Action & Participation Map.</p>
</footer>

<script>
for (let i = 0; i < 18; i++) {
  const leaf = document.createElement("div");
  leaf.className = "leaf";
  leaf.textContent = "🍁";
  leaf.style.left = Math.random() * 100 + "vw";
  leaf.style.animationDelay = (Math.random() * 8) + "s";
  leaf.style.animationDuration = (7 + Math.random() * 5) + "s";
  document.body.appendChild(leaf);
}
</script>

<div id="quickview" class="quickview-overlay">
    <div class="quickview-close"><button>&times;</button></div>

    <h2 class="q-title"></h2>
    <p class="q-city"></p>
    <p class="q-date"></p>
    <p class="q-desc"></p>

    <a id="q-link" class="btn" href="#" target="_blank">Go to Event</a>
</div>

<script>
document.addEventListener("click", function (e) {
    const isButton = e.target.matches(".dropdown-btn");
    const dropdown = e.target.closest(".dropdown");

    document.querySelectorAll(".dropdown-menu").forEach(menu => {
        if (!menu.contains(e.target)) menu.style.display = "none";
    });

    if (isButton && dropdown) {
        const menu = dropdown.querySelector(".dropdown-menu");
        menu.style.display = menu.style.display === "flex" ? "none" : "flex";
    }
});
</script>

<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>
</body>
</html>
