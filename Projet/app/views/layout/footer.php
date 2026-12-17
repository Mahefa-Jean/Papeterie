<?php
// footer.php
$loadInscriptionJs = $loadInscriptionJs ?? false;
?>
</main>
<footer>
    <p>Application de gestion de papeterie — Tous droits réservés</p>
</footer>
<?php if ($loadInscriptionJs): ?>
    <script src="<?= htmlspecialchars(BASE_URL . 'js/inscription.js', ENT_QUOTES, 'UTF-8') ?>" defer></script>
<?php endif; ?>
</body>
</html>