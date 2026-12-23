<a href="<?= url('/equipements') ?>" class="d-inline-block mb-3">← Retour à la liste</a>

<div class="card mb-4">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-start gap-2">
      <h2 class="card-title h4"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h2>
      <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
    </div>
    <?php if ($equipement['etat'] === 'Disponible'): ?>
      <a href="<?= url('/prets/nouveau?equipement=' . (int) $equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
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
        <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post" class="d-inline">
          <button type="submit" class="btn btn-sm btn-outline-primary ms-2">Enregistrer le retour</button>
        </form>
      <?php endif; ?>
    </li>
  <?php endforeach; ?>
</ul>
