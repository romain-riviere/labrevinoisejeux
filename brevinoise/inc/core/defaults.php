<?php
/**
 * Valeurs par défaut des réglages du thème (Personnaliser).
 *
 * @package Brevinoise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tous les réglages modifiables et leur valeur de départ.
 *
 * @return array
 */
function brev_defaults() {
	return array(
		'logo_size'        => 96,
		'show_name'        => true,
		'color_primary'    => '#11336a',
		'color_dark'       => '#001148',
		'color_accent'     => '#f7c31b',
		'color_soft'       => '#eef2f8',
		'shop_url'         => 'https://la-brevinoise-jeux.sumupstore.com/',
		'item_btn'         => 'Voir dans la boutique',
		'where_intro'      => 'Nos jeux se trouvent en ligne, chez nos distributeurs et dans de nombreuses boutiques en France, en Belgique et en Suisse.',
		'where_shop_title' => 'Boutique en ligne',
		'where_shop_text'  => 'Achetez nos jeux, BD et accessoires directement dans la boutique en ligne de La Brévinoise Jeux. Nous sommes une petite équipe : les délais de livraison peuvent varier.',
		'where_shop_btn'   => 'Accéder à la boutique',
		'play_btn'         => 'Tester le jeu',
		'video_btn'        => 'Voir la vidéo',
		'hero_image'       => '',
		'hero_art_label'   => 'Nos prochains rendez-vous',
		'hero_title'       => 'Des jeux drôles, rapides et fédérateurs, créés à Saint-Brevin',
		'hero_text1'       => "La Brévinoise Jeux est la section spécialisée dans l'édition de jeux de société de l'association culturelle La Brévinoise, basée à Saint-Brévin-les-Pins en Loire-Atlantique.",
		'hero_text2'       => "En partenariat avec Tipim Studio, nous développons et éditons des jeux familiaux accessibles à tous, avec une petite touche d'éducatif. Nos jeux sont développés en France, fabriqués en Europe et distribués en France, en Belgique et en Suisse.",
		'hero_btn1_label'  => 'Découvrir nos jeux',
		'hero_btn1_link'   => '',
		'hero_btn2_label'  => 'Nous contacter',
		'hero_btn2_link'   => '',
		'fest_title'       => 'Les festivals',
		'fest_text'        => 'Survolez une affiche pour voir la présentation et les jeux que nous y animons.',
		'fest_btn'         => 'Tous les festivals →',
		'jeux_title'       => 'Les jeux de société',
		'jeux_text'        => 'Nos dernières créations, à découvrir en famille ou entre amis.',
		'jeux_btn'         => 'Voir tous les jeux →',
		'escape_title'     => 'Escape Box & accessoires',
		'escape_text'      => "Prolongez l'aventure avec nos escape box et nos accessoires.",
		'escape_btn'       => 'Voir les escape box →',
		'bd_title'         => 'Les bandes dessinées',
		'bd_text'          => 'Les albums coédités par La Brévinoise Jeux.',
		'bd_btn'           => 'Voir toutes les BD →',
		'title_festival'   => 'Festivals',
		'title_jeu'        => 'Les jeux',
		'title_escape'     => 'Escape Box & accessoires',
		'title_bd'         => 'Les BD',
		'title_adherent'   => 'Les adhérents',
		'intro_festival'   => "Toutes les affiches des festivals et animations où l'association est présente. Survolez (ou touchez) une affiche pour voir la présentation et les jeux associés.",
		'intro_jeu'        => "Des jeux familiaux accessibles à tous, drôles, rapides et fédérateurs, avec une petite touche d'éducatif.",
		'intro_escape'     => "Nos escape box et tous les accessoires pour prolonger l'aventure autour de nos jeux.",
		'intro_bd'         => "Albums de bandes dessinées coédités par La Brévinoise Jeux, souvent accompagnés d'un cahier de jeux.",
		'intro_adherent'   => "Les membres qui font vivre l'association. Survolez une photo pour savoir qui fait quoi, cliquez dessus pour ouvrir sa page.",
		'contact_intro'    => 'Une question sur nos jeux, une commande pour votre boutique ou une animation pour votre événement ? Écrivez-nous.',
		'contact_email'    => '',
		'contact1_title'   => 'La Brévinoise Jeux',
		'contact1_text'    => "Chef de projets : Damien Marquis\ncontact@labrevinoise.fr",
		'contact2_title'   => 'Association La Brévinoise',
		'contact2_text'    => "Président : Yvonnick Cheraud\n17 avenue de la Prinais\n44250 Saint-Brévin-les-Pins\nlabrevinoise@yahoo.fr",
		'contact3_title'   => 'Tipim Studio',
		'contact3_text'    => "8 rue des Platanes\n44680 Saint-Mars-de-Coutais\nDéveloppement et illustration des jeux",
		'footer_about'     => "Section d'édition de jeux de société de l'association culturelle La Brévinoise, en partenariat avec Tipim Studio.",
		'footer_address'   => "17 avenue de la Prinais\n44250 Saint-Brévin-les-Pins\ncontact@labrevinoise.fr",
		'footer_extra_title' => 'Distribution',
		'footer_extra'     => "Boutique en ligne\nMAD Distribution : plus de 700 boutiques en France, Belgique et Suisse",
		'footer_legal'     => '© La Brévinoise Jeux',
	);
}

