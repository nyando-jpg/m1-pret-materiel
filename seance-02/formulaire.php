<?php
require __DIR__ . '/inc/db.php';

// Vrai si le texte est une date réelle au format AAAA-MM-JJ
function dateValide(string $texte): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

$pdo = connecter();
$erreurs = [];

// Valeurs affichées dans le formulaire (vides au départ)
$valeurs = [
    'emprunteur'  => '',
    'email'       => '',
    'equipement'  => $_GET['equipement'] ?? '',
    'date_sortie' => '',
    'date_retour' => '',
    'remarques'   => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupérer les valeurs saisies
    foreach ($valeurs as $champ => $valeur) {
        $valeurs[$champ] = trim($_POST[$champ] ?? '');
    }

    // 2. Valider
    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }

    $sortieOk = dateValide($valeurs['date_sortie']);
    $retourOk = dateValide($valeurs['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }

    $requete = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $requete->execute([$valeurs['equipement']]);
    if ($requete->fetchColumn() !== 'Disponible') {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    // 3. Enregistrer si tout est valide
    if (count($erreurs) === 0) {
        $pdo->beginTransaction();
        try {
            $requete = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $requete->execute([
                $valeurs['equipement'],
                $valeurs['emprunteur'],
                $valeurs['email'],
                $valeurs['date_sortie'],
                $valeurs['date_retour'],
                $valeurs['remarques'],
            ]);

            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
            $requete->execute([$valeurs['equipement']]);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        header('Location: detail.php?id=' . (int) $valeurs['equipement']);
        exit;
    }
}

// Seuls les équipements disponibles sont proposés
$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Nouveau prêt | Prêt de matériel</title>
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
            <a class="nav-link" href="liste.php">Équipements</a>
            <a class="nav-link active" aria-current="page" href="formulaire.php">Nouveau prêt</a>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <h2 class="mb-3">Nouveau prêt</h2>

    <?php if (count($erreurs) > 0): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="formulaire.php" method="post" novalidate>
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement" required>
          <option value="">Choisir un équipement</option>
          <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= $eq['id'] == $valeurs['equipement'] ? 'selected' : '' ?>>
              <?= e($eq['reference'] . ' - ' . $eq['designation']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
    </form>
  </main>

  <footer class="border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
