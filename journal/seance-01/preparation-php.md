# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | 3204 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 (build 26300) |
| **Méthode d'installation** | Archive officielle (option A), x64 Non Thread Safe |
| **Durée de l'installation** | À COMPLÉTER |

## Résultats des tests

**Test 1, `php -v` :**

```
PHP 8.6.1 (cli) (built: Dec 15 2026 21:34:17) (NTS Visual C++ 2026 x64)
```

**Test 2, extensions :**

```
mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```
PHP 8.6.1 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) : Oui

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| 'Select-String' is not recognized as an internal or external command | Commande PowerShell lancée dans l'Invite de commandes | Relancée dans PowerShell |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
