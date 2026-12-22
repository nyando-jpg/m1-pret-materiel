<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// Une seule requête : elle regroupe les équipements par état et les compte
$etats = $pdo->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat ORDER BY etat')->fetchAll();

// Couleur de la pastille selon l'état
$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Accueil';
$pageActive = 'accueil';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2 class="mb-3">Tableau de bord</h2>

    <div class="row">
      <?php foreach ($etats as $ligne): ?>
        <div class="col-md-4 mb-3">
          <div class="card text-center">
            <div class="card-body">
              <p class="display-5 mb-2"><?= (int) $ligne['nombre'] ?></p>
              <span class="badge <?= $couleurs[$ligne['etat']] ?>"><?= e($ligne['etat']) ?></span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
