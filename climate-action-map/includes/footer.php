</main>
</div> <!-- page-container (main branch) -->

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> Climate Action & Participation Map.</p>
</footer>

<!-- 🍃 Falling Leaves Animation (main branch feature) -->
<script>
for (let i = 0; i < 18; i++) {
  const leaf = document.createElement("div");
  leaf.className = "leaf";
  leaf.style.left = Math.random() * 100 + "vw";
  leaf.style.animationDelay = (Math.random() * 8) + "s";
  leaf.style.animationDuration = (7 + Math.random() * 5) + "s";
  document.body.appendChild(leaf);
}
</script>

<!-- JS -->
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>

</body>
</html>
