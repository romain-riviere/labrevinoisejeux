<?php
/**
 * Modèle de secours : articles, pages, recherche, page introuvable.
 *
 * @package Brevinoise
 */

get_header();
if ( is_404() ) {
	brev_pagehead( 'Page introuvable', 'Cette page n’existe pas ou a été déplacée.' );
	echo '<div class="band"><div class="wrap"><a class="btn" href="' . esc_url( home_url( '/' ) ) . '">Retour à l’accueil</a></div></div>';
} elseif ( is_singular() ) {
	the_post();
	brev_pagehead( get_the_title() );
	echo '<div class="band"><div class="wrap prose">';
	if ( has_post_thumbnail() && ! is_page() ) {
		the_post_thumbnail( 'large', array( 'class' => 'single-img' ) );
	}
	$k = brev_key_of( get_post_type() );
	if ( $k ) {
		$p = get_post();
		if ( get_post_meta( $p->ID, '_brev_role', true ) ) {
			echo '<p><b>' . esc_html( get_post_meta( $p->ID, '_brev_role', true ) ) . '</b></p>';
		}
		if ( get_post_meta( $p->ID, '_brev_date', true ) ) {
			echo '<p><b>' . esc_html( get_post_meta( $p->ID, '_brev_date', true ) ) . '</b><br>' . esc_html( get_post_meta( $p->ID, '_brev_place', true ) ) . '</p>';
		}
	}
	the_content();
	if ( 'adherent' === $k ) {
		$names = brev_linked_names( get_post() );
		if ( $names ) {
			echo '<p class="plbl">Jeux et projets</p><ul class="pgames"><li>' . implode( '</li><li>', array_map( 'esc_html', $names ) ) . '</li></ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
	}
	if ( $k ) {
		$link = get_post_meta( get_the_ID(), '_brev_link', true );
		if ( in_array( $k, array( 'jeu', 'escape', 'bd' ), true ) ) {
			$link = brev_where_url();
		}
		$play = brev_play_url( get_post() );
		echo '<p class="cbtns">';
		if ( $link ) {
			if ( 'adherent' === $k ) {
				$label = get_post_meta( get_the_ID(), '_brev_link_label', true );
				$label = $label ? $label : 'Visiter le site';
			} else {
				$label = 'festival' === $k ? 'En savoir plus' : brev_mod( 'item_btn' );
			}
			echo '<a class="' . ( 'festival' === $k || 'adherent' === $k ? 'btn' : 'btn shop' ) . '" href="' . esc_url( $link ) . '"' . ( in_array( $k, array( 'jeu', 'escape', 'bd' ), true ) ? '' : ' target="_blank" rel="noopener"' ) . '>' . esc_html( $label ) . ' →</a>';
		}
		if ( $play ) {
			echo '<a class="btn play" href="' . esc_url( $play ) . '">▶ ' . esc_html( brev_mod( 'play_btn' ) ) . '</a>';
		}
		echo '<a class="btn alt" href="' . esc_url( get_post_type_archive_link( get_post_type() ) ) . '">← ' . esc_html( brev_mod( 'title_' . $k ) ) . '</a></p>';
	}
	echo '</div></div>';
} else {
	brev_pagehead( is_search() ? 'Recherche : ' . get_search_query() : get_bloginfo( 'name' ) );
	echo '<div class="band"><div class="wrap prose">';
	if ( ! have_posts() ) {
		echo '<p>Aucun résultat.</p>';
	}
	while ( have_posts() ) {
		the_post();
		echo '<article class="entry"><h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>' . wp_kses_post( get_the_excerpt() ) . '</article>';
	}
	the_posts_pagination();
	echo '</div></div>';
}
get_footer();
