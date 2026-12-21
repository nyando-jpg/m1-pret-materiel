# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** | 3204 |
| **Nom et prénom** | RATOVONJOELY Ny Ando Irintsoa |
| **Date** | 21/12/2026 |
| **Durée réelle** | 3:00 |
| **Dépôt public** | https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | 00:30 |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ✅ | ☐ |
| Formulaire HTML | ☐ | ☐ | ✅ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ✅ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ✅ | ☐ | ☐ |
| Tests responsive | ☐ | ✅ | ☐ | ☐ |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
| 22:45 | 1 | trous remplis, 4 équipements ajoutés, page ouverte dans le navigateur | td proposé à la place de nav, validateur W3C en panne (503) | trouver d'autre validateur |
| 23:05 | 2 | formulaire complété, validation native testée (champ vide, e-mail faux), focus via label | aucune |  |
| 23:25 | 3 | Bootstrap ajouté (CDN), navbar responsive, tableau rayé + pastilles, formulaire stylé, dates en col-md-6  | lien actif de la navbar non visible au départ | classe active + aria-current="page" sur le lien de la page courante |
| 23:45 | 4 | captures 360/768/1280 de liste et formulaire, débordement du tableau corrigé  | tableau qui dépassait à 360 px | div table-responsive autour du tableau |
| 24:00 | 5 | page détail construite d'après la maquette (card, badge, list-group), liens Voir et Emprunter reliés | aligner titre et pastille sur la même ligne | d-flex justify-content-between |
| 00:30 | 6 | défi B : couleurs ITU via variables CSS | --bs-primary ne changeait pas la couleur des boutons | redéfinir aussi --bs-btn-bg dans .btn-primary |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport c'est pour aider a l'appareil a s'adapter mais non a forcer l'affichage. thead et tbody sont separe car thead peut etre fixe pour plusierus page et seulement tbody change.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : id identifie l'élément dans la page (lien avec le label via for, CSS, JS). name est le nom de la donnée envoyée au serveur. PHP utilise name : $_POST['email'].

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : la navigation se replie en dessous de 768 px (seuil md). C'est la classe navbar-expand-md qui commande ce seuil.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :  partie 1 / niveau 1
- **Essai seul avant le prompt** (durée, résultat) :  10 min
- **Prompt envoyé** :  est ce que tu peux corriger ca (coller le code)
- **Réponse retenue** (résumé) :  tout est presque parfait a part le td 
- **Réponse rejetée ou modifiée**, avec la raison : accepte
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : page ouverte dans le navigateur, lien Voir testé 
- **Apprentissage** (une phrase, avec vos mots) : c'est nav pour les liens et td doit seulement etre dans de tr

### Échange n° 2

- **Partie / niveau** :  partie 1 / niveau 1
- **Essai seul avant le prompt** :  5min
- **Prompt envoyé** :  explication de meta viewport
- **Réponse retenue** :  sans viewport, le mobile affiche la page comme un écran de ~980 px et la rétrécit
- **Réponse rejetée ou modifiée** :  aucune
- **Vérification effectuée** :  test F12 avec et sans la ligne.
- **Apprentissage** : sans meta viewport, une page n'est pas vraiment responsive sur mobile

### Échange n° 3

- **Partie / niveau** :  partie 2 / niveau 1 
- **Essai seul avant le prompt** :  10 min, formulaire rempli, doute sur id et name qui ont la même valeur
- **Prompt envoyé** :  Dans mon formulaire, id et name ont souvent la même valeur. À quoi sert chacun, et lequel PHP va lire ?
- **Réponse retenue** :  id identifie l'élément dans la page (label for, CSS, JS) ; name est la clé envoyée au serveur, lue par PHP avec $_POST['name'].
- **Réponse rejetée ou modifiée** :  l'IA proposait d'ajouter un pattern sur l'e-mail ; rejeté, type="email" suffit pour l'énoncé.
- **Vérification effectuée** :  documentation MDN de input ; envoi du formulaire et lecture de l'URL / onglet Réseau (F12) : seules les clés name apparaissent.
- **Apprentissage** : id sert au navigateur, name sert au serveur.

