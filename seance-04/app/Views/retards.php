<h2 class="mb-3">Prêts en retard</h2>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th>Équipement</th><th>Emprunteur</th><th>E-mail</th><th>Retour prévu</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php if (count($prets) === 0): ?>
        <tr>
          <td colspan="5">Aucun prêt en retard</td>
        </tr>
      <?php endif; ?>
      <?php foreach ($prets as $pret): ?>
        <tr>
          <td><?= e($pret['reference'] . ' - ' . $pret['designation']) ?></td>
          <td><?= e($pret['emprunteur']) ?></td>
          <td><?= e($pret['email']) ?></td>
          <td><?= e($pret['date_retour_prevue']) ?></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
