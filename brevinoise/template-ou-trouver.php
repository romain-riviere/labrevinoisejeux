<?php
/**
 * Template Name: Où trouver nos jeux
 *
 * Boutique en ligne, distributeurs et points de vente (physiques et en ligne).
 * Les points de vente se gèrent dans le menu « Points de vente » de l'administration.
 *
 * @package Brevinoise
 */

get_header();
the_post();
brev_pagehead( get_the_title(), brev_mod( 'where_intro' ) );
$shop = brev_mod( 'shop_url' );
?>
<div class="band"><div class="wrap">
	<div class="box shopbox">
		<div>
			<h2><?php echo esc_html( brev_mod( 'where_shop_title' ) ); ?></h2>
			<p><?php echo esc_html( brev_mod( 'where_shop_text' ) ); ?></p>
		</div>
		<?php if ( $shop ) : ?>
			<a class="btn shop" href="<?php echo esc_url( $shop ); ?>" target="_blank" rel="noopener"><?php echo esc_html( brev_mod( 'where_shop_btn' ) ); ?> →</a>
		<?php endif; ?>
	</div>
</div></div>
<?php
$n = 0;
foreach ( brev_sale_kinds() as $key => $label ) :
	$items = brev_sales( $key );
	if ( ! $items ) {
		continue;
	}
	?>
	<div class="band <?php echo ( $n++ % 2 ) ? '' : 'alt-bg'; ?>"><div class="wrap">
		<div class="head"><h2><?php echo esc_html( $label['many'] ); ?></h2></div>
		<div class="contact">
			<?php
			foreach ( $items as $p ) {
				brev_sale_card( $p );
			}
			?>
		</div>
	</div></div>
<?php endforeach; ?>
<?php
get_footer();
