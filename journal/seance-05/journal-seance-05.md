# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | 3204 |
| **Nom et prénom** | Ratovonjoely Ny Ando Irintsoa |
| **Date** | 29/12/2026 |
| **Durée réelle** | 4:00|
| **Dépôt public** | https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | Séance 5 : journal complété|
| **Système et version de PHP** | Windows 11, PHP 8.6.1 , composer 2.11.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ✅ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ✅ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ✅ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ |✅ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ✅ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
1. le routeur (Router.php)
2. la lecture de la requête (Request.php)
3. le chargeur automatique (autoload.php)
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 14:35| 1 |Flight installé avec Composer, autoload.php maison remplacé par celui de Composer |la classe App\Core\Database n'est pas trouvée |section autoload ajoutée dans composer.json, puis composer dump-autoload  |
| 15:30 | 2 | point d'entrée et 3 routes écrits avec Flight, 2 contrôleurs sans héritage | erreur 500 quand la méthode detail déclare int $id | string $id remis, puis conversion avec (int) dans le contrôleur |
| 15:50 | 3 | routes des prêts et PretController migrés vers Flight, Router, Request et Controller supprimés | la classe App\Controllers\Flight n'est pas trouvée pendant un test | use Flight; remis en haut de PretController.php |
| 16:15 | 4 | tableau de comparaison rempli, lignes comptées avec git diff | flight.debug était resté dans public/index.php après un test | ligne supprimée |
| 17:35| 5 | code source de Flight lu (Route.php, Router.php, Engine.php), réponses HTTP testées par l'IA | la page 405 de Flight est en anglais et sans notre mise en page | Flight::map('methodNotFound') ajouté dans config/routes.php |
| 18:00 | 6 | défi A : ApiController et 2 routes JSON | sans return après l'erreur 404, le code devient 200 et « false » s'ajoute au JSON (test fait par l'IA) | return ajouté après Flight::json() |
### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient la version exacte de chaque bibliothèque installée. On le versionne pour que tout le monde ait les mêmes versions. composer install installe les versions écrites dans composer.lock. composer update cherche des versions plus récentes permises par composer.json, puis modifie composer.lock.

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : c'est Flight qui crée l'objet contrôleur. Dans la route, je donne seulement le nom de la classe et de la méthode. Avec int $id, on a une erreur 500 : « App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given ». Une valeur de l'URL est toujours une chaîne, et Flight utilise strict_types=1, donc PHP ne la convertit pas en nombre. Il faut déclarer string $id et convertir avec (int).

| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | methode() et chemin() dans Request.php | Flight::request()->method et ->url | 5 (chemin() est gardé dans helpers.php) |
| Correspondance des routes | boucle avec preg_match dans Router.php | Flight::route() et Flight::start() | 25 |
| Paramètres d'URL | (\d+) et array_map('intval') | @id:[0-9]+, puis (int) dans le contrôleur | 2 |
| Lecture de GET et POST | get() et post() dans Request.php | Flight::request()->query et ->data | 15 |
| Rendu des vues | vue() avec ob_start() et extract() | Flight::render() dans afficher() | 5 |
| Réponses 404 et 405 | à la fin de Router.php, avec erreur() | notFound pour 404, automatique pour 405 | 5 |
| Redirection | rediriger() avec header() et exit | Flight::redirect() | 5 |
| Chargement des classes | autoload.php | Composer (PSR-4), pas Flight | 14 |

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse : Flight prend en charge les routes, la lecture de la requête, le rendu des vues, les réponses 404 et 405 et la redirection. Il me reste les modèles, la validation, les gabarits HTML et les règles de gestion, comme la limite de 14 jours. Le dossier app/ a environ 100 lignes de moins.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse : Flight redirige avec le code 303, mon routeur utilisait 302. Pour une mauvaise méthode, les deux répondent 405, mais Flight affiche un texte en anglais et envoie un en-tête Allow. Flight accepte aussi /EQUIPEMENTS en majuscules, alors que mon routeur répondait 404. La documentation explique comment utiliser Flight. Le code source montre ce qu'il fait vraiment, par exemple les valeurs par défaut.

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | 200, tableau de bord | oui |
| `GET /equipements/2` | 200, fiche de l'équipement | oui |
| `GET /equipements/abc` | 404, notre page « Page introuvable » | oui |
| `GET /equipements/999` | 404, « Équipement introuvable » | oui |
| `POST /prets/nouveau` avec des données invalides | 200, formulaire avec les erreurs | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | 303 vers la fiche de l'équipement (302 en séance 4) | oui |
| `GET /prets/3/retour` (route déclarée en POST seulement) | 405, « Méthode non autorisée pour cette adresse. » (testé par l'IA) | oui |
| `php tests/modeles.php` | 17 réussies sur 17 | oui |
---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** : vendor/flightphp/core/flight/net/Route.php, ligne 156 (méthode matchUrl). Le résultat est (?P<id>[0-9]+).
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** : 405. Router.php ligne 286 voit que l'adresse existe mais pas la méthode, puis Engine.php envoie 405 (ligne 917).
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** : 303 (Engine.php ligne 928), contre 302 en séance 4. Avec 303, le navigateur ouvre la nouvelle page en GET.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1
- **Partie / niveau** : partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas PSR-4
- **Prompt envoyé** : « Dans composer.json, à quoi sert "App\\": "app/" ? »
- **Réponse retenue (résumé)** : les classes qui commencent par App\ sont dans le dossier app/
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : j'ai ouvert vendor/composer/autoload_psr4.php et j'ai vu la ligne App\\ qui mène à /app
- **Apprentissage (une phrase, avec vos mots)** : après un changement de la section autoload, il faut lancer composer dump-autoload

### Échange n° 2

- **Partie / niveau** : partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas la syntaxe de Flight
- **Prompt envoyé** : « Dans routes.php, à quoi sert :[0-9]+ dans @id:[0-9]+ ? »
- **Réponse retenue (résumé)** : le paramètre id doit contenir seulement des chiffres, sinon la route ne correspond pas
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : sans :[0-9]+, /equipements/abc appelle le contrôleur et affiche « Équipement introuvable ». Avec, Flight répond 404 lui-même.
- **Apprentissage (une phrase, avec vos mots)** : la contrainte bloque une mauvaise adresse avant le contrôleur

### Échange n° 3
- **Partie / niveau** : partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas Flight::render
- **Prompt envoyé** : « Dans afficher(), à quoi sert 'contenu' dans Flight::render($gabarit, $donnees, 'contenu') ? »
- **Réponse retenue (résumé)** : le HTML de la vue est gardé dans la variable $contenu, puis layout.php l'affiche
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : sans 'contenu', la liste s'affiche sans menu ni style. Avec, la page est complète.
- **Apprentissage (une phrase, avec vos mots)** : on rend d'abord la vue, puis la mise en page autour

### Échange n° 4
- **Partie / niveau** : partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas cette option
- **Prompt envoyé** : « Dans git diff --no-index, à quoi sert --no-index ? »
- **Réponse retenue (résumé)** : cette option compare deux dossiers entre eux
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : sans l'option, rien ne s'affiche. Avec, je vois 60 lignes ajoutées et 158 supprimées.
- **Apprentissage (une phrase, avec vos mots)** : une commande qui n'affiche rien ne veut pas dire qu'il n'y a pas de différence

### Échange n° 5

- **Partie / niveau** : partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas ?P<id>
- **Prompt envoyé** : « Dans Route.php, à quoi sert ?P<id> dans (?P<id>[0-9]+) ? »
- **Réponse retenue (résumé)** : il donne le nom id à la partie trouvée dans l'adresse
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : j'ai lu la ligne 156 de Route.php. Le test a été fait par l'IA.
- **Apprentissage (une phrase, avec vos mots)** : Flight utilise des expressions régulières, comme mon routeur de la séance 4

### Échange n° 6

- **Partie / niveau** : partie 6 / niveau 3
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas Flight::json
- **Prompt envoyé** : « Dans ApiController.php, à quoi sert return après Flight::json(..., 404) ? »
- **Réponse retenue (résumé)** : Flight::json envoie la réponse mais n'arrête pas la méthode. Sans return, le deuxième Flight::json s'exécute aussi.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée (documentation, test, relecture du code)** : test fait par l'IA. Sans return, le code est 200 et « false » s'ajoute. Avec, le code est 404 et le JSON est correct.
- **Apprentissage (une phrase, avec vos mots)** : envoyer une réponse n'arrête pas la fonction, il faut return

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Uncaught Error: Class "App\Core\Database" not found in tests/modeles.php:26 | Composer ne connaissait pas le dossier app/ | section psr-4 ajoutée, puis composer dump-autoload | déclarer l'espace de noms dans composer.json |
| App\Controllers\EquipementController::detail(): Argument #1 ($id) must be of type int, string given | Flight envoie les paramètres d'URL sous forme de chaînes | string $id, puis (int) $id | toujours déclarer string pour un paramètre d'URL |
| Class "App\Controllers\Flight" not found | use Flight; enlevé exprès pour un test : PHP cherche Flight dans l'espace de noms App\Controllers | use Flight; remis | ajouter use pour chaque classe qui vient d'ailleurs |
| Method Not Allowed. Allowed Methods are: POST, OPTIONS | adresse ouverte en GET, mais la route existe seulement en POST | page d'erreur ajoutée avec Flight::map('methodNotFound') | tester aussi les mauvaises méthodes |
| {"erreur":"\u00c9quipement introuvable."}false | pas de return après Flight::json() (test fait par l'IA) | return ajouté | mettre return après une réponse d'erreur |


---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, API JSON
- **Démarche suivie** : l'IA a écrit un contrôleur ApiController avec deux méthodes, liste et detail. Il utilise le modèle Equipement sans le changer, et Flight::json à la place des vues. Un contrôleur séparé évite de mélanger le HTML et le JSON.
- **Résultat** (captures dans `journal/seance-05/captures/`) : /api/equipements renvoie les 4 équipements (capture defi-a-json.png). /api/equipements/999 renvoie 404 avec un message en JSON.
- **Limites constatées** : /api/equipements/abc renvoie notre page 404 en HTML, pas en JSON. L'API est ouverte à tous, sans connexion.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> Composer installe les bibliothèques et leurs bonnes versions. Il charge aussi les classes automatiquement.

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> composer.lock garde les versions exactes. vendor/ est lourd et se reconstruit avec composer install.

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> Flight::route() relie une méthode HTTP et une adresse à une classe et une méthode. Flight trouve la route, crée le contrôleur et lui donne les paramètres.

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> Flight redirige avec 303, mon routeur utilisait 302.

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> Les modèles (accès aux données) et la validation des formulaires.

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> Pour : moins de code à écrire et à maintenir. Contre : on dépend d'une bibliothèque qu'il faut apprendre et mettre à jour.

---

## 9. Bilan

- **Une notion maintenant claire** : les routes avec Flight
- **Une notion encore floue** : les expressions régulières
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : vendor/flightphp/core/flight/net/Route.php, ligne 167
- **Part du travail assistée par l'IA** (estimation en %) : 60 %
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1. Docker ne peut pas être installé sur mon premier ordinateur, j'utilise un autre ordinateur
  2. Version de Docker : 27.5.1
  3. L'image hello-world lancée depuis Docker Desktop affiche « Hello from Docker! »
- **Question à poser en début de séance 6** : pourquoi utiliser Docker si PHP est déjà installé sur mon ordinateur ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ |✅ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ✅  | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ✅  | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ✅ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ✅  | ☐ |

---

## 10. Liste de contrôle avant rendu

- [✅  ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ✅ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ✅ ] Numéro ETU renseigné en tête de journal
- [ ✅ ] Journal placé dans `journal/seance-05/` du dépôt public
- [✅  ] Captures dans `journal/seance-05/captures/`
- [✅  ] Sources placées dans `seance-05/`, commits poussés
- [ ✅ ] Tag `seance-05` créé et poussé
