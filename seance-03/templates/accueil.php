<h2 class="mb-3">Tableau de bord</h2>

<div class="row">
  <?php foreach ($nombres as $etat => $nombre): ?>
    <div class="col-md-4 mb-3">
      <div class="card text-center">
        <div class="card-body">
          <p class="display-5 mb-2"><?= (int) $nombre ?></p>
          <span class="badge <?= classe_etat($etat) ?>"><?= e($etat) ?></span>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<a href="<?= url('/equipements') ?>" class="btn btn-primary">Voir les équipements</a>
