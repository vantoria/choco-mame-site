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
<div class="lang"><button type="button" data-lang="ja">日本語</button><button type="button" data-lang="en">EN</button></div>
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
	$chocomame_ja    = get_the_title();
	$chocomame_text  = has_excerpt() ? get_the_excerpt() : '';
	$chocomame_ten   = get_post_meta( $chocomame_id, '_chocomame_text_en', true );
	$chocomame_plat  = get_post_meta( $chocomame_id, '_chocomame_platform', true );
	$chocomame_st    = get_post_meta( $chocomame_id, '_chocomame_status', true );
	$chocomame_sts   = chocomame_statuses();
	$chocomame_st    = isset( $chocomame_sts[ $chocomame_st ] ) ? $chocomame_st : '';
	if ( ! $chocomame_ten ) {
		$chocomame_ten = $chocomame_text;
	}
	?>
<<?php echo $chocomame_tag; // phpcs:ignore ?> class="tile" style="--i:<?php echo (int) $chocomame_i; ?>"<?php echo $chocomame_url ? ' href="' . esc_url( $chocomame_url ) . '"' : ' tabindex="0"'; ?>>
<div class="art">
	<?php the_post_thumbnail( 'full', array( 'alt' => trim( $chocomame_ja . ' ' . $chocomame_en ) ) ); ?>
</div>
<div class="info">
<span class="line" aria-hidden="true"></span>
	<?php if ( $chocomame_en ) : ?>
<h2><span class="t-ja"><?php echo esc_html( $chocomame_ja ); ?></span><span class="t-en"><?php echo esc_html( $chocomame_en ); ?></span></h2>
<span class="en"><span class="t-ja"><?php echo esc_html( $chocomame_en ); ?></span><span class="t-en" lang="ja"><?php echo esc_html( $chocomame_ja ); ?></span></span>
	<?php else : ?>
<h2><?php echo esc_html( $chocomame_ja ); ?></h2>
	<?php endif; ?>
	<?php if ( $chocomame_text ) : ?>
<p><span class="t-ja"><?php echo esc_html( $chocomame_text ); ?></span><span class="t-en"><?php echo esc_html( $chocomame_ten ); ?></span></p>
	<?php endif; ?>
</div>
	<?php if ( $chocomame_st || $chocomame_plat ) : ?>
<span class="status<?php echo $chocomame_st ? ' s-' . esc_attr( $chocomame_st ) : ''; ?>">
		<?php if ( $chocomame_st ) : ?>
<i class="dot" aria-hidden="true"></i><span class="t-ja"><?php echo esc_html( $chocomame_sts[ $chocomame_st ]['ja'] ); ?></span><span class="t-en"><?php echo esc_html( $chocomame_sts[ $chocomame_st ]['en'] ); ?></span>
		<?php endif; ?>
		<?php if ( $chocomame_st && $chocomame_plat ) : ?>
<span aria-hidden="true">·</span>
		<?php endif; ?>
		<?php if ( $chocomame_plat ) : ?>
<span><?php echo esc_html( $chocomame_plat ); ?></span>
		<?php endif; ?>
</span>
	<?php endif; ?>
	<?php if ( $chocomame_url ) : ?>
<span class="go"><?php echo esc_html( $chocomame_label ? $chocomame_label : 'Steam' ); ?> ↗</span>
	<?php endif; ?>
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
