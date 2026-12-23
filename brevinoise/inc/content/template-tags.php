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
		echo '<h3>' . esc_html( get_the_title( $p ) ) . '</h3><p class="pmeta"><b>' . esc_html( get_post_meta( $p->ID, '_brev_date', true ) ) . '</b><br>' . esc_html( get_post_meta( $p->ID, '_brev_place', true ) ) . '</p>';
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
	$date  = (string) get_post_meta( $p->ID, '_brev_date', true );
	echo '<div><article class="fest" tabindex="0" data-pop="' . (int) $p->ID . '" aria-haspopup="dialog" aria-label="' . esc_attr( $title . ' : afficher les détails' ) . '">';
	echo $img ? '<img src="' . esc_url( $img ) . '" alt="' . esc_attr( 'Affiche : ' . $title ) . '" loading="lazy">' : '<div class="avatar fph">' . esc_html( $title ) . '</div>';
	echo '<span class="peek">Infos</span></article>';
	brev_pop_template( $p, 'festival' );
	$short = explode( ',', $date );
	echo '<div class="fcap"><span>' . esc_html( $title ) . '</span><span>' . esc_html( $short[0] ) . '</span></div></div>';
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
 * Dates d'un événement de la newsletter : un jour précis (champ « Date », et « Date de fin »),
 * sinon tout un mois (champ « Ou seulement le mois »).
 *
 * @param int $id Identifiant de l'événement.
 * @return array|null array( 'start' => 'AAAA-MM-JJ', 'end' => 'AAAA-MM-JJ', 'day' => bool ), ou null sans date ni mois.
 */
function brev_event_dates( $id ) {
	$start = brev_clean_date( get_post_meta( $id, '_brev_start', true ) );
	if ( $start ) {
		$end = brev_clean_date( get_post_meta( $id, '_brev_end', true ) );
		return array( 'start' => $start, 'end' => $end > $start ? $end : $start, 'day' => true );
	}
	$month = brev_clean_month( get_post_meta( $id, '_brev_month', true ) );
	if ( $month ) {
		return array( 'start' => $month . '-01', 'end' => gmdate( 'Y-m-t', strtotime( $month . '-01 12:00:00 UTC' ) ), 'day' => false );
	}
	return null;
}

/**
 * Événements de la newsletter encore à venir (ou en cours), du plus proche au plus lointain.
 * Un événement « mois seulement » compte comme commençant le 1er du mois et finissant le dernier jour.
 *
 * @return array Liste de array( 'post' => WP_Post, 'start' => …, 'end' => …, 'day' => bool ).
 */
function brev_events() {
	$today = current_time( 'Y-m-d' );
	$posts = get_posts(
		array(
			'post_type'   => brev_types()['evenement']['pt'],
			'numberposts' => 200,
			'meta_query'  => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				'relation' => 'OR',
				array( 'key' => '_brev_start', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ),
				array( 'key' => '_brev_end', 'value' => $today, 'compare' => '>=', 'type' => 'DATE' ),
				array( 'key' => '_brev_month', 'value' => substr( $today, 0, 7 ), 'compare' => '>=' ),
			),
		)
	);
	$out = array();
	foreach ( $posts as $p ) {
		$ev = brev_event_dates( $p->ID );
		if ( $ev && $ev['end'] >= $today ) {
			$out[] = array_merge( array( 'post' => $p ), $ev );
		}
	}
	usort(
		$out,
		function ( $a, $b ) {
			return strcmp( $a['start'] . $a['end'], $b['start'] . $b['end'] );
		}
	);
	return $out;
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
 * Date d'un événement en toutes lettres : « Sam. 17 octobre », « Du 3 au 9 mai », « En mars »…
 *
 * @param array $ev   Dates, telles que renvoyées par brev_event_dates().
 * @param bool  $year Toujours afficher l'année.
 * @return string
 */
