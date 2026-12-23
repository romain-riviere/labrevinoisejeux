# La Brévinoise — thème WordPress

Thème du site de **La Brévinoise Jeux**, section d'édition de jeux de société de l'association culturelle La Brévinoise (Saint-Brévin-les-Pins).

Il couvre les festivals (leurs affiches), les jeux de société, les escape box et accessoires, les bandes dessinées, les adhérents, la page Contact et le jeu en ligne « Gare au Chacal ». Tout se modifie depuis l'administration WordPress.

- **Pour les personnes qui gèrent le site** (ajouter un jeu, changer un texte…) : voir [`brevinoise/README.md`](brevinoise/README.md) (inclus dans le zip du thème).
- **Ce document** s'adresse à qui modifie le code du thème et publie de nouvelles versions.

## Sommaire

1. [Organisation du dépôt](#1-organisation-du-dépôt)
2. [Prérequis](#2-prérequis)
3. [Modifier le thème](#3-modifier-le-thème)
4. [Ne jamais casser le site en production](#4-ne-jamais-casser-le-site-en-production)
5. [Tester](#5-tester)
6. [Publier une nouvelle version](#6-publier-une-nouvelle-version)
7. [Réglage du site en production (une seule fois)](#7-réglage-du-site-en-production-une-seule-fois)
8. [Architecture du thème](#8-architecture-du-thème)
9. [Historique](#9-historique)

---

## 1. Organisation du dépôt

```
brevinoise/          le thème WordPress (c'est ce dossier qui est zippé et installé)
scripts/             vérifications, tests et publication (voir sections 5 et 6)
  lib/               outils utilisés par les scripts
  docker/            WordPress jetable pour les tests
Makefile             raccourcis : make lint, make test, make build…
.github/workflows/   publication automatique sur GitHub Releases à la création d'un tag (voir section 6)
dist/                fichiers construits (ignoré par Git)
.wp-test/            fichiers du dernier test WordPress (ignoré par Git)
```

Chaque version publiée porte un tag Git : `v1.0.0`, `v1.1.0`… La version en production au moment de la mise en place de ce dépôt est **1.1.3**.

## 2. Prérequis

PHP et WordPress tournent dans **Docker** : il n'y a rien d'autre à installer pour eux. Les scripts sont écrits en bash : ils fonctionnent tels quels sur macOS et Linux, et sous Windows dans **WSL 2** (Ubuntu).

| Outil                                         | Pour quoi                                                                     |
| --------------------------------------------- | ----------------------------------------------------------------------------- |
| Git                                           | historique                                                                    |
| **Docker Desktop**                            | PHP et WordPress pour les tests                                               |
| `make`, `jq`, `zip`, `unzip`, `rsync`, `perl` | scripts                                                                       |
| Node.js                                       | vérification JavaScript (facultatif : Docker prend le relais s'il est absent) |

Docker Desktop doit être **démarré** avant `make lint`, `make test` ou `make site`. La publication, elle, se fait sur GitHub (section 6) : ni Docker ni GitHub CLI ne sont nécessaires pour publier.

### macOS

1. Installer [Homebrew](https://brew.sh) s'il est absent.
2. Installer [Docker Desktop pour Mac](https://www.docker.com/products/docker-desktop/), le lancer.
3. Dans un terminal :

   ```sh
   xcode-select --install          # git, make, zip, perl (si absents)
   brew install jq rsync
   git clone https://github.com/romain-riviere/labrevinoisejeux.git
   cd labrevinoisejeux
   ```

### Windows 10 / 11

Tout se fait **dans WSL 2** (un Ubuntu intégré à Windows). Les commandes `make` ne fonctionnent ni dans PowerShell ni dans Git Bash.

1. **Installer WSL 2 et Ubuntu.** Ouvrir PowerShell **en administrateur** :

   ```powershell
   wsl --install -d Ubuntu
   ```

   Redémarrer Windows. Au premier lancement d'**Ubuntu** (menu Démarrer), choisir un nom d'utilisateur et un mot de passe Linux.

2. **Installer [Docker Desktop pour Windows](https://www.docker.com/products/docker-desktop/)**, puis :
   - _Settings › General_ : cocher **Use the WSL 2 based engine** ;
   - _Settings › Resources › WSL integration_ : activer **Ubuntu** ;
   - _Apply & restart_.

   Vérifier dans le terminal Ubuntu : `docker info` doit répondre sans erreur.

3. **Installer les outils**, dans le terminal Ubuntu :

   ```sh
   sudo apt update
   sudo apt install -y git make jq zip unzip rsync perl curl
   ```

4. **Configurer Git et cloner le dépôt dans le dossier Linux** (`~`), pas dans `C:\` ni `/mnt/c/…` :

   ```sh
   git config --global user.name "Prénom Nom"
   git config --global user.email "adresse@exemple.fr"
   git config --global core.autocrlf input
   cd ~
   git clone https://github.com/romain-riviere/labrevinoisejeux.git
   cd labrevinoisejeux
   make lint
   ```

#### Remarques pour Windows

- **Le dépôt doit être dans `~` (Linux).** Sous `/mnt/c/…`, Docker et les scripts sont très lents et les droits d'exécution des scripts se perdent.
- **Éditer les fichiers** : avec [VS Code](https://code.visualstudio.com/) et l'extension _WSL_, taper `code .` dans le dossier du dépôt. Les fichiers restent accessibles depuis l'explorateur Windows à l'adresse `\\wsl$\Ubuntu\home\<utilisateur>\labrevinoisejeux`.
- **Fins de ligne** : le dépôt impose des fins de ligne Unix (fichier `.gitattributes`). Ne pas cloner le dépôt avec Git pour Windows, sinon les scripts échouent avec `$'\r': command not found`. Si cela arrive, recloner depuis Ubuntu.
- **Site de test** : `make site` est ouvert depuis le navigateur Windows à l'adresse <http://localhost:8083>, sans réglage particulier.
- **Zip à téléverser** : `dist/brevinoise.zip` se trouve dans `\\wsl$\Ubuntu\home\<utilisateur>\labrevinoisejeux\dist\`. Taper `explorer.exe dist` pour ouvrir ce dossier.

## 3. Modifier le thème

Le code se modifie directement dans `brevinoise/`. Le code, les commentaires et les textes de l'administration sont **en français**.

Cycle habituel :

```sh
git pull
# … modifier brevinoise/ …
make site          # WordPress local avec le thème modifié : http://localhost:8083 (admin / admin)
make lint          # vérifications rapides
git commit -am "Fiches : …"
```

`make site` installe la version en production, importe la démo, applique vos modifications et laisse le site ouvert pour cliquer partout. Arrêter ensuite avec la commande affichée.

Où intervenir selon le besoin :

| Je veux…                                                         | Fichier(s)                                                                     |
| ---------------------------------------------------------------- | ------------------------------------------------------------------------------ |
| ajouter un champ à une fiche (jeu, BD, festival…)                | `inc/core/defaults.php` → `brev_types()`, champ `fields`                       |
| ajouter un texte réglable dans Personnaliser                     | `inc/core/defaults.php` → `brev_defaults()` **et** `inc/admin/customizer.php`  |
| changer l'affichage d'une carte ou d'une fenêtre d'infos         | `inc/content/template-tags.php`                                                |
| changer la page d'accueil, une page de liste, une fiche          | `front-page.php`, `archive.php`, `single-fiche.php`                            |
| changer les styles                                               | `style.css` (couleurs : variables `--primary`, `--dark`, `--accent`, `--soft`) |
| comportement côté navigateur (menu, filtres, carrousel, onglets) | `assets/js/theme.js`                                                           |
| le jeu Gare au Chacal                                            | `jeux/gare-au-chacal/game.html`, réglages dans `inc/features/game.php`         |

Pensez à mettre à jour `brevinoise/README.md` si la manière de gérer le site change pour les administrateurs.

## 4. Ne jamais casser le site en production

Mettre à jour le thème **remplace uniquement le dossier `brevinoise/`** sur le serveur. Les articles, images, menus et réglages sont dans la base de données WordPress et restent en place.

Ces données sont rattachées au thème **par des noms**. Si un nom change dans le code, les données correspondantes deviennent invisibles : elles sont toujours en base, mais le thème ne les lit plus. Pire, elles sont effacées au prochain enregistrement de la fiche.

### Noms à ne jamais renommer ni supprimer

| Nom                                                                                                      | Ce qui y est rattaché                                     |
| -------------------------------------------------------------------------------------------------------- | --------------------------------------------------------- |
| dossier `brevinoise` (nom du thème)                                                                      | tous les réglages Personnaliser (`theme_mods_brevinoise`) |
| types `brev_festival`, `brev_jeu`, `brev_escape`, `brev_bd`, `brev_adherent`, `brev_vente`, `brev_newsletter` | toutes les fiches                                         |
| adresses `festivals`, `jeux`, `escape-box`, `bandes-dessinees`, `adherents`                              | liens, menus, référencement                               |
| champs `_brev_*` (`tags`, `link`, `video`, `gallery`, `play`, `games`, `date`, `place`, `role`, `kind`…) | contenu des fiches                                        |
| réglages `brev_*` de `brev_defaults()`                                                                   | textes et couleurs saisis dans Personnaliser              |
| options `brev_gac`, `brev_update_url`, `brev_demo_done`, `brev_rewrite_version`                          | jeu en ligne, mise à jour automatique                     |
| bots `skinner`, `nico`, `tan`, `tipim` et cartes `b0`…`back` du jeu                                      | avatars et images choisis par l'admin                     |
| emplacement de menu `primary`                                                                            | menu principal                                            |
| modèles `template-contact.php`, `template-ou-trouver.php`                                                | pages Contact et « Où trouver nos jeux »                  |
| adresse `/jouer/gare-au-chacal/`                                                                         | liens « Tester le jeu »                                   |
| repères `<script src="../../assets/data.js"></script>`, `../../index.html#jeux` et `<link rel="stylesheet" href="fonts/fonts.css">` dans `game.html` | injection des réglages du jeu par WordPress               |

### Ce qui est permis

- **Ajouter** un champ, un réglage, un type de contenu, une page : sans risque.
- **Changer un libellé** affiché (le 1er élément de `array( 'Étiquettes', 'text', … )`) : sans risque, seule la clé compte.
- **Ne plus utiliser** un champ : le laisser déclaré, simplement ne plus l'afficher.
- **Renommer malgré tout** : garder l'ancien nom et prévoir une migration des données. C'est rare, à éviter.

Ces règles sont vérifiées automatiquement par `make compat` et `make test` (voir ci-dessous) : la publication est refusée si l'une d'elles n'est pas respectée.

### Le numéro de version

Il est dans l'en-tête de `brevinoise/style.css` (ligne `Version:`) et **doit augmenter à chaque publication**. Il sert à trois choses :

- les navigateurs rechargent CSS et JS (sinon les visiteurs gardent l'ancien style en cache) ;
- WordPress recalcule les adresses (nécessaire si un type de contenu ou une adresse est ajouté) ;
- la mise à jour automatique n'est proposée que si la version publiée est supérieure à celle installée.

```sh
make patch    # 1.1.3 → 1.1.4 : correction, retouche d'affichage
make minor    # 1.1.3 → 1.2.0 : nouvelle fonction, nouveau champ, nouvelle page
make major    # 1.1.3 → 2.0.0 : refonte (toujours compatible avec les contenus existants)
```

`make patch|minor|major` met à jour `style.css` et le titre de `brevinoise/README.md`.

## 5. Tester

| Commande        | Durée             | Vérifie                                                                                                                                                      |
| --------------- | ----------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `make lint`     | quelques secondes | syntaxe PHP 7.4 et 8.3, JavaScript (y compris le jeu), en-tête du thème, version dans le titre de `brevinoise/README.md`, repères du jeu, fichiers parasites |
| `make compat`   | quelques secondes | aucun nom de la section 4 retiré depuis la dernière version publiée                                                                                          |
| `make test`     | ~1 min            | répétition générale de la mise à jour (ci-dessous), sur PHP 7.4 / WordPress 6.1 puis PHP 8.3 / WordPress récent                                              |
| `make verifier` | ~1 min            | les trois                                                                                                                                                    |

### `make compat`

Lit le code du thème (sans WordPress) et liste les 121 noms qui le relient aux données : types, champs, réglages, options, menu, adresses, modèles. La commande échoue si un nom présent dans la dernière version publiée a disparu.

Pour comparer à une autre version : `scripts/compat.sh v1.1.0`.

### `make test` : la répétition générale

Le script `scripts/test-wp.sh` démarre un WordPress jetable dans Docker, puis :

1. installe **la version en production** (dernier tag Git) ;
2. remplit le site : contenu de démonstration, textes et couleurs personnalisés, réglages du jeu, fiche complétée avec étiquettes, vidéo et galerie ;
3. photographie toutes les données liées au thème ;
4. met à jour le thème **par la mise à jour automatique**, exactement comme en production (un petit serveur joue le rôle de GitHub) ;
5. compare la photographie : la moindre fiche, valeur de champ, réglage, entrée de menu ou adresse modifiée fait échouer le test ;
   puis saisit ce que la version en production ne connaît pas encore, comme le ferait un administrateur : liens des adhérents, point de vente, et des newsletters sur plusieurs mois (`scripts/lib/wp-newsletters.php` : mois calculés à partir du jour du test, images de `brevinoise/demo/img/`, festivals de la démo, dont un modifié après coup pour vérifier que la newsletter suit, et une newsletter sans mois qui ne doit pas s'afficher) ;
6. visite toutes les pages publiques (accueil, listes, fiches, jeu, contact) : réponse 200, aucune erreur PHP venant du thème, textes personnalisés toujours affichés.

Le test porte sur le dossier `brevinoise/` tel qu'il est, modifications non commitées comprises.

Options :

```sh
scripts/test-wp.sh --php 7.4              # une seule version de PHP
scripts/test-wp.sh --depuis v1.1.0        # partir d'une autre version
scripts/test-wp.sh --garder               # laisser le site ouvert après le test (admin / admin)
```

En cas d'échec, le détail des différences est dans `.wp-test/differences.txt`.

## 6. Publier une nouvelle version

Les versions sont publiées sur **GitHub Releases**. Le site en production les détecte et les propose dans **Tableau de bord › Mises à jour**, comme pour n'importe quel thème.

> ⚠️ Le dépôt GitHub doit être **public**, sinon WordPress ne peut pas télécharger le zip. Le thème est sous licence GPL : cela ne pose pas de problème. Ne jamais commiter de mot de passe ou de donnée personnelle.

### Étapes

La publication est faite par GitHub Actions (`.github/workflows/release.yml`) dès qu'un tag `vX.Y.Z` arrive sur GitHub. Rien à installer ni à lancer en local pour publier.

1. Changer la version et la faire fusionner dans `main` (directement ou par une pull request) :

   ```sh
   git pull
   make minor                     # ou patch / major
   git commit -am "Version 1.6.0 : …"
   git push
   ```

2. Créer le tag sur `main` et l'envoyer :

   ```sh
   git checkout main && git pull
   git tag v1.6.0
   git push origin v1.6.0
   ```

   Le tag peut aussi se créer sur github.com (**Releases › Draft a new release**, nouveau tag `v1.6.0` sur `main`, **Publish release**) : le workflow y joint les fichiers.

Le workflow « Publication » (onglet **Actions** du dépôt) :

1. vérifie que le tag correspond à la version de `style.css`, qu'il est sur `main` et que la version est supérieure à la précédente ;
2. lance `lint`, `compat` et le test de mise à jour depuis la version précédente, sur PHP 7.4 et 8.3 ;
3. construit `brevinoise-X.Y.Z.zip`, `brevinoise.zip` et `brevinoise-update.json` (fichiers commités uniquement) ;
4. publie la release GitHub avec ces trois fichiers, notes de version tirées des messages de commit du thème, et la marque comme dernière version.

Si une étape échoue, rien n'est publié : le site en production ne voit rien. En cas d'échec du test de mise à jour, les différences sont jointes au workflow (artefact `wp-test-php…`). Corriger, changer de nouveau la version (`make patch`), puis créer le nouveau tag. Un tag dont la publication a échoué peut être supprimé : `git push --delete origin v1.6.0 && git tag -d v1.6.0`.

Avant de taguer, `make verifier` lance les mêmes contrôles en local (avec Docker), pour ne pas découvrir un problème dans le workflow.

### Côté site

Dans les heures qui suivent, ou tout de suite via **Tableau de bord › Mises à jour › Vérifier à nouveau**, la nouvelle version apparaît. Cliquer sur « Mettre à jour ». Si les mises à jour automatiques des thèmes sont activées, WordPress l'installe seul.

Après la mise à jour : ouvrir l'accueil, une fiche de jeu et le jeu en ligne pour un contrôle visuel rapide.

### Publication manuelle (secours)

Si la mise à jour automatique n'est pas disponible :

1. `make build` (ou télécharger `brevinoise.zip` depuis la page de la release GitHub) ;
2. WordPress : **Apparence › Thèmes › Ajouter › Téléverser un thème**, choisir `dist/brevinoise.zip` ;
3. choisir **« Remplacer l'actuel par la version téléversée »**.

Le zip doit s'appeler `brevinoise.zip` et contenir un seul dossier `brevinoise/` : sinon WordPress installe un second thème au lieu de remplacer le premier, et les réglages Personnaliser semblent perdus.

### Revenir à une version précédente

Télécharger `brevinoise.zip` depuis la release précédente sur GitHub et le téléverser comme ci-dessus. Les données ne sont pas affectées, puisque les versions sont compatibles entre elles.

## 7. Réglage du site en production (une seule fois)

1. **Sauvegarde** : **Apparence › La Brévinoise : outils › Exporter les réglages**, et conserver le fichier JSON. Une sauvegarde complète du site par l'hébergeur est aussi recommandée avant la première mise à jour.
2. **Adresse de mise à jour** : dans **Apparence › La Brévinoise : outils**, champ « Adresse du fichier de mise à jour », coller :

   ```
   https://github.com/romain-riviere/labrevinoisejeux/releases/latest/download/brevinoise-update.json
   ```

   Cette adresse pointe toujours vers la dernière release : elle n'est jamais à changer.

3. _(Facultatif)_ **Apparence › Thèmes › La Brévinoise › Activer les mises à jour automatiques.**

Tant que le dépôt est privé ou qu'aucune release n'est publiée, cette adresse ne répond pas. WordPress l'ignore simplement, sans erreur.

## 8. Architecture du thème

### Plan du dossier `brevinoise/`

```
brevinoise/
├── style.css              styles du site + en-tête du thème (nom, version)
├── functions.php          constantes + chargement de inc/
├── header.php, footer.php, index.php
├── front-page.php         accueil
├── archive.php            pages de liste des cinq types
├── single-fiche.php       présentation d'un jeu, d'une BD, d'une escape box
├── template-contact.php   modèle de la page Contact
├── template-ou-trouver.php modèle de la page « Où trouver nos jeux »
├── inc/                   le code PHP, rangé par rôle
│   ├── core/              socle : defaults.php (registre central), setup.php
│   ├── content/           types de contenu (post-types.php) et affichage (template-tags.php)
│   ├── features/          fonctionnalités : contact.php, game.php
│   └── admin/             administration : customizer.php, tools.php
├── assets/
│   ├── css/               admin.css
│   ├── js/                theme.js (site), admin-gallery.js, admin-media.js (administration)
│   ├── fonts/             polices Fredoka et Nunito (fonts.css, .woff2, licences OFL) : rien n'est chargé depuis Google
│   └── img/               logo et image d'accueil par défaut
├── jeux/gare-au-chacal/   le jeu en ligne (game.html ; fonts/ : Baloo 2 et Patrick Hand, Nunito reprise de assets/fonts/)
└── demo/img/              images du contenu de démonstration
```

Les gabarits WordPress (`front-page.php`, `archive.php`, `single-fiche.php`, `template-contact.php`, `header.php`…) restent à la racine du thème : WordPress les cherche à cet endroit, et le nom `template-contact.php` est enregistré en base pour la page Contact. Tout le reste est rangé par rôle.

`functions.php` définit trois constantes et charge les fichiers de `inc/` dans l'ordre (`core/defaults.php` d'abord) :

- `BREV_VERSION` : lue dans l'en-tête de `style.css` ;
- `BREV_DIR` : chemin du thème ;
- `BREV_URI` : adresse du thème.

Toutes les fonctions du thème commencent par `brev_`.

### `inc/core/defaults.php` : le registre central

Presque tout le thème est piloté par trois listes :

- **`brev_defaults()`** : chaque réglage de Personnaliser avec sa valeur par défaut. Ils se lisent avec `brev_mod( 'cle' )`, qui appelle `get_theme_mod( 'brev_cle' )`.
- **`brev_types()`** : les sept types de contenu (`festival`, `jeu`, `escape`, `bd`, `adherent`, et deux types non publics, sans archive ni page propre : `vente` pour les points de vente, affiché par le modèle « Où trouver nos jeux », et `newsletter` pour la newsletter mensuelle de l'accueil, menu « Newsletters »). Chacun donne son type WordPress `brev_*`, son adresse, ses libellés et ses champs `nom => [libellé, type, aide]`. À partir de cette liste sont générés automatiquement :
  - l'enregistrement des types et des champs (`_brev_<nom>`) ;
  - le formulaire « Informations » sous chaque fiche, et son enregistrement ;
  - les colonnes de la liste dans l'administration ;
  - l'import de démonstration.

  Un 4ᵉ élément `'retired'` retire un ancien champ du formulaire : sa valeur reste en base, jamais modifiée ni effacée, et rappelée dans la fiche si elle est remplie (c'est le cas du texte « Date et horaires » des festivals, remplacé en 1.6.0 par Début et Fin, et encore affiché tant que Début est vide).
  Types de champs disponibles : `text`, `url`, `games`, `gallery`, `play`, `kind`, `salekind` (sorte de point de vente, clés de `brev_sale_kinds()`), `date` (champ date du navigateur, enregistré en `AAAA-MM-JJ` par `brev_clean_date()`), `datetime` (date et heure facultative, enregistrées en `AAAA-MM-JJ` ou `AAAA-MM-JJ HH:MM` par `brev_clean_datetime()` : Début et Fin des festivals, mis en forme par `brev_festival_when()`), `month` (liste de mois, enregistré en `AAAA-MM` par `brev_clean_month()` : mois d'une newsletter), `events` (liste d'événements d'une newsletter, enregistrée en tableau par `brev_clean_events()` : événements personnalisés `title`/`image`/`date`/`place`, ou festivals référencés par leur identifiant et lus à chaque affichage par `brev_newsletter_events()`). Un nouveau type demande de compléter l'affichage et l'enregistrement dans `inc/content/post-types.php`.

- **`brev_nav_games()`** : les jeux jouables dans le navigateur, fournis dans `jeux/`.

### Autres fichiers de `inc/`

| Fichier                     | Rôle                                                                                                                                                                                                                 |
| --------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `core/setup.php`            | fonctions WordPress du thème, styles et scripts, couleurs Personnaliser injectées en variables CSS, ordre d'affichage (champ « Ordre » puis plus récent), recalcul des adresses à chaque changement de version, menu |
| `content/post-types.php`    | types de contenu, formulaire « Informations », enregistrement des champs, éditeur classique forcé                                                                                                                    |
| `admin/customizer.php`      | panneau « La Brévinoise » de Personnaliser ; chaque clé doit exister dans `brev_defaults()` (vérifié par `make lint`)                                                                                                |
| `content/template-tags.php` | fonctions d'affichage : cartes, fenêtres d'infos, en-têtes de page, galerie, lecteur vidéo ; renvoie les fiches jeu / escape / BD vers `single-fiche.php`                                                            |
| `features/contact.php`      | envoi du formulaire de contact par e-mail (jeton de sécurité, champ piège anti-robots `site_web`)                                                                                                                    |
| `features/game.php`         | page d'administration « Gare au Chacal » (option `brev_gac`) et affichage public du jeu                                                                                                                              |
| `admin/tools.php`           | page « La Brévinoise : outils » : import de démo, export / import des réglages, adresse et vérification des mises à jour                                                                                             |

### Le jeu en ligne Gare au Chacal

`jeux/gare-au-chacal/game.html` est un fichier HTML autonome. Quand un visiteur ouvre `/jouer/gare-au-chacal/` :

1. une règle d'adresse (`inc/features/game.php`) intercepte la page ;
2. le thème lit `game.html` et remplace `<script src="../../assets/data.js"></script>` par les réglages de l'administration (`window.BREV_GAME_CFG`) ;
3. il remplace aussi `../../index.html#jeux` par l'adresse de la page des jeux, et `<link rel="stylesheet" href="fonts/fonts.css">` par l'adresse complète des polices du jeu (le chemin relatif ne fonctionne pas depuis `/jouer/…/`).

Ouvert directement dans un navigateur (hors WordPress), le jeu utilise ses réglages par défaut intégrés et le stockage du navigateur.

### Mise à jour automatique

`brev_check_update()` (`inc/admin/tools.php`) s'accroche à la vérification des mises à jour de WordPress. Elle lit le JSON dont l'adresse est enregistrée dans l'option `brev_update_url` :

```json
{
  "version": "1.2.0",
  "package": "https://…/brevinoise-1.2.0.zip",
  "url": "https://…"
}
```

Si `version` est supérieure à la version installée, WordPress propose la mise à jour et télécharge `package`. Ce fichier est produit par `scripts/build.sh` et joint à chaque release par le workflow de publication.

### Gabarits et ressources

| Fichier                                        | Rôle                                                                                                                                                               |
| ---------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `front-page.php`                               | accueil (encadré principal avec la newsletter, festivals, jeux, escape box, BD)                                                                                                       |
| `archive.php`                                  | pages de liste des cinq types                                                                                                                                      |
| `single-fiche.php`                             | page de présentation d'un jeu, d'une BD ou d'une escape box : image, étiquettes, boutons, carrousel, onglet vidéo                                                  |
| `template-contact.php`                         | modèle de page « Contact »                                                                                                                                         |
| `template-ou-trouver.php`                      | modèle de page « Où trouver nos jeux » : bloc boutique en ligne (SumUp) puis points de vente groupés par type (distributeurs, physiques, en ligne)                 |
| `header.php`, `footer.php`, `index.php`        | en-tête, pied de page, gabarit de secours                                                                                                                          |
| `assets/js/theme.js`                           | JavaScript sans dépendance : menu mobile, recherche et filtres, fenêtres d'infos (contenu dans des `<template id="pop-…">`), carrousels `[data-carousel]`, onglets, newsletters du mois `[data-nl]` |
| `assets/js/admin-*.js`, `assets/css/admin.css` | sélecteur d'images du jeu, galerie des fiches                                                                                                                      |
| `demo/img/`                                    | images du contenu de démonstration                                                                                                                                 |

## 9. Historique

Depuis `v1.3.0`, le détail de chaque version est sur la page [Releases](https://github.com/romain-riviere/labrevinoisejeux/releases), avec des notes tirées des messages de commit. Le tableau ci-dessous couvre les versions jusqu'à `v1.3.0`, de la plus récente à la plus ancienne. Les premières versions ont été livrées sous forme de zips ; elles sont reprises comme commits, à la date de chaque zip.

| Tag      | Changement                                                                                                                                                                                                                                      |
| -------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `v1.3.0` | adhérents : portrait cliquable vers sa page, champs « Libellé du lien » et « Lien » (bouton vers un site externe), liste des jeux et projets sur la page ; fenêtre d'infos légèrement agrandie ; texte de l'accueil réduit sur mobile           |
| `v1.2.1` | accueil : titre centré au-dessus, image à droite avec bandeau de texte réglable (`hero_art_label`) ; code de `inc/` rangé en sous-dossiers (`core/`, `content/`, `features/`, `admin/`) et `assets/` en `css/` et `js/` ; `style.css` reformaté |
| `v1.2.0` | accueil : colonnes texte/image 7/3, image affichée entière ; boutons boutique en jaune (comme « Tester le jeu ») ; `LISEZMOI.txt` remplacé par `README.md` dans le thème                                                                        |
| `v1.1.3` | étiquettes et boutons sous l'image (version en production à la mise en place du dépôt)                                                                                                                                                          |
| `v1.1.2` | hauteur fixe du carrousel, images sans déformation                                                                                                                                                                                              |
| `v1.1.1` | carrousel dans la colonne de droite                                                                                                                                                                                                             |
| `v1.1.0` | pages de présentation des jeux, BD et escape box, galerie d'images                                                                                                                                                                              |
| —        | champ et bouton « Lien vidéo » (version restée 1.0.0)                                                                                                                                                                                           |
| —        | encart « Escape Box & accessoires » sur l'accueil (version restée 1.0.0)                                                                                                                                                                        |
| `v1.0.0` | premier thème WordPress                                                                                                                                                                                                                         |
| —        | maquette statique d'origine (retirée du dépôt ensuite, récupérable dans l'historique Git)                                                                                                                                                       |

Voir `git log` pour le détail. Les tags `vX.Y.Z` sont la référence : le dernier est la version en production.
