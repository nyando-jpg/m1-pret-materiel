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

$titre = $equipement ? $equipement['reference'] : 'Introuvable';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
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
<?php require __DIR__ . '/inc/footer.php'; ?>