/**
 * Lit un réglage du thème, avec sa valeur par défaut.
 *
 * @param string $key Nom du réglage (sans préfixe).
 * @return mixed
 */
function brev_mod( $key ) {
	$d = brev_defaults();
	return get_theme_mod( 'brev_' . $key, isset( $d[ $key ] ) ? $d[ $key ] : '' );
}

/**
 * Les types de contenu du thème : clé courte => réglages.
 *
 * @return array
 */
function brev_types() {
	return array(
		'festival' => array(
			'pt'     => 'brev_festival',
			'slug'   => 'festivals',
			'name'   => 'Festivals',
			'one'    => 'Affiche de festival',
			'icon'   => 'dashicons-format-image',
			'img'    => "Image de l'affiche",
			'fields' => array(
				'start' => array( 'Début', 'datetime', 'Premier jour, et l’heure d’ouverture si on la connaît.' ),
				'end'   => array( 'Fin', 'datetime', 'Dernier jour (vide = un seul jour), et l’heure de fermeture. Affiché : « Sam. 17 et dim. 18 octobre 2026, 10 h – 18 h ».' ),
				/* Ancien champ texte (jusqu'à 1.5.2), remplacé par Début et Fin : conservé en base, plus modifiable,
				   et encore affiché tant que « Début » est vide. Le 4ᵉ élément « retired » le retire du formulaire. */
				'date'  => array( 'Ancien texte « Date et horaires »', 'text', 'Remplacé par « Début » et « Fin » : il reste affiché sur le site tant que « Début » est vide.', 'retired' ),
				'place' => array( 'Lieu', 'text', '' ),
				'link'  => array( 'Lien de redirection', 'url', 'Page du festival, billetterie… Laisser vide pour aucun bouton.' ),
				'games' => array( 'Jeux associés', 'games', 'Affichés dans la fenêtre d’infos.' ),
			),
		),
		'jeu'      => array(
			'pt'     => 'brev_jeu',
			'slug'   => 'jeux',
			'name'   => 'Jeux de société',
			'one'    => 'Jeu',
			'icon'   => 'dashicons-games',
			'img'    => 'Visuel de la boîte',
			'fields' => array(
				'tags'     => array( 'Étiquettes', 'text', 'Séparées par des virgules : 2–5 joueurs, 8 ans +, 30 min' ),
				'link'     => array( 'Lien vers la boutique', 'url', 'Adresse du produit dans la boutique en ligne : le bouton « Voir dans la boutique » y mène directement (nouvel onglet). Vide = page « Où trouver nos jeux ».' ),
				'video'    => array( 'Lien vidéo', 'url', 'Lien YouTube, Vimeo ou fichier .mp4 : la vidéo s’affiche dans l’onglet « Vidéo » de la page de présentation. Vide = pas d’onglet.' ),
				'gallery'  => array( 'Galerie d’images', 'gallery', 'Photos en plus de l’image principale : elles forment le carrousel de la page de présentation. Vide = pas de carrousel.' ),
				'play'     => array( 'Jeu en ligne associé', 'play', 'Ajoute le bouton « Tester le jeu » sur la fiche.' ),
				'play_url' => array( "Ou adresse d'un autre jeu en ligne", 'url', 'Facultatif : remplace le choix ci-dessus.' ),
			),
		),
		'escape'   => array(
			'pt'     => 'brev_escape',
			'slug'   => 'escape-box',
			'name'   => 'Escape Box & accessoires',
			'one'    => 'Escape Box ou accessoire',
			'icon'   => 'dashicons-lock',
			'img'    => 'Visuel',
			'fields' => array(
				'kind'     => array( 'Catégorie', 'kind', '' ),
				'tags'     => array( 'Étiquettes', 'text', 'Séparées par des virgules' ),
				'link'     => array( 'Lien vers la boutique', 'url', 'Adresse du produit dans la boutique en ligne : le bouton « Voir dans la boutique » y mène directement (nouvel onglet). Vide = page « Où trouver nos jeux ».' ),
				'video'    => array( 'Lien vidéo', 'url', 'Lien YouTube, Vimeo ou fichier .mp4 : la vidéo s’affiche dans l’onglet « Vidéo » de la page de présentation. Vide = pas d’onglet.' ),
				'gallery'  => array( 'Galerie d’images', 'gallery', 'Photos en plus de l’image principale : elles forment le carrousel de la page de présentation. Vide = pas de carrousel.' ),
				'play'     => array( 'Jeu en ligne associé', 'play', 'Ajoute le bouton « Tester le jeu ».' ),
				'play_url' => array( "Ou adresse d'un autre jeu en ligne", 'url', '' ),
			),
		),
		'bd'       => array(
			'pt'     => 'brev_bd',
			'slug'   => 'bandes-dessinees',
			'name'   => 'Bandes dessinées',
			'one'    => 'Bande dessinée',
			'icon'   => 'dashicons-book-alt',
			'img'    => 'Couverture',
			'fields' => array(
				'tags' => array( 'Étiquettes', 'text', 'Auteurs, nombre de pages, date…' ),
				'link' => array( 'Lien vers la boutique', 'url', 'Adresse du produit dans la boutique en ligne : le bouton « Voir dans la boutique » y mène directement (nouvel onglet). Vide = page « Où trouver nos jeux ».' ),
				'video'    => array( 'Lien vidéo', 'url', 'Lien YouTube, Vimeo ou fichier .mp4 : la vidéo s’affiche dans l’onglet « Vidéo » de la page de présentation. Vide = pas d’onglet.' ),
				'gallery'  => array( 'Galerie d’images', 'gallery', 'Photos en plus de l’image principale : elles forment le carrousel de la page de présentation. Vide = pas de carrousel.' ),
			),
		),
		'adherent' => array(
			'pt'     => 'brev_adherent',
			'slug'   => 'adherents',
			'name'   => 'Adhérents',
			'one'    => 'Adhérent',
			'icon'   => 'dashicons-groups',
			'img'    => 'Photo',
			'fields' => array(
				'role'       => array( "Fonction dans l'association", 'text', '' ),
				'games'      => array( 'Jeux et projets associés', 'games', '' ),
				'link_label' => array( 'Libellé du lien', 'text', 'Texte du bouton sur la page de l’adhérent. Vide = « Visiter le site ».' ),
				'link'       => array( 'Lien', 'url', 'Site externe de l’adhérent (portfolio, réseau social…). Vide = pas de bouton.' ),
			),
		),
		'vente'    => array(
			'pt'     => 'brev_vente',
			'slug'   => 'points-de-vente',
			'public' => false,
			'name'   => 'Points de vente',
			'one'    => 'Point de vente',
			'icon'   => 'dashicons-store',
			'img'    => 'Logo (facultatif)',
			'fields' => array(
				'sale'    => array( 'Type', 'salekind', 'Distributeur, boutique physique ou boutique en ligne : détermine la section de la page « Où trouver nos jeux ».' ),
				'city'    => array( 'Ville', 'text', 'Ex. : Nantes (44). Laisser vide pour une boutique en ligne.' ),
				'address' => array( 'Adresse', 'text', 'Facultatif.' ),
				'link'    => array( 'Site web', 'url', 'Affiché sous la forme d’un bouton. Vide = pas de bouton.' ),
			),
		),
		'newsletter' => array(
			'pt'       => 'brev_newsletter',
			'slug'     => 'newsletters',
			'public'   => false,
			'name'     => 'Newsletters',
			'one'      => 'Newsletter',
			'icon'     => 'dashicons-email-alt',
			'img'      => 'Image',
			'supports' => array( 'title' ),
			'fields'   => array(
				'month'  => array( 'Mois', 'month', 'La newsletter s’affiche sur l’accueil pendant ce mois ; les boutons ‹ › mènent aux newsletters des autres mois.' ),
				'events' => array( 'Événements', 'events', 'Affichés dans l’ordre de leur date, ceux sans date à la fin. Un festival ajouté ici reprend son titre, son image, sa date et son lieu : modifier le festival met la newsletter à jour.' ),
			),
		),
	);
}

/**
 * Les sortes de points de vente : clé enregistrée => libellés (singulier, pluriel).
 *
 * @return array
 */
function brev_sale_kinds() {
	return array(
		'distributeur' => array( 'one' => 'Distributeur', 'many' => 'Distributeurs' ),
		'physique'     => array( 'one' => 'Point de vente physique', 'many' => 'Points de vente physiques' ),
		'en-ligne'     => array( 'one' => 'Boutique en ligne', 'many' => 'Boutiques en ligne' ),
	);
}

/**
 * Jeux jouables dans le navigateur fournis par le thème.
 *
 * @return array
 */
function brev_nav_games() {
	return array(
		'gac' => array(
			'title' => 'Gare au Chacal',
			'slug'  => 'gare-au-chacal',
			'file'  => BREV_DIR . '/jeux/gare-au-chacal/game.html',
		),
	);
}
