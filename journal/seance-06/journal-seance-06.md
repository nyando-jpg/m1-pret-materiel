# Journal de la séance 6 : Docker

| | |
|---|---|
| **Numéro ETU** | 3204 |
| **Nom et prénom** |  Ratovonjoely Ny Ando Irintsoa|
| **Date** | 30/12/2026 |
| **Durée réelle** |4:30 |
| **Dépôt public** | https://github.com/nyando-jpg/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-06/journal-seance-06.md` |
| **Dernier commit** |14:40 |
| **Système et version de Docker** | Windows, docker 27.5.1 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ✅ | ☐ |
| Lire un `Dockerfile` | ☐ | ✅ | ☐ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ✅ | ☐ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ✅ | ☐ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ✅ | ☐ | ☐ |

Notez le résultat de `docker --version` et de `docker run hello-world`, ou le message d'erreur exact en cas d'échec.

docker --version : Docker version 27.5.1, build 9f9e405
docker run hello-world : « Hello from Docker! This message shows that your installation appears to be working correctly. »

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 12:00 | 1 | premiers conteneurs lancés, tests de l'application lancés dans un conteneur PHP 8.3 | sans le dossier vendor, les tests s'arrêtent : vendor/autoload.php introuvable | composer install lancé dans le conteneur composer:2 avant les tests |
| 12:40 | 2 | Dockerfile complété, .dockerignore créé, image pret-materiel construite et lancée sur le port 8080 | dans le conteneur, la page 404 s'affiche mais avec le code 200 | http_response_code($code) ajouté dans erreur(), dans app/helpers.php |
| 13:00 | 3 | docker-compose.yml écrit, config.php lit DB_FILE dans l'environnement | sans valeur par défaut, l'application ne trouve plus la base hors de Docker (test fait par l'IA) | ?: ajouté après getenv('DB_FILE'), avec le chemin de la séance 5 |
| 13:30 | 4 | expérience A : prêt créé avec le volume, après down -v, puis sans volume | si on commente seulement le volume en bas du fichier, Compose refuse de démarrer (test fait par l'IA) | commenter les 4 lignes, puis les rétablir |
| 14:00 | 5 | expérience B : image construite plusieurs fois, couches et taille observées | docker history -t pret-materiel affiche une erreur | commande lancée sans -t : docker history pret-materiel |
| 14:35 | 6 | défi B : healthcheck ajouté dans docker-compose.yml | sans l'option -f, curl ne signale pas une page en erreur 500 (test fait par l'IA) | curl -f utilisé dans le healthcheck |

### Questions posées par le TP

| Commande | Sortie | Interprétation |
|---|---|---|
| docker run --rm hello-world | Hello from Docker! | Docker fonctionne : il crée un conteneur, affiche le message, puis supprime le conteneur |
| docker run --rm php:8.3-cli php -v | PHP 8.3 | la version de PHP est celle de l'image, pas celle de mon ordinateur (8.2.12) |
| docker run --rm php:8.3-cli php -m | liste des extensions, avec pdo_sqlite | l'image contient déjà l'extension utile pour SQLite |
| docker images | voir captures/partie-1-commandes.png | les images téléchargées restent sur mon ordinateur |
| docker ps -a | voir captures/partie-1-commandes.png | les conteneurs lancés avec --rm ne sont plus dans la liste |
| composer:2 install | flightphp/core installé | Composer tourne dans le conteneur et écrit vendor dans mon dossier |
| php tests/modeles.php dans le conteneur | 17 réussies sur 17 | l'application marche aussi avec PHP 8.3 |

**Partie 1 : que signifie l'option `--rm` ? Que fait l'option `-v` ? Pourquoi la version de PHP du conteneur peut-elle différer de celle de votre machine sans que cela pose problème ?**

> Réponse : --rm supprime le conteneur dès qu'il s'arrête. -v relie un dossier de mon ordinateur à un dossier du conteneur : ici, mon projet est visible dans /app. Le conteneur a son propre PHP (8.3), isolé de celui de mon ordinateur (8.2.12). Les deux ne se mélangent pas, et le code fonctionne avec les deux versions.

| Ligne de docker/apache.conf | Explication |
|---|---|
| Directory /var/www/html/public | les règles s'appliquent au dossier public |
| AllowOverride None | Apache ne lit pas les fichiers .htaccess |
| Require all granted | tout le monde peut accéder au dossier |
| FallbackResource /index.php | si le fichier demandé n'existe pas, index.php répond |
| /Directory | fin des règles |

| Ligne de docker/entrypoint.sh | Explication |
|---|---|
| #!/bin/sh | le script est lancé avec sh |
| set -e | le script s'arrête à la première erreur |
| cd /var/www/html | va dans le dossier de l'application |
| if [ ! -f "${DB_FILE:-data/pret.sqlite}" ]; then | si le fichier de la base n'existe pas |
| echo "Première exécution : création de la base" | écrit un message dans les logs |
| runuser -u www-data -- php init.php | crée la base avec l'utilisateur d'Apache, pour qu'il puisse y écrire |
| fi | fin de la condition |
| exec "$@" | lance la commande de CMD (Apache) à la place du script |

**Partie 2 : pourquoi copier `composer.json` et `composer.lock` avant le reste du code ? Que se passe-t-il à la deuxième construction sans modification ? Pourquoi Apache sert-il `public/` et pas la racine du projet ?**

> Réponse : les dépendances changent rarement. Si je copie d'abord composer.json et composer.lock, Docker garde la couche de composer install quand je modifie seulement le code. À la deuxième construction sans modification, toutes les couches viennent du cache (CACHED) et c'est presque immédiat. Apache sert public/ pour que les visiteurs ne puissent pas ouvrir le code, la configuration ou la base.

**Partie 3 : pourquoi la configuration vient-elle de l'environnement plutôt que du code ? Quelle différence entre `docker compose down` et `docker compose down -v` ?**

> Réponse : le même code marche partout, avec ou sans Docker : seule la variable change. On évite aussi d'écrire un mot de passe ou un chemin de ma machine dans un dépôt public. docker compose down arrête et supprime les conteneurs, mais garde le volume, donc les données. docker compose down -v supprime aussi le volume, donc les données sont perdues.

**Partie 4 : où Docker stocke-t-il le volume sur votre machine (`docker volume inspect`) ? Quelles données de votre application méritent-elles un volume ?**

> Réponse : docker volume inspect affiche /var/lib/docker/volumes/seance-06_donnees/_data. Sous Windows, ce dossier est dans la machine Linux de Docker Desktop, pas directement dans mes dossiers. La base SQLite (data/pret.sqlite) mérite un volume, car elle contient les prêts et les équipements. Le code n'en a pas besoin : il est déjà dans l'image.

**Partie 5 : que se passerait-il à chaque modification de code si `COPY composer...` et `RUN composer install` venaient après `COPY . .` ?**

> Réponse : à chaque modification de code, la couche COPY . . change, donc toutes les couches suivantes sont recalculées. composer install serait relancé à chaque fois, même si les dépendances n'ont pas changé. Chez moi, cette étape prend 6,5 secondes et demande une connexion internet.

---

## 3. Vérifications de l'application conteneurisée

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| docker compose up --build : application accessible sur http://localhost:8080 | l'application s'affiche | oui |
| Logs du premier démarrage : création de la base | « Première exécution : création de la base », puis « Base créée : 4 équipements » | oui |
| Logs d'un second démarrage : pas de recréation | le message n'apparaît plus | oui |
| Prêt créé, puis docker compose down et docker compose up : prêt présent ? | oui, le prêt est toujours là | oui |
| docker compose down -v puis docker compose up : état de la base | base recréée avec les 4 équipements du départ, le prêt a disparu | oui || Application lancée sans Docker (php -S localhost:8000 -t public) | l'application s'affiche | oui |
| php tests/modeles.php sur la machine hôte | 17 réussies sur 17 | oui |

---

## 4. Expériences A et B (parties 4 et 5)

- **Expérience A : résultat avec volume, avec `down -v`, sans volume** : résultat avec volume, avec down -v, sans volume** : avec volume, le prêt est toujours là après down. Avec down -v, le prêt a disparu et les logs affichent « Première exécution : création de la base ». Sans volume, le prêt disparaît aussi après un simple down.
- **Expérience B : durée de la 2e construction sans modification** : 1,0 seconde, toutes les couches viennent du cache (CACHED). La toute première construction avait pris 144,6 secondes.
- **Expérience B : couches recalculées après modification d'une vue, puis de `composer.json`** : couches recalculées après modification d'une vue, puis de composer.json** : après une vue, les étapes 10 à 13 (COPY . . et les suivantes), composer install reste en cache (test fait par l'IA). Après composer.json, les étapes 8 à 13, donc composer install est relancé (10,6 secondes au total).
- **Expérience B : taille de l'image et couche la plus lourde** : 546 Mo. La couche la plus lourde fait 347 Mo, c'est un apt-get de l'image php:8.3-apache. Dans mon Dockerfile, la plus lourde est l'installation de git et unzip (38,1 Mo).

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :pas d'essai seul, je ne connaissais pas l'option -v
- **Prompt envoyé** :« Dans docker run --rm -v "${PWD}:/app" -w /app, à quoi sert -v "${PWD}:/app" ? »
- **Réponse retenue (résumé)** :le conteneur ne voit pas mes fichiers. -v lui donne accès à mon dossier, sous le nom /app
- **Réponse rejetée ou modifiée, avec la raison** :test fait par l'IA : sans -v, PHP affiche « Could not open input file: tests/modeles.php ». Avec -v, les 17 tests passent.
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : un conteneur est isolé, il faut lui donner mes fichiers

### Échange n° 2

- **Partie / niveau** : partie 2 / niveau 1
- **Essai seul avant le prompt (durée, résultat)** :  pas d'essai seul, je ne connaissais pas cette syntaxe
- **Prompt envoyé** : « Dans entrypoint.sh, à quoi sert :- dans ${DB_FILE:-data/pret.sqlite} ? »
- **Réponse retenue (résumé)** : si la variable DB_FILE est vide ou absente, le script utilise data/pret.sqlite
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : test fait par l'IA : sans DB_FILE, le premier démarrage affiche « Première exécution : création de la base »
- **Apprentissage (une phrase, avec vos mots)** :  on peut donner une valeur par défaut à une variable d'environnement

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Failed opening required '/app/tests/../vendor/autoload.php' in /app/tests/modeles.php:5 (test fait par l'IA) | le dossier vendor n'est pas copié dans seance-06 | composer install lancé dans le conteneur composer:2 | installer les dépendances avant de lancer le projet |
| exec /usr/local/bin/entrypoint.sh: no such file or directory (test fait par l'IA) | fins de ligne Windows (CRLF) dans entrypoint.sh | fichier enregistré avec des fins de ligne LF | garder LF pour les scripts .sh |
| SQLSTATE[HY000]: General error: 1 no such table: equipements in app/Models/Equipement.php:20 (test fait par l'IA) | DB_FILE absente de l'environnement, donc SQLite ouvre une base vide | valeur par défaut ajoutée avec ?: dans config/config.php | toujours donner une valeur par défaut |
| service "web" refers to undefined volume donnees: invalid compose project (test fait par l'IA) | volume utilisé dans le service web, mais pas déclaré en bas de docker-compose.yml | bloc volumes remis en bas du fichier | déclarer chaque volume nommé |
| unknown shorthand flag: 't' in -t | -t existe pour docker build, pas pour docker history | docker history pret-materiel | regarder docker history --help |
| curl: (22) The requested URL returned error: 500 (test fait par l'IA) | base retirée du conteneur exprès pour tester le healthcheck | base remise en place | regarder l'état avec docker compose ps |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B, contrôle de santé
- **Démarche suivie** : j'ai ajouté un bloc healthcheck au service web, avec l'aide de l'IA. curl est déjà dans l'image, donc je n'ai rien installé. interval : un test toutes les 10 secondes. timeout : 3 secondes maximum pour répondre. retries : 3 échecs avant unhealthy. start_period : 5 secondes pour laisser Apache démarrer.
- **Résultat** (captures dans `journal/seance-06/captures/`) :  docker compose ps affiche healthy (defi-b-healthcheck.png). Sans la base, la page répond 500 et l'état devient unhealthy.
- **Limites constatées** : Docker affiche unhealthy mais ne relance pas le conteneur tout seul. Seule la page d'accueil est testée, pas les autres pages.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre une image et un conteneur**

> L'image est le modèle, en lecture seule. Le conteneur est une image en train de tourner.

**2. Rôle d'un volume et exemple de donnée à y placer**

> Un volume garde les données quand le conteneur est supprimé. Exemple : la base SQLite.

**3. Pourquoi l'ordre des instructions d'un `Dockerfile` influence-t-il la durée de construction ?**

> Quand une couche change, les suivantes sont recalculées. On met donc en premier ce qui change rarement.

**4. Pourquoi lire la configuration dans les variables d'environnement ?**

> Le même code marche partout, et on n'écrit ni mot de passe ni chemin dans le dépôt.

**5. À quoi sert un fichier `.dockerignore` ?**

> Il évite de copier des fichiers inutiles dans l'image, comme .git, vendor ou la base.

**6. Un avantage et une limite de Docker pour un projet d'étudiant**

> Avantage : l'application marche pareil sur tous les ordinateurs. Limite : c'est lourd et il faut installer Docker.

---

## 9. Bilan

- **Une notion maintenant claire** : la difference entre image , conteneur et volume
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : dockerfile ligne 4
- **Part du travail assistée par l'IA** (estimation en %) : 65
- **Trois différences imaginées entre SQLite et un serveur de base de données (pour la séance 7)** :
  1. sqlite est un simple fichier, un serveur est un programme qui doit tourner
  2. sqlite n a pqs de mot de passe
  3. un serveur gere mieux plusierus persnonnes qui ecrivent en meme temps
- **Question à poser en début de séance 7** : 

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lancer et arrêter un conteneur | ☐ | ☐ | ✅ | ☐ |
| Lire un `Dockerfile` | ☐ | ☐ | ✅ | ☐ |
| Écrire un fichier Docker Compose | ☐ | ☐ | ✅ | ☐ |
| Utiliser un volume pour conserver des données | ☐ | ☐ | ✅ | ☐ |
| Configurer une application par variables d'environnement | ☐ | ☐ | ✅ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ✅] `docker compose up --build` démarre l'application sur `http://localhost:8080`
- [ ✅] Données conservées après `docker compose down`, supprimées par `docker compose down -v`
- [ ✅] Numéro ETU renseigné en tête de journal
- [ ✅] Journal placé dans `journal/seance-06/` du dépôt public
- [ ✅] Captures dans `journal/seance-06/captures/`
- [ ✅] Sources placées dans `seance-06/`, commits poussés
- [ ✅] Tag `seance-06` créé et poussé
