# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | 3204 |
| **Nom et prénom** | Ratovonjoely Ny Ando Irintsoa |
| **Date** | 28/12/2026 |
| **Durée réelle** | 3:15|
| **Dépôt public** | https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | 21:55|
| **Système et version de PHP** | Windows 11, PHP 8.6.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ✅| ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ✅ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ✅ | ☐ | ☐ |
| Écrire un test automatisé simple | ☐ | ✅ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ✅ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.
1. Les actions sont des fonctions globales 
2. Le SQL est au milieu des actions 
3. Il n'y a pas d'objet pour un équipement ou un prêt 
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|19:00 | 1 |dossiers créés, classes Database et Equipement écrites |aucune | |
|19:30 | 2 |chargeur automatique, index.php et config déplacée, modèle testé avec essai.php | classe Equipement introuvable quand le fichier s'appelle Equipements.php |fichier renommé comme la classe |
| 19:55| 3 |Request, Router, Controller, Pret et 3 contrôleurs créés, vues déplacées, src et templates supprimés |page d'erreur cassée quand erreur() est protected | erreur() remise en public|
|20:30 | 4 | tests/modeles.php écrit, 13 vérifications réussies sur une base temporaire|Warning : DB_FILE définie deux fois| config.php définit DB_FILE seulement si elle n'existe pas|
|21:00 | 5 | règle des 14 jours ajoutée dans Pret, 15 vérifications réussies, audit des dépendances| grep ne trouve pas $_GET, même quand il existe|apostrophes et \ devant $  |
|21:45 | 6 | défi B : page /prets/retards et Pret::enRetard()| page vide avec = NULL, sans message d'erreur|IS NULL à la place |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : static veut dire que la méthode s'appelle sur la classe, sans créer d'objet. La connexion est gardée dans une propriété statique pour l'ouvrir une seule fois et la réutiliser partout. self:: désigne la classe, $this-> désigne l'objet créé avec new.

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : PHP appelle le chargeur quand on utilise une classe pas encore chargée. Si le nom du fichier est différent du nom de la classe, le chargeur ne trouve pas le fichier et PHP affiche « Class not found ».

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : erreur() est publique car le routeur l'appelle aussi, pour les erreurs 404 et 405, et il n'est pas un contrôleur. Avec la validation dans le modèle, les règles sont à un seul endroit : on peut les réutiliser et les tester sans navigateur.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : on ne teste pas les contrôleurs, le routeur, les vues et les redirections. Ils ont besoin d'une vraie requête HTTP, et rediriger() et erreur() arrêtent le script avec exit. L'affichage doit être vérifié dans le navigateur.

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : un seul fichier de l'application, app/Models/Pret.php, et aussi tests/modeles.php pour les tests. En séance 2, il y avait aussi un seul fichier, formulaire.php, mais la règle était au milieu du HTML et du SQL, et on ne pouvait pas la tester sans navigateur.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 15 écrites, 15 réussies | oui |
| `grep -rn "Database" app/Controllers app/Views` | rien | oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | rien | oui |
| `grep -rnE '\$_GET\|\$_POST' app/Models app/Views` | rien (lancé avec git grep) | oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | mêmes codes | oui |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés** : 1 fichier de l'application, app/Models/Pret.php, et 1 fichier de test, tests/modeles.php
- **Même modification dans la séance 2 : fichiers concernés** : 1 fichier, formulaire.php, qui mélange validation, SQL et HTML
- **Conclusion sur la séparation des responsabilités** : le nombre de fichiers est le même, mais la règle est plus facile à trouver et à tester. Le contrôleur et la vue ne changent pas.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne comprenais pas cette ligne
- **Prompt envoyé** : « Dans autoload.php, à quoi sert str_replace('\\', '/', ...) ? »
- **Réponse retenue (résumé)** : il change les \ du nom de la classe en /, pour avoir le chemin du fichier
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : j'ai affiché $chemin, j'ai vu Models/Equipement.php puis Core/Database.php
- **Apprentissage** : le nom complet de la classe donne le chemin de son fichier

### Échange n° 2

- **Partie / niveau** : partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne comprenais pas cette ligne
- **Prompt envoyé** : « Dans Router.php, à quoi sert $controleur->$action(...$parametres) ? »
- **Réponse retenue (résumé)** : $action contient le nom de la méthode à appeler, et ... donne les paramètres
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : var_dump sur /equipements/3, j'ai vu EquipementController, detail et 3
- **Apprentissage** : on peut appeler une méthode dont le nom est dans une variable

### Échange n° 3

