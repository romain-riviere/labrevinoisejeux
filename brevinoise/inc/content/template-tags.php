<?php
/**
 * Morceaux d'affichage réutilisés par les modèles.
 *
 * @package Brevinoise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fiches d'un type, dans l'ordre d'affichage.
 *
 * @param string $k Clé du type.
 * @param int    $n Nombre (-1 = toutes).
 * @return WP_Post[]
 */
function brev_query( $k, $n = -1 ) {
	return get_posts(
		array(
			'post_type'   => brev_types()[ $k ]['pt'],
			'numberposts' => $n,
			'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);
}

/**
 * Description en texte simple.
 *
 * @param WP_Post $p Fiche.
 * @return string
 */
function brev_desc( $p ) {
	return trim( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ) );
}

/**
 * Lien d'image à la une.
 *
 * @param WP_Post $p    Fiche.
 * @param string  $size Taille.
 * @return string
 */
function brev_img( $p, $size = 'large' ) {
	$u = get_the_post_thumbnail_url( $p, $size );
	return $u ? $u : '';
}

/**
 * Adresse du bouton « Tester le jeu ».
 *
 * @param WP_Post $p Fiche.
 * @return string
 */
function brev_play_url( $p ) {
	$u = get_post_meta( $p->ID, '_brev_play_url', true );
	if ( $u ) {
		return $u;
	}
	$g = get_post_meta( $p->ID, '_brev_play', true );
	return $g ? brev_game_url( $g ) : '';
}

/**
 * Adresse de la page « Où trouver nos jeux » (cible des boutons « Voir dans la boutique »).
 *
 * @return string
 */
function brev_where_url() {
	static $id = 0; // Gardée pour la requête une fois trouvée : le menu et les cartes l'appellent souvent.
	if ( ! $id ) {
		$id = brev_where_page_id();
	}
	return $id ? get_permalink( $id ) : home_url( '/ou-trouver-nos-jeux/' );
}

/**
 * Cible du bouton « Voir dans la boutique » d'une fiche : son lien boutique s'il est rempli, sinon la page « Où trouver nos jeux ».
 *
 * @param WP_Post $p Fiche.
 * @return string
 */
function brev_shop_url( $p ) {
	$u = trim( (string) get_post_meta( $p->ID, '_brev_link', true ) );
	return $u ? $u : brev_where_url();
}

/**
 * Attributs du bouton boutique d'une fiche : un lien boutique propre à la fiche s'ouvre dans un nouvel onglet.
 *
 * @param WP_Post $p Fiche.
 * @return string
 */
function brev_shop_attrs( $p ) {
	return trim( (string) get_post_meta( $p->ID, '_brev_link', true ) ) ? ' target="_blank" rel="noopener"' : '';
}

/**
 * Page « Où trouver nos jeux » : celle qui utilise le modèle, sinon celle dont l'adresse est ou-trouver-nos-jeux.
 *
 * @return int
 */
function brev_where_page_id() {
	$p = get_posts(
		array(
			'post_type'   => 'page',
			'meta_key'    => '_wp_page_template',
			'meta_value'  => 'template-ou-trouver.php',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	if ( $p ) {
		return (int) $p[0];
	}
	$page = get_page_by_path( 'ou-trouver-nos-jeux' );
	return $page ? (int) $page->ID : 0;
}

add_filter( 'template_include', 'brev_where_template' );
/**
 * La page /ou-trouver-nos-jeux/ existante prend le modèle du thème sans réglage à faire.
 * Un modèle enregistré par l'ancien thème (absent de celui-ci) est ignoré ; un modèle de notre thème choisi à la main est respecté.
 *
 * @param string $tpl Modèle prévu par WordPress.
 * @return string
 */
function brev_where_template( $tpl ) {
	if ( ! is_page( 'ou-trouver-nos-jeux' ) || ! file_exists( BREV_DIR . '/template-ou-trouver.php' ) ) {
		return $tpl;
	}
	$chosen = get_page_template_slug();
	if ( $chosen && array_key_exists( $chosen, wp_get_theme()->get_page_templates() ) ) {
		return $tpl;
	}
	return BREV_DIR . '/template-ou-trouver.php';
}

/**
 * Fiches « Points de vente » d'une sorte, dans l'ordre d'affichage.
 *
 * @param string $kind Clé de brev_sale_kinds().
 * @return WP_Post[]
 */
function brev_sales( $kind ) {
	return get_posts(
		array(
			'post_type'   => brev_types()['vente']['pt'],
			'numberposts' => -1,
			'orderby'     => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'meta_key'    => '_brev_sale',
			'meta_value'  => $kind,
		)
	);
}

/**
 * Carte d'un point de vente.
 *
 * @param WP_Post $p Fiche.
 */
function brev_sale_card( $p ) {
	$img  = brev_img( $p, 'medium' );
	$info = array_filter( array( get_post_meta( $p->ID, '_brev_city', true ), get_post_meta( $p->ID, '_brev_address', true ) ) );
	$link = get_post_meta( $p->ID, '_brev_link', true );
	$desc = brev_desc( $p );
	echo '<div class="box sale">';
	if ( $img ) {
		echo '<img class="sale-logo" src="' . esc_url( $img ) . '" alt="" loading="lazy">';
	}
	echo '<h3>' . esc_html( get_the_title( $p ) ) . '</h3>';
	if ( $info ) {
		echo '<p class="sale-info">' . esc_html( implode( ' · ', $info ) ) . '</p>';
	}
	if ( $desc ) {
		echo wp_kses_post( wpautop( esc_html( $desc ) ) );
	}
	if ( $link ) {
		echo '<p><a class="btn sm" href="' . esc_url( $link ) . '" target="_blank" rel="noopener">Voir le site →</a></p>';
	}
	echo '</div>';
}

/**
 * Initiales d'un nom.
 *
 * @param string $name Nom.
 * @return string
 */
function brev_initials( $name ) {
	$out = '';
	foreach ( preg_split( '/\s+/u', (string) $name ) as $w ) {
		if ( preg_match( '/^\p{L}/u', $w ) ) {
			$out .= mb_strtoupper( mb_substr( $w, 0, 1 ) );
		}
		if ( mb_strlen( $out ) >= 2 ) {
			break;
		}
	}
	return $out ? $out : '?';
}

/**
 * Étiquettes d'une fiche.
 *
 * @param WP_Post $p Fiche.
 * @return string[]
 */
function brev_tags( $p ) {
	return array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $p->ID, '_brev_tags', true ) ) ) );
}

