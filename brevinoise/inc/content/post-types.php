<?php
/**
 * Types de contenu : Festivals, Jeux, Escape Box & accessoires, BD, Adhérents, Points de vente, Newsletters.
 *
 * @package Brevinoise
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'brev_register_types' );
/**
 * Enregistre les types de contenu et leurs champs.
 */
function brev_register_types() {
	$pos = 5;
	foreach ( brev_types() as $k => $t ) {
		$public = ! isset( $t['public'] ) || $t['public'];
		register_post_type(
			$t['pt'],
			array(
				'labels'        => array(
					'name'               => $t['name'],
					'singular_name'      => $t['one'],
					'menu_name'          => $t['name'],
					'add_new'            => 'Ajouter',
					'add_new_item'       => 'Ajouter : ' . $t['one'],
					'edit_item'          => 'Modifier : ' . $t['one'],
					'new_item'           => 'Nouveau : ' . $t['one'],
					'view_item'          => 'Voir',
					'search_items'       => 'Rechercher',
					'not_found'          => 'Aucun élément',
					'not_found_in_trash' => 'Aucun élément dans la corbeille',
					'all_items'          => 'Tous',
					'featured_image'     => $t['img'],
					'set_featured_image' => 'Choisir : ' . strtolower( $t['img'] ),
					'remove_featured_image' => 'Retirer l’image',
					'use_featured_image' => 'Utiliser comme ' . strtolower( $t['img'] ),
				),
				'public'        => $public,
				'show_ui'       => true,
				'has_archive'   => $public ? $t['slug'] : false,
				'rewrite'       => $public ? array( 'slug' => $t['slug'], 'with_front' => false ) : false,
				'menu_icon'     => $t['icon'],
				'menu_position' => $pos++,
				'supports'      => isset( $t['supports'] ) ? $t['supports'] : array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'show_in_rest'  => false,
			)
		);
		foreach ( array_keys( $t['fields'] ) as $f ) {
			register_post_meta(
				$t['pt'],
				'_brev_' . $f,
				array(
					'single'        => true,
					'auth_callback' => function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}

add_filter( 'use_block_editor_for_post_type', 'brev_classic_editor', 10, 2 );
/**
 * Éditeur simple pour nos fiches (titre, description, image, champs).
 *
 * @param bool   $use Utiliser l'éditeur de blocs.
 * @param string $pt  Type.
 * @return bool
 */
function brev_classic_editor( $use, $pt ) {
	return in_array( $pt, wp_list_pluck( brev_types(), 'pt' ), true ) ? false : $use;
}

/**
 * Clé courte d'un type de contenu.
 *
 * @param string $pt Type WordPress.
 * @return string|null
 */
function brev_key_of( $pt ) {
	foreach ( brev_types() as $k => $t ) {
		if ( $t['pt'] === $pt ) {
			return $k;
		}
	}
	return null;
}

add_action( 'add_meta_boxes', 'brev_meta_boxes' );
/**
 * Encadré « Informations » sous la description.
 */
function brev_meta_boxes() {
	foreach ( brev_types() as $k => $t ) {
		add_meta_box( 'brev_fields', 'Informations', 'brev_render_fields', $t['pt'], 'normal', 'high', array( 'key' => $k ) );
	}
}

/**
 * Affiche les champs d'une fiche.
 *
 * @param WP_Post $post Fiche.
 * @param array   $box  Encadré.
 */
function brev_render_fields( $post, $box ) {
	$t = brev_types()[ $box['args']['key'] ];
	wp_nonce_field( 'brev_save_fields', 'brev_fields_nonce' );
	if ( 'newsletter' === $box['args']['key'] ) {
		echo '<p class="description">Une newsletter par mois. Le titre ne sert qu’à la retrouver dans la liste : laissé vide, il devient « Newsletter » suivi du mois.</p>';
	} else {
		echo '<p class="description">La description se tape dans le grand champ au-dessus, l’image se choisit à droite (« ' . esc_html( $t['img'] ) . ' »). Le champ « Ordre » (encadré Attributs) règle l’ordre d’affichage : 0 en premier.</p>';
	}
	echo '<table class="form-table brev-fields"><tbody>';
	foreach ( $t['fields'] as $f => $def ) {
		list( $label, $type, $help ) = $def;
		$val = get_post_meta( $post->ID, '_brev_' . $f, true );
		$id  = 'brev_' . $f;
		if ( isset( $def[3] ) && 'retired' === $def[3] ) {
			/* Ancien champ : affiché pour mémoire s'il est rempli, jamais modifié ni effacé. */
			if ( is_scalar( $val ) && '' !== trim( (string) $val ) ) {
				echo '<tr><th>' . esc_html( $label ) . '</th><td><p><em>' . esc_html( $val ) . '</em></p><p class="description">' . esc_html( $help ) . '</p></td></tr>';
			}
			continue;
		}
		echo '<tr><th><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</label></th><td>';
		if ( 'games' === $type ) {
			$val = array_map( 'intval', (array) $val );
			echo '<div class="brev-checks">';
			foreach ( array( 'jeu', 'escape', 'bd' ) as $gk ) {
				$items = get_posts( array( 'post_type' => brev_types()[ $gk ]['pt'], 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC', 'post_status' => array( 'publish', 'draft' ) ) );
				if ( ! $items ) {
					continue;
				}
				echo '<strong>' . esc_html( brev_types()[ $gk ]['name'] ) . '</strong>';
				foreach ( $items as $it ) {
					printf( '<label><input type="checkbox" name="brev_games[]" value="%d" %s> %s</label>', (int) $it->ID, checked( in_array( (int) $it->ID, $val, true ), true, false ), esc_html( get_the_title( $it ) ) );
				}
			}
			echo '</div>';
		} elseif ( 'gallery' === $type ) {
			$gids = brev_gallery_ids( $post );
			echo '<div class="brev-gallery"><input type="hidden" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( implode( ',', $gids ) ) . '"><ul class="brev-gal-list">';
			foreach ( $gids as $gid ) {
				$src = wp_get_attachment_image_url( $gid, 'thumbnail' );
				if ( $src ) {
					echo '<li data-id="' . (int) $gid . '"><img src="' . esc_url( $src ) . '" alt=""><span class="brev-gal-btns"><button type="button" class="brev-g-left" aria-label="Avancer">◀</button><button type="button" class="brev-g-right" aria-label="Reculer">▶</button><button type="button" class="brev-g-del" aria-label="Retirer">✕</button></span></li>';
				}
			}
			echo '</ul><button type="button" class="button brev-gal-add">Ajouter des images</button></div>';
		} elseif ( 'play' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '"><option value="">Aucun</option>';
			foreach ( brev_nav_games() as $gid => $g ) {
				printf( '<option value="%s" %s>%s (version navigateur)</option>', esc_attr( $gid ), selected( $val, $gid, false ), esc_html( $g['title'] ) );
			}
			echo '</select>';
		} elseif ( 'salekind' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
			foreach ( brev_sale_kinds() as $o => $l ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $o ), selected( $val ? $val : 'distributeur', $o, false ), esc_html( $l['one'] ) );
			}
			echo '</select>';
		} elseif ( 'kind' === $type ) {
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
			foreach ( array( 'Escape Box', 'Accessoire' ) as $o ) {
				printf( '<option %s>%s</option>', selected( $val ? $val : 'Escape Box', $o, false ), esc_html( $o ) );
			}
			echo '</select>';
		} elseif ( 'events' === $type ) {
			brev_render_events_field( $val );
		} elseif ( 'date' === $type ) {
			printf( '<input type="date" id="%s" name="%s" value="%s">', esc_attr( $id ), esc_attr( $id ), esc_attr( brev_clean_date( $val ) ) );
		} elseif ( 'datetime' === $type ) {
			$val = brev_clean_datetime( $val );
			printf(
				'<span class="brev-datetime"><input type="date" id="%1$s" name="%2$s[d]" value="%3$s"> <label>à <input type="time" name="%2$s[t]" value="%4$s" step="900" aria-label="%5$s"></label> <span class="description">(heure facultative)</span></span>',
				esc_attr( $id ),
				esc_attr( $id ),
				esc_attr( substr( $val, 0, 10 ) ),
				esc_attr( (string) substr( $val, 11, 5 ) ),
				esc_attr( $label . ' : heure' )
			);
		} elseif ( 'month' === $type ) {
			/* Liste de mois plutôt qu'un champ « month » : Firefox et Safari pour ordinateur n'en ont pas.
			   Un an en arrière (pour compléter une newsletter passée) et deux ans en avant. */
			$val    = brev_clean_month( $val );
			$months = array();
			$base   = strtotime( current_time( 'Y-m' ) . '-01 12:00:00 UTC' );
			for ( $i = -12; $i <= 24; $i++ ) {
				$months[] = gmdate( 'Y-m', strtotime( ( $i < 0 ? '' : '+' ) . $i . ' months', $base ) );
			}
			if ( $val && ! in_array( $val, $months, true ) ) {
				array_unshift( $months, $val );
			}
			if ( '' === $val && 'post-new.php' === $GLOBALS['pagenow'] ) {
				$val = current_time( 'Y-m' ); // Nouvelle newsletter : le mois en cours par défaut.
			}
			echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '"><option value="">—</option>';
			foreach ( $months as $m ) {
				printf( '<option value="%s" %s>%s</option>', esc_attr( $m ), selected( $val, $m, false ), esc_html( brev_month_label( $m, true ) ) );
			}
			echo '</select>';
		} else {
			printf(
				'<input type="%s" class="large-text" id="%s" name="%s" value="%s"%s>',
				'url' === $type ? 'url' : 'text',
				esc_attr( $id ),
				esc_attr( $id ),
				esc_attr( $val ),
				'url' === $type ? ' placeholder="https://"' : ''
			);
		}
		if ( $help ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post', 'brev_save_fields', 10, 2 );
/**
 * Enregistre les champs d'une fiche.
 *
 * @param int     $post_id Identifiant.
 * @param WP_Post $post    Fiche.
 */
function brev_save_fields( $post_id, $post ) {
	$k = brev_key_of( $post->post_type );
	if ( ! $k || ! isset( $_POST['brev_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['brev_fields_nonce'] ) ), 'brev_save_fields' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( brev_types()[ $k ]['fields'] as $f => $def ) {
		$type = $def[1];
		if ( isset( $def[3] ) && 'retired' === $def[3] ) {
			continue; // Ancien champ : la valeur enregistrée est gardée telle quelle.
		}
		if ( 'games' === $type ) {
			$v = isset( $_POST['brev_games'] ) ? array_values( array_filter( array_map( 'absint', (array) wp_unslash( $_POST['brev_games'] ) ) ) ) : array();
		} elseif ( 'datetime' === $type ) {
			$v = brev_clean_datetime( isset( $_POST[ 'brev_' . $f ] ) ? wp_unslash( $_POST[ 'brev_' . $f ] ) : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		} elseif ( 'events' === $type ) {
			$v = brev_clean_events( isset( $_POST[ 'brev_' . $f ] ) ? wp_unslash( $_POST[ 'brev_' . $f ] ) : array() ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		} else {
			$raw = isset( $_POST[ 'brev_' . $f ] ) ? wp_unslash( $_POST[ 'brev_' . $f ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$raw = is_scalar( $raw ) ? (string) $raw : ''; // Un tableau (formulaire trafiqué) ferait planter PHP 8 plus bas.
			if ( 'url' === $type ) {
				$v = esc_url_raw( trim( (string) $raw ) );
			} elseif ( 'play' === $type ) {
				$v = array_key_exists( $raw, brev_nav_games() ) ? $raw : '';
			} elseif ( 'gallery' === $type ) {
				$v = implode( ',', array_filter( array_map( 'absint', explode( ',', (string) $raw ) ) ) );
			} elseif ( 'salekind' === $type ) {
				$v = array_key_exists( $raw, brev_sale_kinds() ) ? $raw : 'distributeur';
			} elseif ( 'kind' === $type ) {
				$v = 'Accessoire' === $raw ? 'Accessoire' : 'Escape Box';
			} elseif ( 'date' === $type ) {
				$v = brev_clean_date( $raw );
			} elseif ( 'month' === $type ) {
				$v = brev_clean_month( $raw );
			} else {
				$v = sanitize_text_field( $raw );
			}
		}
		update_post_meta( $post_id, '_brev_' . $f, $v );
	}
}

/**
 * Date au format AAAA-MM-JJ (celui du champ date du navigateur), ou vide si elle n'est pas valide.
 *
 * @param mixed $v Valeur.
 * @return string
 */
function brev_clean_date( $v ) {
	$v = trim( is_scalar( $v ) ? (string) $v : '' );
	if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m ) || ! checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) ) {
		return '';
	}
	return $v;
}

/**
 * Date et heure facultative : « AAAA-MM-JJ » ou « AAAA-MM-JJ HH:MM », ou vide si la date n'est pas valide.
 * Accepte aussi le formulaire (array( 'd' => date, 't' => heure )) ; une heure invalide est ignorée.
 *
 * @param mixed $v Valeur.
 * @return string
 */
function brev_clean_datetime( $v ) {
	if ( is_array( $v ) ) {
		$d = isset( $v['d'] ) && is_scalar( $v['d'] ) ? (string) $v['d'] : '';
		$t = isset( $v['t'] ) && is_scalar( $v['t'] ) ? (string) $v['t'] : '';
	} else {
		$v = trim( is_scalar( $v ) ? (string) $v : '' );
		$d = substr( $v, 0, 10 );
		$t = trim( (string) substr( $v, 10 ), " T\t" );
	}
	$d = brev_clean_date( $d );
	if ( ! $d ) {
		return '';
	}
	return preg_match( '/^([01]\d|2[0-3]):([0-5]\d)/', trim( $t ), $m ) ? $d . ' ' . $m[1] . ':' . $m[2] : $d;
}

/**
 * Mois au format AAAA-MM, ou vide s'il n'est pas valide.
 *
 * @param mixed $v Valeur.
 * @return string
 */
function brev_clean_month( $v ) {
	$v = trim( is_scalar( $v ) ? (string) $v : '' );
	if ( ! preg_match( '/^(\d{4})-(\d{2})$/', $v, $m ) || (int) $m[2] < 1 || (int) $m[2] > 12 ) {
		return '';
	}
	return $v;
}

/**
 * Événements d'une newsletter, tels qu'envoyés par le formulaire : chaque ligne est un événement
 * personnalisé (titre, image, date, lieu) ou un festival (son identifiant seulement, le reste est lu dans le festival).
 *
 * @param mixed $rows Lignes du formulaire.
 * @return array
 */
function brev_clean_events( $rows ) {
	$out = array();
	foreach ( is_array( $rows ) ? $rows : array() as $r ) {
		if ( ! is_array( $r ) ) {
			continue;
		}
		$get = function ( $key ) use ( $r ) {
			return isset( $r[ $key ] ) && is_scalar( $r[ $key ] ) ? (string) $r[ $key ] : '';
		};
		if ( 'festival' === $get( 'type' ) ) {
			$fid = absint( $get( 'festival' ) );
			if ( $fid && brev_types()['festival']['pt'] === get_post_type( $fid ) ) {
				$out[] = array( 'type' => 'festival', 'festival' => $fid );
			}
			continue;
		}
		$e = array(
			'type'  => 'custom',
			'title' => sanitize_text_field( $get( 'title' ) ),
			'image' => absint( $get( 'image' ) ),
			'date'  => brev_clean_date( $get( 'date' ) ),
			'place' => sanitize_text_field( $get( 'place' ) ),
		);
		if ( '' !== $e['title'] || $e['image'] ) {
			$out[] = $e;
		}
	}
	return $out;
}

/**
 * Champ « Événements » d'une newsletter : la liste, les boutons d'ajout et les modèles de ligne (admin-newsletter.js).
 *
 * @param mixed $rows Événements enregistrés.
 */
function brev_render_events_field( $rows ) {
	$rows  = is_array( $rows ) ? array_values( $rows ) : array();
	$fests = get_posts(
		array(
			'post_type'   => brev_types()['festival']['pt'],
			'numberposts' => -1,
			'post_status' => array( 'publish', 'draft', 'future' ),
			'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);
	echo '<div class="brev-events" data-next="' . count( $rows ) . '"><ol class="brev-ev-list">';
	foreach ( $rows as $i => $r ) {
		brev_event_row( $i, $r, $fests );
	}
	echo '</ol><p class="brev-ev-adds">';
	echo '<button type="button" class="button brev-ev-add" data-type="custom">+ Ajouter un événement</button> ';
	echo '<button type="button" class="button brev-ev-add" data-type="festival"' . ( $fests ? '' : ' disabled' ) . '>+ Ajouter un festival</button>';
	echo '</p>';
	foreach ( array( 'custom', 'festival' ) as $type ) {
		echo '<template class="brev-ev-tpl-' . esc_attr( $type ) . '">';
		brev_event_row( '__i__', array( 'type' => $type ), $fests );
		echo '</template>';
	}
	echo '</div>';
}

/**
 * Une ligne du champ « Événements ».
 *
 * @param int|string $i     Numéro de la ligne (« __i__ » dans les modèles).
 * @param array      $r     Événement.
 * @param WP_Post[]  $fests Festivals proposés.
 */
function brev_event_row( $i, $r, $fests ) {
	$n    = 'brev_events[' . $i . ']';
	$type = isset( $r['type'] ) && 'festival' === $r['type'] ? 'festival' : 'custom';
	echo '<li class="brev-ev brev-ev-' . esc_attr( $type ) . '"><input type="hidden" name="' . esc_attr( $n . '[type]' ) . '" value="' . esc_attr( $type ) . '">';
	if ( 'festival' === $type ) {
		$fid = isset( $r['festival'] ) ? (int) $r['festival'] : 0;
		echo '<div class="brev-ev-fields"><label><span>Festival</span><select name="' . esc_attr( $n . '[festival]' ) . '"><option value="">— Choisir un festival —</option>';
		foreach ( $fests as $f ) {
			$when = brev_festival_when( $f, false );
			printf( '<option value="%d" %s>%s</option>', (int) $f->ID, selected( $fid, (int) $f->ID, false ), esc_html( get_the_title( $f ) . ( $when ? ' — ' . $when : '' ) . ( 'publish' === $f->post_status ? '' : ' (non publié)' ) ) );
		}
		echo '</select></label><p class="description">Titre, image, date (champs « Début » et « Fin ») et lieu sont repris du festival : le modifier met la newsletter à jour.</p></div>';
	} else {
		$img = ! empty( $r['image'] ) ? wp_get_attachment_image_url( (int) $r['image'], 'medium' ) : '';
		echo '<div class="brev-ev-img"><input type="hidden" class="brev-ev-image" name="' . esc_attr( $n . '[image]' ) . '" value="' . esc_attr( $img ? (int) $r['image'] : '' ) . '">';
		echo '<span class="brev-ev-thumb">' . ( $img ? '<img src="' . esc_url( $img ) . '" alt="">' : 'Pas d’image' ) . '</span>';
		echo '<button type="button" class="button brev-ev-pick">Choisir l’image</button> <button type="button" class="button-link brev-ev-unpick"' . ( $img ? '' : ' hidden' ) . '>Retirer l’image</button></div>';
		echo '<div class="brev-ev-fields">';
		echo '<label><span>Titre</span><input type="text" class="widefat" name="' . esc_attr( $n . '[title]' ) . '" value="' . esc_attr( isset( $r['title'] ) ? $r['title'] : '' ) . '"></label>';
		echo '<label><span>Date (facultatif)</span><input type="date" name="' . esc_attr( $n . '[date]' ) . '" value="' . esc_attr( isset( $r['date'] ) ? brev_clean_date( $r['date'] ) : '' ) . '"></label>';
		echo '<label><span>Lieu (facultatif)</span><input type="text" class="widefat" name="' . esc_attr( $n . '[place]' ) . '" value="' . esc_attr( isset( $r['place'] ) ? $r['place'] : '' ) . '" placeholder="Ex. : St Mars de Coutais – 1 rue Saint Médard"></label>';
		echo '</div>';
	}
	echo '<button type="button" class="button-link brev-ev-del">Retirer de la newsletter</button></li>';
}

add_filter( 'wp_insert_post_data', 'brev_newsletter_title', 10, 2 );
/**
 * Newsletter sans titre : « Newsletter décembre 2026 », d'après le mois choisi.
 *
 * @param array $data    Fiche à enregistrer.
 * @param array $postarr Données envoyées.
 * @return array
 */
function brev_newsletter_title( $data, $postarr ) {
	if ( brev_types()['newsletter']['pt'] !== $data['post_type'] || '' !== trim( $data['post_title'] ) || empty( $postarr['brev_month'] ) ) {
		return $data;
	}
	$m = brev_clean_month( wp_unslash( $postarr['brev_month'] ) );
	if ( $m ) {
		$data['post_title'] = 'Newsletter ' . brev_month_label( $m, true );
	}
	return $data;
}

add_action( 'admin_enqueue_scripts', 'brev_admin_assets' );
/**
 * Petits styles de l'administration.
 */
function brev_admin_assets() {
	wp_enqueue_style( 'brev-admin', BREV_URI . '/assets/css/admin.css', array(), BREV_VERSION );
	$screen = get_current_screen();
	if ( $screen && 'post' === $screen->base && in_array( $screen->post_type, wp_list_pluck( brev_types(), 'pt' ), true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'brev-admin-gallery', BREV_URI . '/assets/js/admin-gallery.js', array( 'jquery' ), BREV_VERSION, true );
		if ( brev_types()['newsletter']['pt'] === $screen->post_type ) {
			wp_enqueue_script( 'brev-admin-newsletter', BREV_URI . '/assets/js/admin-newsletter.js', array( 'jquery' ), BREV_VERSION, true );
		}
	}
}

/* Colonnes « Image » et « Lien » dans les listes. */
add_action(
	'init',
	function () {
		foreach ( brev_types() as $k => $t ) {
			add_filter(
				'manage_' . $t['pt'] . '_posts_columns',
				function ( $cols ) use ( $k ) {
					$new = array();
					foreach ( $cols as $c => $l ) {
						if ( 'title' === $c && 'newsletter' !== $k ) {
							$new['brev_img'] = 'Image';
						}
						$new[ $c ] = $l;
						if ( 'title' === $c && 'newsletter' === $k ) {
							$new['brev_info'] = 'Mois et événements';
						} elseif ( 'title' === $c ) {
							$new['brev_info'] = 'adherent' === $k ? 'Fonction' : ( 'festival' === $k ? 'Date' : 'Lien' );
							$new['menu_order'] = 'Ordre';
						}
					}
					return $new;
				}
			);
			add_action(
				'manage_' . $t['pt'] . '_posts_custom_column',
				function ( $col, $id ) use ( $k ) {
					if ( 'brev_img' === $col ) {
						echo get_the_post_thumbnail( $id, array( 56, 56 ) ) ?: '<span class="brev-noimg">—</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					} elseif ( 'brev_info' === $col && 'newsletter' === $k ) {
						$m = brev_clean_month( get_post_meta( $id, '_brev_month', true ) );
						$n = count( brev_newsletter_events( get_post_meta( $id, '_brev_events', true ) ) );
						echo esc_html( $m ? ucfirst( brev_month_label( $m, true ) ) . ' · ' . sprintf( _n( '%d événement', '%d événements', $n, 'brevinoise' ), $n ) : '— (pas de mois : non affichée)' );
					} elseif ( 'brev_info' === $col && 'festival' === $k ) {
						$v = brev_festival_when( get_post( $id ), false );
						echo esc_html( $v ? $v : '—' );
					} elseif ( 'brev_info' === $col ) {
						$m = 'adherent' === $k ? 'role' : 'link';
						$v = get_post_meta( $id, '_brev_' . $m, true );
						echo 'link' === $m && $v ? '<a href="' . esc_url( $v ) . '" target="_blank" rel="noopener">' . esc_html( wp_parse_url( $v, PHP_URL_HOST ) ) . '</a>' : esc_html( $v ? $v : '—' );
					} elseif ( 'menu_order' === $col ) {
						echo (int) get_post_field( 'menu_order', $id );
					}
				},
				10,
				2
			);
		}
	}
);
