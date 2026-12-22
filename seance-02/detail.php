<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

// L'id doit être un nombre entier, sinon il est refusé
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
$requete->execute([$id]);
$equipement = $requete->fetch();

if (!$equipement) {
    http_response_code(404);
} else {
    // Historique des prêts, du plus récent au plus ancien
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);
    $prets = $requete->fetchAll();
}

// Couleur de la pastille selon l'état
$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $equipement ? e($equipement['reference']) : 'Introuvable' ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md bg-body-tertiary">
      <div class="container">
        <a class="navbar-brand" href="index.php">Prêt de matériel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <div class="navbar-nav">
            <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
            <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <a href="liste.php" class="d-inline-block mb-3">← Retour à la liste</a>

    <?php if (!$equipement): ?>
      <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: ?>
      <div class="card mb-4">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start gap-2">
            <h2 class="card-title h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
            <span class="badge <?= $couleurs[$equipement['etat']] ?>"><?= e($equipement['etat']) ?></span>
          </div>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </div>

      <h3 class="h5">Historique des prêts</h3>
      <ul class="list-group">
        <?php if (count($prets) === 0): ?>
          <li class="list-group-item">Aucun prêt</li>
        <?php endif; ?>
        <?php foreach ($prets as $pret): ?>
          <li class="list-group-item">
            <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
            <?php if ($pret['date_retour_effective'] !== null): ?>
              (rendu le <?= e($pret['date_retour_effective']) ?>)
            <?php else: ?>
              (en cours)
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </main>

  <footer class="border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
