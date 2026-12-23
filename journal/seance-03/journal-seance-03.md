# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3204 |
| **Nom et prénom** | RATOVONJOELY Ny Ando Irintsoa |
| **Date** |23/12/2026  |
| **Durée réelle** | 4:00 |
| **Dépôt public** |https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | 13:10 |
| **Système et version de PHP** | Windows 11, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ✅| ☐ |
| Écrire une expression régulière simple | ☐ | ✅ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ |✅ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ✅ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ✅ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
1. Le SQL est dans les pages, avec le HTML.
2. Le tableau $couleurs est répété dans 3 fichiers.
3. formulaire.php fait tout : il vérifie, il enregistre et il affiche.
---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 9:10 | 1 | public/index.php, helpers.php, config.php et db.php créés, adresses testées | aucune |  |
| 9:45 | 2 | routes.php, router.php et actions provisoires créés, adresses testées, 404 et 405 vérifiés | aucune |  |
| 10:15 | 3 | pages migrées dans src et templates, route de retour ajoutée, anciens fichiers supprimés | aucune |  |
| 10:35 | 4 | 9 adresses testées avec curl, tous les codes sont bons | aucune |  |
| 10:55 | 5 | base mise dans public puis téléchargée, base remise dans data, 404 vérifiés | aucune |  |
| 13:00 | 6 | défi B : message affiché une seule fois après un prêt ou un retour, avec la session | aucune |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : ce qui change selon l'adresse : l'URI, le chemin et la requête. La méthode reste GET. Avant rtrim, /equipements et /equipements/ sont deux chemins différents. Après rtrim, c'est le même. On met public/ en racine pour que le navigateur ne puisse pas ouvrir le reste, comme la base de données et le code.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : ... donne les valeurs du tableau une par une à la fonction, par exemple action_detail(3). 404 veut dire que l'adresse n'existe pas. 405 veut dire que l'adresse existe, mais pas avec cette méthode. Comme ça, on sait où est l'erreur. On convertit en entier dans le routeur pour le faire une seule fois : toutes les actions reçoivent un vrai nombre.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul fichier PHP est accessible, public/index.php. Avant, chaque page contenait la connexion à la base, l'inclusion du header et du footer, et son titre. Les couleurs des états étaient aussi répétées dans 3 fichiers. Maintenant, la connexion, la mise en page et les couleurs sont écrites une seule fois.

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : la configuration, les mots de passe et les bases de données doivent rester hors du dossier public. Le code PHP peut les lire, mais pas le navigateur. Il ne faut pas non plus mettre les mots de passe sur GitHub.

---

## 3\. Tests du routeur (partie 4\)

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200, accueil | oui |
| `GET /equipements/` | 200, la barre finale est enlevée | oui |
| `GET /equipements/3?q=x` | 200, le paramètre q est ignoré | oui |
| `GET /equipements/999` | 404, équipement introuvable | oui |
| `GET /equipements/abc` | 404, aucune route ne correspond | oui |
| `POST /equipements` | 405, l'adresse existe mais seulement en GET | oui |
| `GET /prets/3/retour` | 405, l'adresse existe mais seulement en POST | oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 302, retour à la fiche, rien n'est modifié | oui |
| `GET /index.php` | 404, cette adresse n'est pas dans les routes | oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : http://localhost:8000/pret.sqlite, code 200, le fichier se télécharge 
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404, 404, 404
- **Explication du risque** : n'importe qui peut télécharger la base et lire les noms et les e-mails des emprunteurs
- **Règle d'architecture retenue** : dans public/, on met seulement index.php et les fichiers comme le CSS et les images

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas static
- **Prompt envoyé** : « Dans db.php, à quoi sert le mot static devant $pdo ? »
- **Réponse retenue (résumé)** : la variable garde sa valeur entre deux appels, donc la connexion s'ouvre une seule fois
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : j'ai comparé deux appels de connecter(). Avec static : true. Sans static : false.
- **Apprentissage** : static permet à une fonction de se souvenir d'une valeur

### Échange n° 2