- **Partie / niveau** : partie 4 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas le code de sortie
- **Prompt envoyé** : « Dans modeles.php, à quoi sert exit($echecs > 0 ? 1 : 0) ? »
- **Réponse retenue (résumé)** : le script renvoie 0 si tout est bon, 1 s'il y a un échec
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : $LASTEXITCODE donne 0. Avec une vérification fausse, il donne 1.
- **Apprentissage** : un autre programme peut savoir si les tests passent grâce au code de sortie

### Échange n° 4

- **Partie / niveau** : partie 5 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne comprenais pas le \
- **Prompt envoyé** : « Dans la commande grep, à quoi sert \ devant $_GET ? »
- **Réponse retenue (résumé)** : $ veut dire fin de ligne. \$ cherche le vrai caractère $.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : dans app/Core, sans \ rien ne s'affiche, avec \ je vois 2 lignes de Request.php
- **Apprentissage** : un audit qui n'affiche rien peut aussi être une mauvaise commande

### Échange n° 5

- **Partie / niveau** : partie 6 / niveau 3, défi B
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas IS NULL
- **Prompt envoyé** : « Dans enRetard(), pourquoi IS NULL et pas = NULL ? »
- **Réponse retenue (résumé)** : NULL veut dire pas de valeur. = NULL n'est jamais vrai, il faut IS NULL.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : avec = NULL, la page est vide. Avec IS NULL, le prêt de Hery revient.
- **Apprentissage** : une requête SQL fausse peut ne donner aucune erreur

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Uncaught Error: Class "App\Models\Equipement" not found in essai.php:7 | fichier renommé exprès en Equipements.php pour un test | nom Equipement.php remis | donner au fichier le même nom que la classe |
| Uncaught Error: Call to protected method App\Core\Controller::erreur() from scope App\Core\Router in app/Core/Router.php:40 | erreur() mise en protected exprès pour un test | public remis | mettre public une méthode appelée par une autre classe |
| Warning: Constant DB_FILE already defined in config/config.php on line 3 | DB_FILE définie dans le test et dans config.php | if (!defined('DB_FILE')) ajouté dans config.php | vérifier qu'une constante n'existe pas avant de la définir |
---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, prêts en retard
- **Démarche suivie** : brouillon fait avec l'IA. Le SQL est dans Pret::enRetard(), le contrôleur appelle le modèle, la vue affiche le tableau. J'ai choisi un JOIN pour avoir l'équipement avec une seule requête. La date est un paramètre, pour pouvoir tester avec une date fixe.
- **Résultat** (captures dans `journal/seance-04/captures/`) : la page /prets/retards affiche le prêt de Hery, et 17 vérifications réussies (capture defi-b-retards.png)
- **Limites constatées** : la page n'affiche pas le nombre de jours de retard et n'envoie pas d'e-mail à l'emprunteur

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle gère les données et les règles. La vue affiche le HTML. Le contrôleur reçoit la requête, appelle le modèle et choisit la vue.

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Le modèle ne connaît ni le HTML ni $_GET. La vue et le contrôleur ne font pas de SQL.

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Il charge une classe quand on l'utilise. App\Models\Pret donne app/Models/Pret.php.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> C'est plus rapide, on peut relancer les tests à chaque changement, et on teste seulement les règles.

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> static s'appelle sur la classe : Equipement::trouver(3). Une méthode d'instance s'appelle sur un objet : $routeur->repartir(...).

**6. Deux limites de ce MVC fait maison**

> Il faut maintenir soi-même le routeur et le reste. Il manque des fonctions, comme la connexion des utilisateurs ou la protection CSRF des formulaires.

---

## 9. Bilan

- **Une notion maintenant claire** : le rôle du modèle, de la vue et du contrôleur
- **Une notion encore floue** : les espaces de noms
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune
- **Part du travail assistée par l'IA** (estimation en %) : 90 %
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. le routeur (Router.php)
  2. la lecture de la requête (Request.php)
  3. le chargeur automatique (autoload.php)
- **Question à poser en début de séance 5** : comment Composer remplace-t-il notre chargeur automatique ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ✅ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ✅ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ✅ | ☐ |
| Écrire un test automatisé simple | ☐ | ☐ | ✅ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☐ |✅ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ✅] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [✅ ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [✅ ] Numéro ETU renseigné en tête de journal
- [ ✅] Journal placé dans `journal/seance-04/` du dépôt public
- [ ✅] Captures dans `journal/seance-04/captures/`
- [ ✅] Sources placées dans `seance-04/`, commits poussés
- [ ✅] Tag `seance-04` créé et poussé