/**
 * Carte d'un jeu, d'une BD ou d'un accessoire.
 *
 * @param WP_Post $p      Fiche.
 * @param bool    $is_new Badge « Nouveau ».
 */
function brev_card( $p, $is_new = false ) {
	$kind  = get_post_meta( $p->ID, '_brev_kind', true );
	$play  = brev_play_url( $p );
	$video = get_post_meta( $p->ID, '_brev_video', true );
	$img   = brev_img( $p );
	$title = get_the_title( $p );
	$badge = ( $is_new ? '<span class="new">Nouveau</span>' : '' ) . ( $kind ? '<span class="kind">' . esc_html( $kind ) . '</span>' : '' );
	$pic   = $img
		? '<div class="cv"><img src="' . esc_url( $img ) . '" alt="' . esc_attr( $title ) . '" loading="lazy">' . $badge . '</div>'
		: '<div class="cv"><span class="soon">' . esc_html( $title ) . '<br><small>Visuel à venir</small></span>' . $badge . '</div>';
	$pic = '<a href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . $pic . '</a>';
	$search = mb_strtolower( $title . ' ' . brev_desc( $p ) . ' ' . implode( ' ', brev_tags( $p ) ) );
	echo '<article class="card" data-search="' . esc_attr( $search ) . '" data-kind="' . esc_attr( $kind ) . '">' . $pic . '<div class="body">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '<h3><a class="ctitle" href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $title ) . '</a></h3><p>' . esc_html( wp_trim_words( brev_desc( $p ), 45 ) ) . '</p><div class="tags">';
	foreach ( brev_tags( $p ) as $t ) {
		echo '<span class="tag">' . esc_html( $t ) . '</span>';
	}
	echo '</div>';
	echo '<div class="cbtns">';
	echo '<a class="btn sm shop" href="' . esc_url( brev_shop_url( $p ) ) . '"' . brev_shop_attrs( $p ) . '>' . esc_html( brev_mod( 'item_btn' ) ) . ' →</a>';
	if ( $play ) {
		echo '<a class="btn sm play" href="' . esc_url( $play ) . '">▶ ' . esc_html( brev_mod( 'play_btn' ) ) . '</a>';
	}
	if ( $video ) {
		echo '<a class="btn sm video" href="' . esc_url( get_permalink( $p ) . '#video' ) . '">🎬 ' . esc_html( brev_mod( 'video_btn' ) ) . '</a>';
	}
	echo '</div>';
	echo '</div></article>';
}