function brev_event_label( $ev, $year = false ) {
	if ( ! $ev['day'] ) {
		return 'En ' . brev_month_label( substr( $ev['start'], 0, 7 ), $year );
	}
	return brev_event_when( $ev['start'], $ev['end'], $year );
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
 * Carte d'un événement de la newsletter : image de fond, pastille calendrier (si le jour est connu)
 * et bandeau du lieu (s'il est rempli). Le titre et la date complète restent lisibles par les lecteurs d'écran ;
 * le titre ne s'affiche que s'il n'y a pas d'image.
 *
 * @param array $ev Événement, tel que renvoyé par brev_events().
 */
function brev_news_card( $ev ) {
	$p     = $ev['post'];
	$title = get_the_title( $p );
	$img   = brev_img( $p, 'large' );
	$link  = trim( (string) get_post_meta( $p->ID, '_brev_link', true ) );
	$place = trim( (string) get_post_meta( $p->ID, '_brev_place', true ) );
	$short = array( 1 => 'janv', 'févr', 'mars', 'avr', 'mai', 'juin', 'juil', 'août', 'sept', 'oct', 'nov', 'déc' );
	$tag   = $link ? 'a' : 'div';
	echo '<' . $tag . ' class="news-card' . ( $img ? '' : ' noimg' ) . '"' . ( $link ? ' href="' . esc_url( $link ) . '" target="_blank" rel="noopener"' : '' ) . '>';
	if ( $img ) {
		echo '<img class="news-bg" src="' . esc_url( $img ) . '" alt="" loading="lazy">';
	}
	echo '<h3 class="news-title' . ( $img ? ' sr-only' : '' ) . '">' . esc_html( $title ) . '</h3>';
	echo '<span class="sr-only">' . esc_html( brev_event_label( $ev ) ) . '</span>';
	if ( $ev['day'] ) {
		list( , $sm, $sd ) = array_map( 'intval', explode( '-', $ev['start'] ) );
		list( , $em, $ed ) = array_map( 'intval', explode( '-', $ev['end'] ) );
		$range = $ed !== $sd && $em === $sm; // Plusieurs jours du même mois : « 17–19 ».
		echo '<span class="news-date' . ( $range ? ' range' : '' ) . '" aria-hidden="true"><span class="news-num">' . esc_html( $range ? $sd . '–' . $ed : (string) $sd ) . '</span><span class="news-mon">' . esc_html( $short[ $sm ] ) . '</span></span>';
	}
	if ( $place ) {
		echo '<span class="news-place"><svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg><span class="sr-only">Lieu : </span>' . esc_html( $place ) . '</span>';
	}
	if ( $link ) {
		echo '<span class="sr-only"> (nouvel onglet)</span>';
	}
	echo '</' . $tag . '>';
}

/**
 * Newsletter de l'accueil : les événements à venir, avec les boutons « précédents » et « suivants ».
 * Au départ, elle montre ceux des prochains jours (réglage « news_days »), au plus « news_max », et au moins un.
 *
 * @param array $events Événements, tels que renvoyés par brev_events().
 */
function brev_news( $events ) {
	$days  = absint( brev_mod( 'news_days' ) );
	$limit = gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . ' 12:00:00 UTC' ) + $days * DAY_IN_SECONDS );
	$size  = 0;
	foreach ( $events as $ev ) {
		if ( $ev['start'] <= $limit ) {
			$size++;
		}
	}
	$size  = max( 1, min( max( 1, absint( brev_mod( 'news_max' ) ) ), $size ) );
	$total = count( $events );
	echo '<div class="news" data-news data-size="' . (int) $size . '">';
	echo '<ol class="news-list" aria-label="Prochains événements">';
	foreach ( $events as $i => $ev ) {
		$on = $i < $size;
		echo '<li class="news-item' . ( $on ? '' : ' off' ) . '"' . ( $on ? '' : ' inert aria-hidden="true"' ) . '><div class="news-in">';
		brev_news_card( $ev );
		echo '</div></li>';
	}
	echo '</ol>';
	if ( $total > $size ) {
		echo '<div class="news-nav" hidden>';
		echo '<button type="button" class="news-btn news-prev" aria-label="Événements précédents" disabled><span aria-hidden="true">‹</span></button>';
		echo '<span class="news-count" aria-live="polite"></span>';
		echo '<button type="button" class="news-btn news-next" aria-label="Événements suivants"><span aria-hidden="true">›</span></button>';
		echo '</div>';
	}
	echo '</div>';
}