### Échange n° 4
- **Partie / niveau** : partie 3 / niveau 2
- **Essai seul avant le prompt** : 15 min avec la doc Bootstrap, navbar faite mais le menu ne se repliait pas sur mobile
- **Prompt envoyé** : « Ma navbar Bootstrap 5.3 ne se replie pas sur mobile, le bouton ne fait rien. Peux-tu relire mon code et me dire ce qui manque ? »
- **Réponse retenue** : le script bootstrap.bundle.min.js manquait avant </body>, et data-bs-target doit correspondre à l'id du bloc collapse.
- **Réponse rejetée ou modifiée** : l'IA proposait navbar-expand-lg ; gardé navbar-expand-md pour être cohérent avec col-md-6 du formulaire.
- **Vérification effectuée** : F12 mode mobile, clic sur le bouton de repli ; doc Bootstrap « Navbar » et « Badges ».
- **Apprentissage** : les composants Bootstrap interactifs ont besoin du JavaScript, pas seulement du CSS.

---

## 4\. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| td à la place de nav/main |td = cellule de tableau | nav et main |connaître les balises sémantiques  |
| validateur 503|site W3C en panne | html5.validator.nu |avoir un validateur de secours  |
| tableau coupé à 360 px |4 colonnes trop larges pour l'écran | div.table-responsive |tester en mode mobile dès le début  |
---

## 5\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :  B, charte ITU
- **Démarche suivie** :  redéfinition de --bs-primary et --bs-success dans :root, puis des variables --bs-btn-* des bouton
- **Résultat** (captures dans `journal/seance-01/captures/`) :  boutons, liens et pastilles aux couleurs ITU (captures dans captures/)
- **Limites constatées** : changer --bs-primary ne suffit pas, chaque composant compilé garde sa couleur ; il faudrait recompiler Bootstrap avec Sass pour tout changer proprement

Pour le défi C (Tailwind), complétez la comparaison :

| Critère | Bootstrap | Tailwind |
| :---- | :---- | :---- |
| Nombre de classes sur la page liste |  |  |
| Lisibilité du HTML |  |  |
| Rapidité pour obtenir un premier résultat |  |  |
| Liberté de personnalisation |  |  |

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Quatre balises sémantiques de structure et leur rôle**
- header : en-tête. nav : menu. main : contenu principal. footer : pied de page.

**2\. Pourquoi associer `label` et champ avec `for` et `id` ?**
- Cliquer sur le texte met le curseur dans le champ, et les lecteurs d'écran lisent le bon nom.

**3\. Effet de `col-md-6` à 500 px, puis à 900 px**
- 500 px : pleine largeur (12 colonnes). 900 px : moitié de la largeur.

**4\. Différence entre `container` et `container-fluid`**
- container : largeur limitée et centrée. container-fluid : toute la largeur de l'écran.

**5\. Priorité entre `style.css` et Bootstrap pour une même propriété**
- style.css, car il est chargé après Bootstrap (à force égale, la dernière règle gagne).

**6\. Intérêt et coût d'un framework CSS**
- Intérêt : on va vite, c'est propre et responsive. Coût : fichier lourd, sites qui se ressemblent, des classes à apprendre.

---

## 7\. Bilan

- **Une notion maintenant claire** : la grille Bootstrap (col-md-6) et le seuil md
- **Une notion encore floue** : les variables CSS de Bootstrap pour les composants
- **Une ligne de code que je ne saurais pas expliquer** : aucune
- **Part du travail assistée par l'IA** : 60 %
- **Question à poser en début de séance 2** : quand faut-il écrire son propre CSS plutôt qu'utiliser une classe Bootstrap ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | ☐ | ☐ | ✅ | ☐ |
| Formulaire HTML | ☐ | ☐ | ✅ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ✅ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ✅ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ✅ | ☐ |

---

## 8\. Liste de contrôle avant rendu

- [✅] Pages validées sans erreur  
- [✅] Numéro ETU renseigné en tête de journal  
- [✅] Journal placé dans `journal/seance-01/` du dépôt public  
- [✅] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [✅] Sources placées dans `seance-01/`, commits poussés  
- [✅] Tag `seance-01` créé et poussé