/**
 * Noms des jeux associés à une fiche.
 *
 * @param WP_Post $p Fiche.
 * @return string[]
 */
function brev_linked_names( $p ) {
	$out = array();
	foreach ( (array) get_post_meta( $p->ID, '_brev_games', true ) as $id ) {
		if ( $id && 'publish' === get_post_status( (int) $id ) ) {
			$out[] = get_the_title( (int) $id );
		}
	}
	return $out;
}

/**
 * Contenu de la fenêtre d'infos (affiche ou adhérent).
 *
 * @param WP_Post $p Fiche.
 * @param string  $k Type.
 */
function brev_pop_template( $p, $k ) {
	$names = brev_linked_names( $p );
	$img   = brev_img( $p );
	$list  = $names ? '<p class="plbl">' . ( 'festival' === $k ? 'Jeux associés' : 'Jeux et projets' ) . '</p><ul class="pgames"><li>' . implode( '</li><li>', array_map( 'esc_html', $names ) ) . '</li></ul>' : '';
	$desc  = wpautop( esc_html( brev_desc( $p ) ) );
	echo '<template id="pop-' . (int) $p->ID . '">';
	if ( 'festival' === $k ) {
		$link = get_post_meta( $p->ID, '_brev_link', true );
		if ( $img ) {
			echo '<img class="pimg" src="' . esc_url( $img ) . '" alt="">';
		}
		echo '<h3>' . esc_html( get_the_title( $p ) ) . '</h3><p class="pmeta"><b>' . esc_html( brev_festival_when( $p ) ) . '</b><br>' . esc_html( get_post_meta( $p->ID, '_brev_place', true ) ) . '</p>';
		echo $desc . $list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		if ( $link ) {
			echo '<a class="btn sm" href="' . esc_url( $link ) . '" target="_blank" rel="noopener">En savoir plus →</a>';
		}
	} else {
		$face = $img ? '<img src="' . esc_url( brev_img( $p, 'medium' ) ) . '" alt="">' : '<span class="avatar">' . esc_html( brev_initials( get_the_title( $p ) ) ) . '</span>';
		echo '<div class="phead">' . $face . '<div><h3>' . esc_html( get_the_title( $p ) ) . '</h3><p class="pmeta"><b>' . esc_html( get_post_meta( $p->ID, '_brev_role', true ) ) . '</b></p></div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo $desc . $list; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	echo '</template>';
}

/**
 * Affiche de festival.
 *
 * @param WP_Post $p Fiche.
 */
function brev_fest_card( $p ) {
	$img   = brev_img( $p );
	$title = get_the_title( $p );
	echo '<div><article class="fest" tabindex="0" data-pop="' . (int) $p->ID . '" aria-haspopup="dialog" aria-label="' . esc_attr( $title . ' : afficher les détails' ) . '">';
	echo $img ? '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( 'Affiche : ' . $title ) . '" loading="lazy">' : '<div class="avatar fph">' . esc_html( $title ) . '</div>';
	echo '<span class="peek">Infos</span></article>';
	brev_pop_template( $p, 'festival' );
	echo '<div class="fcap"><span>' . esc_html( $title ) . '</span><span>' . esc_html( brev_festival_when( $p, false ) ) . '</span></div></div>';
}

/**
 * Portrait d'un adhérent : le survol affiche la fenêtre d'infos, un clic mène à sa page.
 *
 * @param WP_Post $p Fiche.
 */
function brev_member_card( $p ) {
	$img   = brev_img( $p, 'medium_large' );
	$title = get_the_title( $p );
	echo '<div><a class="member" data-pop="' . (int) $p->ID . '" href="' . esc_url( get_permalink( $p ) ) . '" aria-label="' . esc_attr( $title . ' : voir la page' ) . '">';
	echo $img ? '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( $title ) . '" loading="lazy">' : '<div class="avatar">' . esc_html( brev_initials( $title ) ) . '</div>';
	echo '</a>';
	brev_pop_template( $p, 'adherent' );
	echo '<div class="mcap"><b>' . esc_html( $title ) . '</b><span>' . esc_html( get_post_meta( $p->ID, '_brev_role', true ) ) . '</span></div></div>';
}

/**
 * Bandeau de titre d'une page.
 *
 * @param string $title Titre.
 * @param string $intro Introduction.
 */
function brev_pagehead( $title, $intro = '' ) {
	echo '<div class="band pagehead"><div class="wrap"><h1>' . esc_html( $title ) . '</h1>';
	if ( $intro ) {
		echo '<p>' . esc_html( $intro ) . '</p>';
	}
	echo '</div></div>';
}

/**
 * Texte sur plusieurs lignes.
 *
 * @param string $t Texte.
 * @return string
 */
function brev_lines( $t ) {
	return nl2br( esc_html( (string) $t ) );
}

/**
 * Images de la galerie d'une fiche (identifiants).
 *
 * @param WP_Post|int $p Fiche.
 * @return int[]
 */
function brev_gallery_ids( $p ) {
	$id  = is_object( $p ) ? $p->ID : (int) $p;
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_post_meta( $id, '_brev_gallery', true ) ) ) );
	return array_values(
		array_filter(
			$ids,
			function ( $i ) {
				return wp_attachment_is_image( $i );
			}
		)
	);
}

