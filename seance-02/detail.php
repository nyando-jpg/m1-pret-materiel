<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VP-001 | Prêt de matériel</title>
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

    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start gap-2">
          <h2 class="card-title h4">VP-001 · Vidéoprojecteur</h2>
          <span class="badge text-bg-success">Disponible</span>
        </div>
        <p class="card-text text-body-secondary">Salle B12 · acheté en 2023</p>
        <a href="formulaire.php" class="btn btn-primary">Emprunter</a>
      </div>
    </div>

    <h3 class="h5">Historique des prêts</h3>
    <ul class="list-group">
      <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
      <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
    </ul>
  </main>

  <footer class="border-top py-3 text-center text-body-secondary small">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
