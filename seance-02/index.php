<?php
require __DIR__ . '/inc/db.php';

$titre = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2 class="mb-3">Bienvenue</h2>
    <p>Consultez les équipements disponibles ou enregistrez un nouveau prêt.</p>
    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
