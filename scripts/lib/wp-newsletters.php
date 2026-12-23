<?php
/**
 * Test : newsletters de l'accueil (wp eval-file), saisies après la mise à jour.
 *
 * Type ajouté en 1.6.0, inconnu des versions publiées avant : créé ici comme le ferait
 * un administrateur, avec les images de démonstration du thème (demo/img) et les festivals de la démo.
 *   - mois précédent, mois en cours, mois suivant et dans trois mois (le mois vide entre les deux est sauté) ;
 *   - événements personnalisés avec ou sans date, image et lieu ;
 *   - festivals ajoutés à la newsletter, puis modifiés : la newsletter doit suivre ;
 *   - une newsletter sans mois, qui ne doit pas apparaître.
 * Affiche, vérifiés par test-wp.sh : le nom du mois en cours (« Décembre 2026 »), puis la date complète
 * d'un festival rempli avec les champs Début et Fin (« Dim. 6 et lun. 7 décembre 2026, 10 h – 18 h »).
 */

if ( ! function_exists( 'brev_newsletters' ) || ! isset( brev_types()['newsletter'] ) ) {
	WP_CLI::error( 'Type « newsletter » absent : le thème installé est antérieur à 1.6.0.' );
}

$mois = function ( $n ) {
	return gmdate( 'Y-m', strtotime( ( $n < 0 ? '' : '+' ) . $n . ' months', strtotime( current_time( 'Y-m' ) . '-01 12:00:00 UTC' ) ) );
};
$festival = function ( $titre ) {
	$f = get_posts( array( 'post_type' => 'brev_festival', 'title' => $titre, 'numberposts' => 1 ) );
	if ( ! $f ) {
		WP_CLI::error( 'Festival « ' . $titre . ' » introuvable (contenu de démonstration).' );
	}
	return (int) $f[0]->ID;
};
$image = function ( $fichier ) {
	return brev_demo_image( $fichier, 'Newsletter : ' . $fichier );
};
$perso = function ( $titre, $img, $date, $lieu ) use ( $image ) {
	return array( 'type' => 'custom', 'title' => $titre, 'image' => $img ? $image( $img ) : 0, 'date' => $date, 'place' => $lieu );
};
$newsletter = function ( $titre, $m, $events ) {
	$id = wp_insert_post( array( 'post_type' => 'brev_newsletter', 'post_status' => 'publish', 'post_title' => $titre ) );
	if ( ! $id || is_wp_error( $id ) ) {
		WP_CLI::error( 'Newsletter « ' . $titre . ' » non créée.' );
	}
	update_post_meta( $id, '_brev_month', $m );
	update_post_meta( $id, '_brev_events', $events );
};

$ruffiac = $festival( 'Fête du Jeu de Ruffiac (56)' );
$ambazac = $festival( 'Ambazac terre de jeux (87)' );
$forum   = $festival( 'Forum des assos de Saint-Mars-de-Coutais (44)' );
$m0      = $mois( 0 );
update_post_meta( $ruffiac, '_brev_start', $m0 . '-06 10:00' );
update_post_meta( $ruffiac, '_brev_end', $m0 . '-07 18:00' );
update_post_meta( $ambazac, '_brev_start', $m0 . '-20' );

$newsletter(
	'Newsletter du mois précédent',
	$mois( -1 ),
	array(
		$perso( 'Marché ludique', 'forum.webp', $mois( -1 ) . '-12', 'Place de la Marne, Saint-Brevin-les-Pins' ),
		$perso( 'Dédicace LaboTV', 'labotv.webp', $mois( -1 ) . '-19', 'Librairie du Pays de Retz' ),
	)
);
$newsletter(
	'Newsletter du mois TEST',
	$m0,
	array(
		$perso( 'Sans date TEST', 'escape.webp', '', 'Saint-Brevin-les-Pins' ),
		$perso( 'Après-midi jeux TEST', 'setting.webp', $m0 . '-10', 'Médiathèque, Saint-Brevin-les-Pins' ),
		array( 'type' => 'festival', 'festival' => $ruffiac ),
		array( 'type' => 'festival', 'festival' => $ambazac ),
		$perso( 'Soirée jeux sans image TEST', '', $m0 . '-24', '17 avenue de la Prinais, Saint-Brevin-les-Pins' ),
		$perso( 'Tournoi Surf and Cats', 'surf.webp', $m0 . '-27', '' ),
	)
);
$newsletter(
	'Newsletter du mois suivant',
	$mois( 1 ),
	array(
		$perso( 'Une Histoire Extraordinaire en promotion', 'uhe25.webp', '', '' ),
		array( 'type' => 'festival', 'festival' => $forum ),
		$perso( 'Parc de la Guérivière', 'gueriviere.webp', $mois( 1 ) . '-14', 'Villeneuve-en-Retz' ),
	)
);
$newsletter( 'Newsletter dans trois mois', $mois( 3 ), array( $perso( 'Pépino, tome 3', 'pepino.webp', $mois( 3 ) . '-05', 'Saint-Brevin-les-Pins' ) ) );
$newsletter( 'Newsletter sans mois', '', array( $perso( 'Orphelin TEST', 'impro.webp', '', 'Ne doit pas apparaître' ) ) );

/* Un festival modifié après coup : la newsletter doit afficher son nouveau lieu. */
update_post_meta( $ruffiac, '_brev_place', 'Lieu modifié TEST' );

echo ucfirst( brev_month_label( $m0, true ) ), "\n", brev_festival_when( $ruffiac ), "\n";
