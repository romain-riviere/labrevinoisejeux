<?php
/**
 * Test : événements de la newsletter de l'accueil (wp eval-file), saisis après la mise à jour.
 *
 * Type ajouté en 1.6.0, inconnu des versions publiées avant : créé ici comme le ferait
 * un administrateur, avec les images de démonstration du thème (demo/img).
 * Dates calculées à partir d'aujourd'hui, pour que l'accueil montre toujours :
 *   - 6 événements dans les 31 prochains jours (dont un en cours) : 5 affichés au départ ;
 *   - 3 événements plus lointains, atteints avec le bouton « suivants » ;
 *   - un événement passé et un sans date, qui ne doivent pas apparaître.
 * Les titres marqués TEST sont vérifiés par test-wp.sh.
 */

if ( ! function_exists( 'brev_demo_post' ) || ! isset( brev_types()['evenement'] ) ) {
	WP_CLI::error( 'Type « evenement » absent : le thème installé est antérieur à 1.6.0.' );
}

$jour = function ( $n ) {
	return gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . ' 12:00:00 UTC' ) + $n * DAY_IN_SECONDS );
};

$evenements = array(
	array( 'title' => 'Événement passé TEST', 'img' => 'impro.webp', 'start' => $jour( -12 ), 'end' => $jour( -10 ), 'place' => 'Ne doit pas apparaître' ),
	array( 'title' => 'Événement sans date TEST', 'img' => 'escape.webp', 'place' => 'Ne doit pas apparaître' ),
	array( 'title' => 'Marché ludique TEST', 'img' => 'forum.webp', 'start' => $jour( -1 ), 'end' => $jour( 1 ), 'hours' => '10 h – 19 h', 'place' => 'Place de la Marne, Saint-Brevin-les-Pins' ),
	array( 'title' => 'Après-midi jeux à la médiathèque', 'img' => 'setting.webp', 'start' => $jour( 3 ), 'hours' => '14 h – 18 h', 'place' => 'Médiathèque, Saint-Brevin-les-Pins' ),
	array( 'title' => 'Fête du Jeu de Ruffiac (56)', 'img' => 'ruffiac.webp', 'start' => $jour( 9 ), 'end' => $jour( 10 ), 'hours' => '10 h – 18 h', 'place' => 'Salle polyvalente, Ruffiac', 'link' => 'https://exemple.test/ruffiac' ),
	array( 'title' => 'Tournoi Surf and Cats', 'img' => 'surf.webp', 'start' => $jour( 17 ), 'hours' => '15 h', 'place' => 'Saint-Mars-de-Coutais' ),
	array( 'title' => 'Dédicace LaboTV', 'img' => 'labotv.webp', 'start' => $jour( 23 ), 'hours' => '10 h – 12 h', 'place' => 'Librairie du Pays de Retz' ),
	array( 'title' => 'Sixième événement du mois TEST', 'img' => 'uhe25.webp', 'start' => $jour( 27 ), 'place' => 'Caché au départ : 5 événements au maximum' ),
	array( 'title' => 'Ambazac terre de jeux (87)', 'img' => 'ambazac.webp', 'start' => $jour( 40 ), 'end' => $jour( 41 ), 'place' => 'Rue Anna Beillot, Ambazac', 'link' => 'https://exemple.test/ambazac' ),
	array( 'title' => 'Parc de la Guérivière (44)', 'img' => 'gueriviere.webp', 'start' => $jour( 55 ), 'hours' => '14 h – 17 h', 'place' => 'Villeneuve-en-Retz' ),
	array( 'title' => 'Soirée jeux de l’association', 'start' => $jour( 75 ), 'hours' => '20 h 30', 'place' => '17 avenue de la Prinais, Saint-Brevin-les-Pins' ),
);

$n = 0;
foreach ( $evenements as $i => $a ) {
	if ( brev_demo_post( 'evenement', $a + array( 'desc' => 'Événement de test.' ), $i ) ) {
		$n++;
	}
}
if ( count( $evenements ) !== $n ) {
	WP_CLI::error( 'Événements créés : ' . $n . ' sur ' . count( $evenements ) );
}
WP_CLI::success( $n . ' événements de newsletter créés.' );
