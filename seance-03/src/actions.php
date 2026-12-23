<?php
// GET / : le tableau de bord
function action_accueil(): void
{
    $etats = connecter()->query('SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat')->fetchAll();

    // Tous les états commencent à 0, puis on met les vrais nombres
    $nombres = ['Disponible' => 0, 'En panne' => 0, 'Prêté' => 0];
    foreach ($etats as $ligne) {
        $nombres[$ligne['etat']] = $ligne['nombre'];
    }

    vue('accueil', ['nombres' => $nombres], 'Accueil');
}

// GET /equipements : la liste, avec la recherche
function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');

    $requete = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $requete->execute(["%$q%"]);

    vue('liste', ['q' => $q, 'equipements' => $requete->fetchAll()], 'Équipements');
}

// GET /equipements/{id} : la fiche et l'historique des prêts
function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $requete->execute([$id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $requete->execute([$id]);

    vue('detail', ['equipement' => $equipement, 'prets' => $requete->fetchAll()], $equipement['reference']);
}

// GET /prets/nouveau : le formulaire vide
function action_formulaire(): void
{
    $valeurs = valeurs_vides();
    $valeurs['equipement'] = $_GET['equipement'] ?? '';

    afficher_formulaire($valeurs, []);
}

// POST /prets/nouveau : vérifie la saisie et enregistre le prêt
function action_enregistrer(): void
{
    $valeurs = valeurs_vides();
    foreach ($valeurs as $champ => $valeur) {
        $valeurs[$champ] = trim($_POST[$champ] ?? '');
    }

    $erreurs = valider_pret($valeurs);
    if (count($erreurs) > 0) {
        afficher_formulaire($valeurs, $erreurs);
        return;
    }

    $pdo = connecter();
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

    confirmer('Prêt enregistré');
    rediriger('/equipements/' . (int) $valeurs['equipement']);
}

// POST /prets/{id}/retour : enregistre le retour d'un prêt
function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $requete->execute([$id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    // Un prêt déjà rendu n'est pas modifié une deuxième fois
    if ($pret['date_retour_effective'] === null) {
        $pdo->beginTransaction();
        try {
            $requete = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $requete->execute([date('Y-m-d'), $id]);

            $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $requete->execute([$pret['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            throw $exception;
        }

        confirmer('Retour enregistré');
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}

// ---- Fonctions utilisées par les actions du formulaire ----

function valeurs_vides(): array
{
    return [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];
}

function afficher_formulaire(array $valeurs, array $erreurs): void
{
    // Seuls les équipements disponibles sont proposés
    $equipements = connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

    vue('formulaire', [
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
        'equipements' => $equipements,
    ], 'Nouveau prêt');
}

// Vrai si le texte est une date réelle au format AAAA-MM-JJ
function date_valide(string $texte): bool
{
    $date = DateTime::createFromFormat('Y-m-d', $texte);
    return $date !== false && $date->format('Y-m-d') === $texte;
}

// Renvoie la liste des erreurs (vide si tout est bon)
function valider_pret(array $valeurs): array
{
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }

    $sortieOk = date_valide($valeurs['date_sortie']);
    $retourOk = date_valide($valeurs['date_retour']);
    if (!$sortieOk) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retourOk) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortieOk && $retourOk && $valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être avant la sortie.';
    }

    $requete = connecter()->prepare('SELECT etat FROM equipements WHERE id = ?');
    $requete->execute([$valeurs['equipement']]);
    if ($requete->fetchColumn() !== 'Disponible') {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    return $erreurs;
}
