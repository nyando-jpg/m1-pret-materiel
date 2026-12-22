# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3204 |
| **Nom et prénom** | RATOVONJOELY Ny Ando Irintsoa |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3:15 |
| **Dépôt public** | https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | 11:20 |
| **Système et version de PHP** | Windows 11, PHP 8.6.1 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ✅ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ✅ | ☐ | ☐ |
| Requêtes préparées | ☐ | ✅ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ✅ | ☐ |
| Échappement et failles XSS | ✅ | ☐ | ☐ | ☐ |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 20:45 | 1 | trous complétés, base créée avec init.php, .sqlite absent de Git | php non reconnu dans le terminal de VS Code | fermer et rouvrir VS Code |
| 21:00 | 2 | tableau rempli depuis la base, pastilles selon l'état, message si liste vide | aucune |  |
| 21:45 | 3 | ormulaire relié à la base, validation côté serveur, transaction, 6 tests faits | aucune |  |
| 22:30 | 4 | page détail reliée à la base, historique des prêts, erreur 404, redirection vers la page de l'équipement | aucune |  |
| 22:45 | 5 | header.php et footer.php créés dans inc, utilisés par toutes les pages | aucun |  |
| 23:00 | 6 | recherche ajoutée, injection SQL et XSS reproduites puis corrigées | aucune |  |
| 23:15 | 7 | défi D : nombre d'équipements par état sur l'accueil | aucune |  |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : les deux fois, j'ai le même message, « 4 équipements ». Le script efface les tables puis les recrée, donc si j'avais ajouté des prêts, ils seraient perdus. ERRMODE_EXCEPTION sert à afficher une erreur quand le SQL a un problème. On ne versionne pas le .sqlite car on peut le refaire avec init.php.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : c'est la même chose, <?= ?> est juste un raccourci de <?php echo ?>. (int) transforme l'id en nombre entier, comme ça on est sûr qu'il n'y a pas autre chose dans le lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : avec F5, la liste se recharge et rien n'est enregistré en double. Sans redirection, ce serait différent : le navigateur proposerait de renvoyer le formulaire, donc la même demande partirait deux fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 29 lignes étaient identiques entre mes pages. Si le fichier n'existe pas, include affiche un avertissement et la page continue, alors que require arrête tout. Ce qui est fragile : si j'oublie $titre dans une page, ou si je me trompe de nom, header.php ne marche plus bien, et rien ne me prévient avant d'ouvrir la page.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non, elle ne suffit pas. La requête préparée protège la base quand on envoie une valeur dans du SQL. L'échappement protège la page quand on affiche un texte. On ne peut pas remplacer l'un par l'autre : mon script a été enregistré avec une requête préparée, et il s'est quand même exécuté à l'affichage.

---

## 3\. Tests du formulaire (partie 3\)

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | 5 erreurs affichées | oui |
| E-mail invalide | erreur sur l'e-mail, saisie gardée | oui |
| Retour antérieur à la sortie | erreur sur les dates | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | retour à la liste, équipement « Prêté » | oui |
| Actualisation (F5) après enregistrement | la liste se recharge, pas de nouveau prêt | oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | refusé, « équipement non disponible » | oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference"; 
- **Recherche normale** (valeur saisie et résultat) :  « Caméra », 1 résultat (CA-007)
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :  la requête devient SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference. Les 4 équipements s'affichent. Mon apostrophe ferme le texte, donc la suite est lue comme du SQL. LIKE '%' accepte tout, donc tout s'affiche.
- **Correction appliquée** (copiez la ligne de code) :  $requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); puis $requete->execute(["%$q%"]);
- **Résultat après correction** : « Aucun équipement », ma saisie est cherchée comme un simple texte

### Expérience B : faille XSS

- **Ligne de code sans échappement** :  <?= $pret['emprunteur'] ?>
- **Valeur enregistrée** :  <script>alert('XSS')</script>
- **Comportement observé dans la page** :  une fenêtre « XSS » s'ouvre
- **Explication** : le navigateur croit que le nom fait partie du code de la page, donc il l'exécute 
- **Correction appliquée et résultat** : <?= e($pret['emprunteur']) ?>, le nom s'affiche comme du texte

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : mise en place
- **Essai seul avant le prompt** (durée, résultat) : même commande essayée dans PowerShell, là ça marche
- **Prompt envoyé** : « The term 'php' is not recognized... mais dans PowerShell ça marche »
- **Réponse retenue** (résumé) : VS Code était ouvert avant l'ajout de PHP au PATH, il faut le rouvrir
- **Réponse rejetée ou modifiée**, avec la raison : aucune
- **Vérification effectuée** : php -S localhost:8000 relancé dans VS Code, le serveur démarre
- **Apprentissage** (une phrase, avec vos mots) : un programme déjà ouvert ne voit pas le nouveau PATH