- **Partie / niveau** : partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne comprenais pas cette ligne
- **Prompt envoyé** : « Dans router.php, à quoi sert array_shift($trouve) ? »
- **Réponse retenue (résumé)** : preg_match met d'abord tout le chemin dans $trouve, puis l'id. array_shift enlève le chemin pour garder seulement l'id.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : j'ai enlevé la ligne, /equipements/3 affichait id = 0. Je l'ai remise, id = 3 est revenu.
- **Apprentissage** : la première case de $trouve contient toujours tout le texte trouvé

### Échange n° 3

- **Partie / niveau** : partie 3 / niveau 2
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne connaissais pas extract
- **Prompt envoyé** : « Dans helpers.php, à quoi sert extract($donnees) dans la fonction vue() ? »
- **Réponse retenue (résumé)** : extract transforme les clés du tableau en variables. Le gabarit peut utiliser $nombres directement.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : j'ai enlevé la ligne, j'ai eu « Undefined variable $nombres ». Je l'ai remise, la page marche.
- **Apprentissage** : le gabarit ne connaît que les variables que l'action lui donne

### Échange n° 4

- **Partie / niveau** : partie 6 / niveau 3, défi B
- **Essai seul avant le prompt (durée, résultat)** : pas d'essai seul, je ne comprenais pas pourquoi on efface le message
- **Prompt envoyé** : « Dans lire_confirmation(), à quoi sert unset($_SESSION['confirmation']) ? »
- **Réponse retenue (résumé)** : la session garde le message. unset l'efface après la lecture, pour l'afficher une seule fois.
- **Réponse rejetée ou modifiée, avec la raison** : aucune
- **Vérification effectuée** : sans unset, le message reste après F5 et sur l'accueil. Avec unset, il disparaît.
- **Apprentissage** : une donnée reste dans la session tant qu'on ne l'efface pas

---

## 6\. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Warning: Undefined variable $nombres in templates/accueil.php on line 4 | extract enlevé exprès pour un test, le gabarit ne reçoit plus ses variables | extract remis dans vue() | vérifier que l'action donne toutes les variables au gabarit |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, message de confirmation
- **Démarche suivie** : brouillon fait avec l'IA. L'action écrit le message dans la session, puis redirige. La page suivante lit le message et l'efface. J'ai choisi la session car une variable PHP est perdue après une redirection. Je n'ai pas mis le message dans l'URL, car il reviendrait à chaque F5.
- **Résultat** : « Prêt enregistré » et « Retour enregistré » s'affichent une seule fois (capture defi-b-confirmation.png)
- **Limites constatées** : un seul message à la fois. Si deux onglets sont ouverts, le message peut s'afficher dans le mauvais onglet.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**
Toutes les pages passent par un seul fichier, public/index.php. Avant, je répétais le même code dans chaque page.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**
Pour que personne ne puisse ouvrir mon code ou ma base de données.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**
L'adresse demandée, par exemple /equipements/3?q=cam. parse_url garde seulement /equipements/3.

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**
404 : la page n'existe pas. 405 : la page existe, mais pas avec cette méthode (GET ou POST).

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**
ob_start garde le HTML en mémoire. ob_get_clean le récupère pour le mettre dans la mise en page.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**
Le SQL est mélangé avec les actions. Toutes les fonctions sont globales.

---

## 9\. Bilan

- **Une notion maintenant claire** : le routeur
- **Une notion encore floue** : les expressions régulières
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 55 %
- **Trois limites de mon code actuel (pour la séance 4)** : 1. Les actions sont des fonctions globales. 2. Le SQL est au milieu des actions. 3. Il n'y a pas d'objet pour un équipement ou un prêt.
- **Question à poser en début de séance 4** : comment ranger le SQL dans des classes ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ✅ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ✅ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ✅ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ✅ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ✅ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ✅] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [✅ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [✅ ] Numéro ETU renseigné en tête de journal  
- [ ✅] Journal placé dans `journal/seance-03/` du dépôt public  
- [✅ ] Captures dans `journal/seance-03/captures/`  
- [✅ ] Sources placées dans `seance-03/`, commits poussés  
- [ ✅] Tag `seance-03` créé et poussé