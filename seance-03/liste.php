<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');

$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$requete->execute(["%$q%"]);
$equipements = $requete->fetchAll();

// Couleur de la pastille selon l'état
$couleurs = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titre = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>
  <main class="container my-4">
    <h2 class="mb-3">Équipements</h2>

    <form action="liste.php" method="get" class="d-flex gap-2 mb-3">
      <input type="search" class="form-control" name="q" value="<?= e($q) ?>" placeholder="Désignation" aria-label="Rechercher une désignation">
      <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    <div class="table-responsive">
      <table class="table table-striped table-hover">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($equipements) === 0): ?>
            <tr>
              <td colspan="4">Aucun équipement</td>
            </tr>
          <?php endif; ?>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td><span class="badge <?= $couleurs[$eq['etat']] ?>"><?= e($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
<?php require __DIR__ . '/inc/footer.php'; ?>