### Échange n° 2

- **Partie / niveau** : partie 6 / niveau 2
- **Essai seul avant le prompt** : j'ai fait la recherche ' OR '1'='1, mais je n'ai pas eu les 4 équipements
- **Prompt envoyé** : « Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 1 unrecognized token: "' ORDER BY reference" in liste.php:9 »
- **Réponse retenue** : il y avait une apostrophe en trop dans ma saisie. L'erreur prouve que la faille existe, car ma saisie change la requête SQL.
- **Réponse rejetée ou modifiée** : la première réponse de l'IA donnait plusieurs causes possibles, elle ne pouvait pas trancher sans le message d'erreur exact
- **Vérification effectuée** : même recherche sans l'apostrophe en trop : les 4 équipements s'affichent
- **Apprentissage** : il faut donner le message d'erreur exact à l'IA, pas seulement dire que ça ne marche pas

### Échange n° 3

- **Partie / niveau** : partie 7 / niveau 3, défi D
- **Essai seul avant le prompt** : pas d'essai seul, le tableau de bord marchait déjà mais un état vide ne s'affichait pas
- **Prompt envoyé** : « Dans mon tableau de bord, un état sans équipement ne s'affiche pas. Comment afficher 0, et quelle solution est la plus simple ? »
- **Réponse retenue** : un tableau PHP avec les 3 états à 0, rempli ensuite avec le résultat de la requête
- **Réponse rejetée ou modifiée** : la table etats avec LEFT JOIN, trop compliquée pour 3 états fixes
- **Vérification effectuée** : j'ai prêté les 2 équipements disponibles, l'accueil affiche bien Disponible 0
- **Apprentissage** : GROUP BY ne montre que les groupes qui existent, il ne peut pas inventer un 0

---

## 6\. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
|  |  |  |  |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D, tableau de bord
- **Démarche suivie** : brouillon fait avec l'IA. Une seule requête avec GROUP BY et COUNT, puis une boucle qui affiche une carte par état. J'ai choisi GROUP BY pour éviter de faire une requête par état.
- **Résultat** : 2 disponibles, 1 en panne, 1 prêté, et les nombres changent après un prêt (capture defi-d-tableau-de-bord.png)
- **Limites constatées** : si un état n'a aucun équipement, sa carte ne s'affiche pas, au lieu d'afficher 0

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**
GET sert à lire, et les données sont dans l'URL : la recherche. POST sert à enregistrer : le formulaire de prêt.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**
La saisie reste une simple valeur. Elle ne peut pas changer la requête. On évite l'injection SQL.

**3\. Rôle de `htmlspecialchars`, et faille évitée**
Il transforme les caractères spéciaux en texte. On évite la faille XSS.

**4\. Pourquoi rediriger après un POST réussi ?**
Pour ne pas enregistrer deux fois si on appuie sur F5.

**5\. Différence entre `include` et `require`**
Si le fichier manque, include affiche un avertissement et continue. require arrête la page.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**
Le SQL et le HTML sont dans le même fichier. Le même code est répété dans plusieurs pages.

---

## 9\. Bilan

- **Une notion maintenant claire** : la requête préparée
- **Une notion encore floue** : la transaction
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : 
- **Part du travail assistée par l'IA** (estimation en %) : 65 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) : 1. Le SQL est dans les pages, avec le HTML. 2. Le tableau $couleurs est répété dans 3 fichiers. 3. formulaire.php fait tout : il vérifie, il enregistre et il affiche.
- **Question à poser en début de séance 3** : où mettre le SQL pour ne plus l'avoir dans les pages ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ✅ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ✅ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☐ | ✅ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ✅ | ☐ |
| Échappement et failles XSS | ☐ | ✅ | ☐ | ☐ |

---

## 10\. Liste de contrôle avant rendu

- [ ✅] `php init.php` recrée la base sans erreur  
- [ ✅] Numéro ETU renseigné en tête de journal  
- [ ✅] Journal placé dans `journal/seance-02/` du dépôt public  
- [ ✅] Captures dans `journal/seance-02/captures/`  
- [ ✅] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [ ✅] Tag `seance-02` créé et poussé
