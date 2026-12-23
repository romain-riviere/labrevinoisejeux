# Thème WordPress « La Brévinoise » — version 1.6.0

Guide pour les personnes qui gèrent le site. Pour modifier le code du thème ou publier une version, voir le [README du dépôt](https://github.com/romain-riviere/labrevinoisejeux#readme).

## Installation (5 minutes)

1. Dans WordPress : **Apparence › Thèmes › Ajouter › Téléverser un thème**.
2. Choisir le fichier `brevinoise.zip` (ne pas le décompresser), puis **Installer** et **Activer**.
3. **Apparence › La Brévinoise : outils › « Importer le contenu de démonstration »**.
   Cela crée les jeux, BD, Escape Box, affiches de festivals, événements de la newsletter, adhérents, la page Contact et le menu, avec leurs images. On peut ensuite tout modifier ou supprimer.
4. **Réglages › Permaliens** : vérifier que « Titre de la publication » est choisi (adresses du type `/jeux/`, `/festivals/`, `/jouer/gare-au-chacal/`).

## Où modifier quoi

Uniquement une fois connecté en administrateur.

| Je veux modifier… | Où |
|---|---|
| Festivals (affiches), Jeux de société, Escape Box & accessoires, Bandes dessinées, Adhérents | Menus du même nom à gauche. Titre, description, image (à droite), liens, jeux associés, « Ordre » (0 = en premier). À ordre égal, les fiches les plus récentes passent en premier. |
| Événements de la newsletter (accueil) | Menu **« Newsletters »** : un élément par événement, avec son titre, son **image de fond** (à droite), sa **Date** (et sa date de fin s'il dure plusieurs jours) ou seulement son mois, son lieu et un lien facultatif. Voir « Newsletter de l'accueil » ci-dessous. |
| Distributeurs et points de vente (physiques ou en ligne) de la page « Où trouver nos jeux » | Menu **« Points de vente »** : un élément par distributeur ou boutique. Choisir son **Type** (distributeur, physique, en ligne), la ville, l'adresse et le site web. Le champ « Ordre » règle l'ordre dans chaque section. |
| Couleurs, taille du logo, lien de la boutique, textes des boutons, de l'accueil, des pages, du contact et du pied de page | **Apparence › Personnaliser › La Brévinoise** |
| Logo | **Apparence › Personnaliser › Identité du site** |
| Onglets du menu | **Apparence › Menus** |
| Jeu en ligne Gare au Chacal : lien boutique de fin de partie, messages, bots, avatars, images des cartes, table, vitesse | Menu **« Gare au Chacal »**. Les visiteurs ne peuvent rien personnaliser dans le jeu. |
| Bouton « Tester le jeu » sur une fiche | Champ « Jeu en ligne associé » de la fiche |

### Page de présentation

Un clic sur l'image ou le titre d'un jeu, d'une BD, d'une escape box ou d'un accessoire ouvre sa page de présentation. On y trouve l'image, la description, les étiquettes, le bouton boutique, le carrousel et l'onglet Vidéo.

- Le carrousel se remplit avec le champ « Galerie d'images » de la fiche.
- La vidéo vient du champ « Lien vidéo ».

### Newsletter de l'accueil

La colonne de droite de l'accueil présente les prochains événements, un par carte : plus besoin de refaire une image chaque mois.

Chaque carte montre l'**image de fond** de l'événement, avec par-dessus :
- une **pastille calendrier** (jour et mois) en haut à gauche, si le jour est connu ;
- un **bandeau rouge avec le lieu** en bas, si le champ « Lieu » est rempli.

Le titre ne s'affiche pas sur l'image (il est lu par les lecteurs d'écran) : l'image elle-même doit présenter l'événement. Sans image, le titre s'affiche sur fond bleu. Si le champ « Lien » est rempli, un clic sur la carte ouvre cette adresse.

- Chaque événement se crée dans le menu **« Newsletters »**.
- Si le jour n'est pas encore connu, laisser **Date** vide et choisir **« Ou seulement le mois »** : la carte s'affiche sans pastille calendrier, jusqu'à la fin du mois. Sans date ni mois, l'événement n'apparaît pas.
- Au départ, la newsletter montre les événements des 31 prochains jours, 5 au maximum (au moins le prochain, même s'il est plus loin). Les boutons **‹ ›** font défiler la liste d'un événement à la fois ; sur téléphone, on peut aussi glisser vers la gauche ou la droite.
- Un événement disparaît tout seul le lendemain de son dernier jour : rien à supprimer.
- Le titre au-dessus (« Nos prochains rendez-vous »), le nombre de jours et le nombre maximum d'événements se règlent dans **Personnaliser › La Brévinoise › Page d'accueil**.
- S'il n'y a aucun événement à venir, l'ancienne image de droite s'affiche à la place.

### Page « Où trouver nos jeux »

Le bouton « Voir dans la boutique » des jeux, BD, escape box et accessoires mène à cette page, sauf si le champ « Lien vers la boutique » de la fiche est rempli : il mène alors directement à cette adresse, dans un nouvel onglet. Elle présente la boutique en ligne SumUp, puis les distributeurs et points de vente. Le bouton **Boutique** du menu mène aussi à cette page, dans le même onglet ; la boutique en ligne SumUp s'ouvre depuis le bouton de cette page.

- La page `/ou-trouver-nos-jeux/` utilise automatiquement ce modèle. Pour une autre page, choisir le modèle « Où trouver nos jeux » dans ses attributs.
- Le texte d'introduction et le bloc boutique se règlent dans **Personnaliser › La Brévinoise › Boutique & boutons**.
- Le champ « Lien vers la boutique » d'une fiche (par exemple la page du jeu sur la boutique SumUp) remplace cette page pour son bouton boutique.

## Formulaire de contact

Les messages sont envoyés à l'adresse indiquée dans **Personnaliser › La Brévinoise › Contact & pied de page**. Si ce champ est vide, ils partent vers l'e-mail de l'administrateur.

Si les e-mails n'arrivent pas, installer une extension d'envoi SMTP (par exemple « WP Mail SMTP »).

## Mises à jour

Les contenus et les réglages sont stockés dans WordPress, pas dans le thème : une mise à jour ne les efface pas.

- **Automatique** : renseigner une seule fois l'adresse de mise à jour dans **Apparence › La Brévinoise : outils**. Les nouvelles versions apparaissent alors dans **Tableau de bord › Mises à jour**.
- **À la main** : **Apparence › Thèmes › Ajouter › Téléverser**, choisir le nouveau `brevinoise.zip`, puis « Remplacer l'actuel par la version téléversée ».

La page **Apparence › La Brévinoise : outils** permet aussi d'exporter et d'importer les réglages. Faire un export avant chaque mise à jour, par précaution.

## Organisation des fichiers

| Fichier | Rôle |
|---|---|
| `style.css` | styles du site (et en-tête du thème) |
| `functions.php` | chargement des fonctions (dossier `inc/`) |
| `inc/` | le code, rangé par rôle : `core/` (socle), `content/` (types de contenu, affichage), `features/` (contact, jeu), `admin/` (Personnaliser, outils et mises à jour) |
| `assets/` | scripts (`js/`), styles de l'administration (`css/`), polices du site (`fonts/`, aucune connexion à Google) et images du thème (`img/`) |
| `front-page.php` | page d'accueil |
| `archive.php` | pages Festivals, Jeux, Escape Box, BD, Adhérents |
| `single-fiche.php` | page de présentation d'un jeu, d'une BD ou d'une escape box |
| `template-contact.php` | modèle de la page Contact |
| `template-ou-trouver.php` | modèle de la page « Où trouver nos jeux » |
| `jeux/gare-au-chacal/` | le jeu en ligne |
| `demo/img/` | images du contenu de démonstration |
