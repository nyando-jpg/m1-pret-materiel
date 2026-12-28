<h2 class="mb-3">Erreur <?= (int) $code ?></h2>
<div class="alert alert-danger"><?= e($message) ?></div>
<a href="<?= url('/') ?>" class="btn btn-primary">Retour à l'accueil</a>
