<?php
/* The whole site is one page: the list of games. */
$chocomame_games = new WP_Query(
	array(
		'post_type'      => 'game',
		'posts_per_page' => 100,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
	)
);
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="wrap top">
<h1 class="brand"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_template_directory_uri() . '/assets/logo.png' ); ?>" width="720" height="167" alt="<?php bloginfo( 'name' ); ?>"></a></h1>
</header>
<main class="wrap games">
<?php
$chocomame_i = 0;
while ( $chocomame_games->have_posts() ) :
	$chocomame_games->the_post();
	$chocomame_id    = get_the_ID();
	$chocomame_url   = get_post_meta( $chocomame_id, '_chocomame_url', true );
	$chocomame_en    = get_post_meta( $chocomame_id, '_chocomame_en', true );
	$chocomame_label = get_post_meta( $chocomame_id, '_chocomame_label', true );
	$chocomame_tag   = $chocomame_url ? 'a' : 'div';
	?>
<<?php echo $chocomame_tag; // phpcs:ignore ?> class="tile" style="--i:<?php echo (int) $chocomame_i; ?>"<?php echo $chocomame_url ? ' href="' . esc_url( $chocomame_url ) . '"' : ' tabindex="0"'; ?>>
	<?php the_post_thumbnail( 'full', array( 'alt' => trim( get_the_title() . ' ' . $chocomame_en ) ) ); ?>
<div class="info">
<span class="line" aria-hidden="true"></span>
<h2><?php the_title(); ?></h2>
	<?php if ( $chocomame_en ) : ?>
<span class="en"><?php echo esc_html( $chocomame_en ); ?></span>
	<?php endif; ?>
	<?php if ( has_excerpt() ) : ?>
<p><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>
	<?php if ( $chocomame_url ) : ?>
<span class="go"><?php echo esc_html( $chocomame_label ? $chocomame_label : 'Steam' ); ?> ↗</span>
	<?php endif; ?>
</div>
</<?php echo $chocomame_tag; // phpcs:ignore ?>>
	<?php
	++$chocomame_i;
endwhile;
wp_reset_postdata();
?>
</main>
<footer class="wrap foot">© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></footer>
<?php wp_footer(); ?>
</body>
</html>
