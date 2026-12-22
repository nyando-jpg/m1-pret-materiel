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
    <form action="#" method="post">
      <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur" required>
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email" required>
      </div>

      <div class="mb-3">
        <label for="equipement" class="form-label">Équipement</label>
        <select class="form-select" id="equipement" name="equipement">
          <option value="VP-001">Vidéoprojecteur</option>
          <option value="IP-001">Imprimante</option>
          <option value="CG-001">Chargeur</option>
          <option value="PC-001">Ordinateur portable</option>
        </select>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
        </div>
        <div class="col-md-6 mb-3">
          <label for="date_retour" class="form-label">Retour prévu</label>
          <input type="date" class="form-control" id="date_retour" name="date_retour" required>
        </div>
      </div>

      <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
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