/**
 * Lecteur vidéo d'une adresse (YouTube, Vimeo, fichier vidéo ou autre adresse prise en charge par WordPress).
 *
 * @param string $url   Adresse de la vidéo.
 * @param string $title Titre (accessibilité).
 * @return string HTML, vide si l'adresse n'est pas lisible sur la page.
 */
function brev_video_html( $url, $title = '' ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	$src = '';
	if ( preg_match( '~(?:youtube\.com/(?:watch\?(?:[^#]*&)?v=|embed/|shorts/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m ) ) {
		$src = 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0';
	} elseif ( preg_match( '~vimeo\.com/(?:video/)?(\d+)(?:/([a-f0-9]+))?~i', $url, $m ) ) {
		$src = 'https://player.vimeo.com/video/' . $m[1] . ( ! empty( $m[2] ) ? '?h=' . $m[2] : '' );
	}
	if ( $src ) {
		return '<div class="vframe"><iframe data-src="' . esc_url( $src ) . '" title="' . esc_attr( 'Vidéo : ' . $title ) . '" loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe></div>';
	}
	if ( preg_match( '~\.(mp4|webm|ogv|m4v)(\?.*)?$~i', $url ) ) {
		return '<div class="vframe"><video controls preload="none" src="' . esc_url( $url ) . '"></video></div>';
	}
	// Autres sites : WordPress interroge le site de la vidéo. Le résultat est gardé en cache
	// (une semaine, ou 6 heures en cas d'échec) pour ne pas le refaire à chaque visite.
	$key  = 'brev_oembed_' . md5( $url );
	$html = get_transient( $key );
	if ( false === $html ) {
		$html = (string) wp_oembed_get( $url, array( 'width' => 1000 ) );
		set_transient( $key, $html, $html ? WEEK_IN_SECONDS : 6 * HOUR_IN_SECONDS );
	}
	return $html ? '<div class="vframe">' . $html . '</div>' : '';
}

add_filter( 'single_template', 'brev_single_fiche_template' );
/**
 * Page de présentation pour les jeux, BD, escape box et accessoires.
 *
 * @param string $tpl Modèle prévu par WordPress.
 * @return string
 */
function brev_single_fiche_template( $tpl ) {
	$k = brev_key_of( get_post_type() );
	if ( $k && in_array( $k, array( 'jeu', 'escape', 'bd' ), true ) && file_exists( BREV_DIR . '/single-fiche.php' ) ) {
		return BREV_DIR . '/single-fiche.php';
	}
	return $tpl;
}

/**
 * Nom d'un mois : « mars », ou « mars 2027 » si ce n'est pas l'année en cours (ou si $year le demande).
 *
 * @param string $ym   Mois (AAAA-MM).
 * @param bool   $year Toujours afficher l'année.
 * @return string
 */
function brev_month_label( $ym, $year = false ) {
	$months = array( 1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre' );
	list( $y, $m ) = array_map( 'intval', explode( '-', $ym ) );
	return $months[ $m ] . ( $year || (int) current_time( 'Y' ) !== $y ? ' ' . $y : '' );
}

/**
 * Date d'un événement en toutes lettres : « Sam. 17 octobre », « Sam. 17 et dim. 18 octobre », « Du 3 au 9 mai »…
 * L'année n'est ajoutée que si elle n'est pas l'année en cours (ou si $year le demande).
 *
 * @param string $start Premier jour (AAAA-MM-JJ).
 * @param string $end   Dernier jour (AAAA-MM-JJ), vide = un seul jour.
 * @param bool   $year  Toujours afficher l'année.
 * @return string
 */
function brev_event_when( $start, $end = '', $year = false ) {
	$start = brev_clean_date( $start );
	$end   = brev_clean_date( $end );
	if ( ! $start ) {
		return '';
	}
	$end    = $end > $start ? $end : $start;
	$months = array( 1 => 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre' );
	$wdays  = array( 'Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.' );
	list( $sy, $sm, $sd ) = array_map( 'intval', explode( '-', $start ) );
	list( $ey, $em, $ed ) = array_map( 'intval', explode( '-', $end ) );
	$ts   = gmmktime( 12, 0, 0, $sm, $sd, $sy );
	$te   = gmmktime( 12, 0, 0, $em, $ed, $ey );
	$num  = function ( $d ) {
		return 1 === $d ? '1er' : (string) $d;
	};
	$sy_t = $sy !== $ey ? ' ' . $sy : '';
	$ey_t = ( $year || $sy !== $ey || (int) current_time( 'Y' ) !== $ey ) ? ' ' . $ey : '';
	if ( $start === $end ) {
		return $wdays[ (int) gmdate( 'w', $ts ) ] . ' ' . $num( $sd ) . ' ' . $months[ $sm ] . $ey_t;
	}
	if ( DAY_IN_SECONDS === $te - $ts ) {
		$first = $wdays[ (int) gmdate( 'w', $ts ) ] . ' ' . $num( $sd ) . ( $sm !== $em ? ' ' . $months[ $sm ] . $sy_t : '' );
		return $first . ' et ' . strtolower( $wdays[ (int) gmdate( 'w', $te ) ] ) . ' ' . $num( $ed ) . ' ' . $months[ $em ] . $ey_t;
	}
	if ( $sm === $em && $sy === $ey ) {
		return 'Du ' . $num( $sd ) . ' au ' . $num( $ed ) . ' ' . $months[ $em ] . $ey_t;
	}
	return 'Du ' . $num( $sd ) . ' ' . $months[ $sm ] . $sy_t . ' au ' . $num( $ed ) . ' ' . $months[ $em ] . $ey_t;
}

/**
 * Heures d'ouverture en toutes lettres : « 10 h – 18 h », « 9 h 30 – 17 h », « à partir de 10 h », « jusqu'à 18 h ».
 *
 * @param string $start Heure de début (HH:MM) ou vide.
 * @param string $end   Heure de fin (HH:MM) ou vide.
 * @return string
 */
function brev_hours_label( $start, $end ) {
	$h = function ( $t ) {
		list( $hh, $mm ) = array_map( 'intval', explode( ':', $t ) );
		return $hh . "\u{00a0}h" . ( $mm ? "\u{00a0}" . sprintf( '%02d', $mm ) : '' ); // Espaces insécables : « 10 h » ne se coupe pas.
	};
	if ( $start && $end && $end !== $start ) {
		return $h( $start ) . ' – ' . $h( $end );
	}
	if ( $start ) {
		return 'à partir de ' . $h( $start );
	}
	return $end ? 'jusqu’à ' . $h( $end ) : '';
}

/**
 * Dates d'un festival (champs « Début » et « Fin ») : array( premier jour, dernier jour, heure de début, heure de fin ),
 * jours au format AAAA-MM-JJ et heures HH:MM ou vides. Tout est vide si « Début » l'est.
 *
 * @param WP_Post|int $p Festival.
 * @return array
 */
function brev_festival_dates( $p ) {
	$id    = is_object( $p ) ? $p->ID : (int) $p;
	$start = brev_clean_datetime( get_post_meta( $id, '_brev_start', true ) );
	$end   = brev_clean_datetime( get_post_meta( $id, '_brev_end', true ) );
	if ( ! $start ) {
		return array( '', '', '', '' );
	}
	$sd = substr( $start, 0, 10 );
	$ed = $end ? substr( $end, 0, 10 ) : $sd;
	return array( $sd, $ed > $sd ? $ed : $sd, (string) substr( $start, 11 ), $end ? (string) substr( $end, 11 ) : '' );
}

/**
 * Date d'un festival en toutes lettres, avec l'année : « Sam. 17 et dim. 18 octobre 2026 »,
 * et les heures si $hours : « Sam. 17 et dim. 18 octobre 2026, 10 h – 18 h ».
 * Tant que « Début » est vide, l'ancien texte « Date et horaires » (versions 1.5 et avant) est affiché :
 * en entier avec les heures, sinon jusqu'à la première virgule.
 *
 * @param WP_Post|int $p     Festival.
 * @param bool        $hours Ajouter les heures.
 * @return string
 */
function brev_festival_when( $p, $hours = true ) {
	list( $sd, $ed, $st, $et ) = brev_festival_dates( $p );
	if ( ! $sd ) {
		$old = trim( (string) get_post_meta( is_object( $p ) ? $p->ID : (int) $p, '_brev_date', true ) );
		if ( $hours ) {
			return $old;
		}
		$short = explode( ',', $old );
		return trim( $short[0] );
	}
	$when = brev_event_when( $sd, $ed, true );
	$h    = $hours ? brev_hours_label( $st, $et ) : '';
	return $when . ( $h ? ', ' . $h : '' );
}

/**
 * Événements affichables d'une newsletter, triés par date (ceux sans date à la fin, dans l'ordre saisi).
 * Un festival est lu à chaque affichage : titre, image, dates « calendrier », lieu et lien viennent du festival.
 * Un festival supprimé ou non publié est ignoré.
 *
 * @param mixed $rows Valeur du champ « Événements » (_brev_events).
 * @return array Liste de array( 'title', 'img' (identifiant d'image ou 0), 'start', 'end', 'place', 'link' ).
 */
function brev_newsletter_events( $rows ) {
	$out = array();
	foreach ( is_array( $rows ) ? array_values( $rows ) : array() as $i => $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		if ( isset( $r['type'] ) && 'festival' === $r['type'] ) {
			$f = get_post( isset( $r['festival'] ) ? (int) $r['festival'] : 0 );
			if ( ! $f || brev_types()['festival']['pt'] !== $f->post_type || 'publish' !== $f->post_status ) {
				continue;
			}
			list( $sd, $ed, $st, $et ) = brev_festival_dates( $f );
			$e = array(
				'title' => get_the_title( $f ),
				'img'   => (int) get_post_thumbnail_id( $f ),
				'start' => $sd,
				'end'   => $ed,
				'hours' => $sd ? brev_hours_label( $st, $et ) : '',
				'place' => trim( (string) get_post_meta( $f->ID, '_brev_place', true ) ),
				'link'  => trim( (string) get_post_meta( $f->ID, '_brev_link', true ) ),
			);
		} else {
			$e = array(
				'title' => isset( $r['title'] ) ? (string) $r['title'] : '',
				'img'   => isset( $r['image'] ) ? (int) $r['image'] : 0,
				'start' => isset( $r['date'] ) ? brev_clean_date( $r['date'] ) : '',
				'end'   => '',
				'hours' => '',
				'place' => isset( $r['place'] ) ? trim( (string) $r['place'] ) : '',
				'link'  => '',
			);
		}
		$e['end'] = $e['start'] && $e['end'] > $e['start'] ? $e['end'] : $e['start'];
		$e['n']   = $i;
		$out[]    = $e;
	}
	/* Tri par date, les événements sans date à la fin ; à égalité, l'ordre de saisie (usort n'est pas stable avant PHP 8). */
	usort(
		$out,
		function ( $a, $b ) {
			$ka = ( $a['start'] ? '0' . $a['start'] . $a['end'] : '1' ) . sprintf( '%05d', $a['n'] );
			$kb = ( $b['start'] ? '0' . $b['start'] . $b['end'] : '1' ) . sprintf( '%05d', $b['n'] );
			return strcmp( $ka, $kb );
		}
	);
	return $out;
}

/**
 * Newsletters à proposer sur l'accueil, du mois le plus ancien au plus récent : les douze derniers mois et tous les mois à venir.
 * Deux newsletters du même mois sont réunies ; une newsletter sans mois ou sans événement est ignorée.
 *
 * @return array Mois (AAAA-MM) => événements (brev_newsletter_events()).
 */
function brev_newsletters() {
	$from  = gmdate( 'Y-m', strtotime( '-12 months', strtotime( current_time( 'Y-m' ) . '-01 12:00:00 UTC' ) ) );
	$posts = get_posts(
		array(
			'post_type'   => brev_types()['newsletter']['pt'],
			'numberposts' => 200,
			'orderby'     => 'date',
			'order'       => 'ASC',
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array( 'key' => '_brev_month', 'value' => $from, 'compare' => '>=' ),
			),
		)
	);
	$rows = array();
	foreach ( $posts as $p ) {
		$m = brev_clean_month( get_post_meta( $p->ID, '_brev_month', true ) );
		$e = get_post_meta( $p->ID, '_brev_events', true );
		if ( $m && is_array( $e ) ) {
			$rows[ $m ] = array_merge( isset( $rows[ $m ] ) ? $rows[ $m ] : array(), $e );
		}
	}
	ksort( $rows );
	$out = array();
	foreach ( $rows as $m => $r ) {
		$events = brev_newsletter_events( $r );
		if ( $events ) {
			$out[ $m ] = $events;
		}
	}
	return $out;
}

/**
 * Carte d'un événement : image de fond, pastille calendrier (si la date est connue)
 * et bandeau du lieu (s'il est rempli). Le titre et la date complète restent lisibles par les lecteurs d'écran ;
 * le titre ne s'affiche que s'il n'y a pas d'image.
 *
 * @param array $e    Événement (brev_newsletter_events()).
 * @param bool  $lazy Image chargée plus tard par theme.js (newsletter d'un autre mois).
 */
function brev_news_card( $e, $lazy = false ) {
	$img   = $e['img'] ? wp_get_attachment_image_url( $e['img'], 'large' ) : '';
	$short = array( 1 => 'janv', 'févr', 'mars', 'avr', 'mai', 'juin', 'juil', 'août', 'sept', 'oct', 'nov', 'déc' );
	$tag   = $e['link'] ? 'a' : 'div';
	echo '<' . $tag . ' class="news-card' . ( $img ? '' : ' noimg' ) . '"' . ( $e['link'] ? ' href="' . esc_url( $e['link'] ) . '" target="_blank" rel="noopener"' : '' ) . '>';
	if ( $img ) {
		echo '<img class="news-bg" ' . ( $lazy ? 'data-src' : 'src' ) . '="' . esc_url( $img ) . '" alt=""' . ( $lazy ? '' : ' loading="lazy"' ) . '>';
	}
	echo '<h3 class="news-title' . ( $img ? ' sr-only' : '' ) . '">' . esc_html( $e['title'] ) . '</h3>';
	if ( $e['start'] ) {
		list( , $sm, $sd ) = array_map( 'intval', explode( '-', $e['start'] ) );
		list( , $em, $ed ) = array_map( 'intval', explode( '-', $e['end'] ) );
		$range = $ed !== $sd && $em === $sm; // Plusieurs jours du même mois : « 17–19 ».
		echo '<span class="sr-only">' . esc_html( brev_event_when( $e['start'], $e['end'] ) . ( $e['hours'] ? ', ' . $e['hours'] : '' ) ) . '</span>';
		echo '<span class="news-date' . ( $range ? ' range' : '' ) . '" aria-hidden="true"><span class="news-num">' . esc_html( $range ? $sd . '–' . $ed : (string) $sd ) . '</span><span class="news-mon">' . esc_html( $short[ $sm ] ) . '</span></span>';
	}
	if ( $e['place'] ) {
		echo '<span class="news-place"><svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg><span class="news-place-txt"><span class="sr-only">Lieu : </span>' . esc_html( $e['place'] ) . '</span></span>';
	}
	if ( $e['link'] ) {
		echo '<span class="sr-only"> (nouvel onglet)</span>';
	}
	echo '</' . $tag . '>';
}

/**
 * Newsletter de l'accueil : celle du mois en cours (sinon la prochaine, sinon la dernière),
 * et les boutons ‹ › vers les newsletters des autres mois (theme.js).
 * Toutes les newsletters sont empilées au même endroit : le bloc garde la hauteur de la plus longue,
 * les boutons et le reste de la page ne bougent pas d'un mois à l'autre.
 * Une newsletter montre au plus 4 événements à la fois ; ses boutons ˄ ˅ font défiler les autres un par un.
 * Pour le mois en cours, la liste commence au premier événement qui n'est pas terminé.
 *
 * @param array $news Newsletters (brev_newsletters()).
 */
function brev_news( $news ) {
	$months = array_keys( $news );
	$now    = current_time( 'Y-m' );
	$cur    = count( $months ) - 1;
	foreach ( $months as $i => $m ) {
		if ( $m >= $now ) {
			$cur = $i;
			break;
		}
	}
	$label = function ( $m ) {
		return ucfirst( brev_month_label( $m, true ) );
	};
	echo '<div class="nl" data-nl>';
	echo '<div class="nl-nav">';
	echo '<button type="button" class="news-btn nl-prev" aria-label="Newsletter précédente" hidden><span aria-hidden="true">‹</span></button>';
	echo '<p class="nl-month" aria-live="polite">' . esc_html( $label( $months[ $cur ] ) ) . '</p>';
	echo '<button type="button" class="news-btn nl-next" aria-label="Newsletter suivante" hidden><span aria-hidden="true">›</span></button>';
	echo '</div><div class="nl-stack">';
	foreach ( $months as $i => $m ) {
		$state = $i === $cur ? 'is-on' : ( $i < $cur ? 'is-left' : 'is-right' );
		$events = $news[ $m ];
		$total  = count( $events );
		$size   = min( 4, $total );
		$first  = 0;
		if ( $m === $now ) {
			$today = current_time( 'Y-m-d' );
			foreach ( $events as $j => $e ) {
				if ( $e['start'] && $e['end'] < $today ) {
					$first = $j + 1; // Événement terminé : la liste commence après.
				}
			}
			$first = max( 0, min( $first, $total - $size ) );
		}
		echo '<section class="nl-panel ' . esc_attr( $state ) . '" data-month="' . esc_attr( $label( $m ) ) . '" aria-label="' . esc_attr( 'Newsletter de ' . brev_month_label( $m, true ) ) . '"' . ( $i === $cur ? '' : ' inert aria-hidden="true"' ) . '>';
		echo '<div class="news" data-news data-size="' . (int) $size . '" data-first="' . (int) $first . '"><ol class="news-list">';
		foreach ( $events as $j => $e ) {
			$on = $j >= $first && $j < $first + $size;
			echo '<li class="news-item' . ( $on ? '' : ' off' ) . ( $j < $first ? ' before' : '' ) . '"' . ( $on ? '' : ' inert aria-hidden="true"' ) . '><div class="news-in">';
			brev_news_card( $e, $i !== $cur );
			echo '</div></li>';
		}
		echo '</ol>';
		if ( $total > $size ) {
			echo '<div class="news-nav" hidden>';
			echo '<button type="button" class="news-btn news-prev" aria-label="Événements précédents"><span aria-hidden="true">‹</span></button>';
			echo '<span class="news-count" aria-live="polite"></span>';
			echo '<button type="button" class="news-btn news-next" aria-label="Événements suivants"><span aria-hidden="true">›</span></button>';
			echo '</div>';
		}
		echo '</div></section>';
	}
	echo '</div></div>';
}
