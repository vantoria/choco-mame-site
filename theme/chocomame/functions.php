<?php
/**
 * チョコマメ (Choco Mame) theme.
 *
 * Games are added in the admin under "Games". Each game has:
 *   - title (shown large on hover), cover (featured image, wide 1920x620 works best)
 *   - short text (the excerpt)
 *   - English title, store link and link text (the "Game details" box)
 * Order: the "Order" number in the editor (small first), then newest first.
 * Font and page-load animation: Appearance > Customize > Choco Mame.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHOCOMAME_VERSION', '1.0.0' );

function chocomame_fonts() {
	return array(
		'zen-antique' => array( 'label' => 'Zen Antique', 'google' => 'Zen+Antique', 'stack' => "'Zen Antique',serif", 'weight' => 400 ),
		'zen-kaku'    => array( 'label' => 'Zen Kaku Gothic', 'google' => 'Zen+Kaku+Gothic+New:wght@500;900', 'stack' => "'Zen Kaku Gothic New',sans-serif", 'weight' => 900 ),
		'noto-serif'  => array( 'label' => 'Noto Serif', 'google' => 'Noto+Serif+JP:wght@500;800', 'stack' => "'Noto Serif JP',serif", 'weight' => 800 ),
		'dotgothic'   => array( 'label' => 'DotGothic (pixel)', 'google' => 'DotGothic16', 'stack' => "'DotGothic16',sans-serif", 'weight' => 400 ),
		'shippori'    => array( 'label' => 'Shippori Mincho', 'google' => 'Shippori+Mincho:wght@500;800', 'stack' => "'Shippori Mincho',serif", 'weight' => 800 ),
	);
}

function chocomame_animations() {
	return array(
		'line'   => 'Red line',
		'rise'   => 'Rise',
		'lights' => 'Lights (flicker on)',
		'none'   => 'No animation',
	);
}

function chocomame_font() {
	$fonts = chocomame_fonts();
	$key   = get_theme_mod( 'chocomame_font', 'zen-antique' );
	return isset( $fonts[ $key ] ) ? $fonts[ $key ] : $fonts['zen-antique'];
}

function chocomame_animation() {
	$key = get_theme_mod( 'chocomame_animation', 'line' );
	return array_key_exists( $key, chocomame_animations() ) ? $key : 'line';
}

function chocomame_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'chocomame_setup' );

function chocomame_register_content() {
	register_post_type(
		'game',
		array(
			'labels'              => array(
				'name'          => 'Games',
				'singular_name' => 'Game',
				'add_new_item'  => 'Add game',
				'edit_item'     => 'Edit game',
				'all_items'     => 'All games',
			),
			'public'              => true,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_in_rest'        => true,
			'menu_position'       => 5,
			'menu_icon'           => 'dashicons-games',
			'supports'            => array( 'title', 'thumbnail', 'excerpt', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'chocomame_register_content' );

function chocomame_assets() {
	$font = chocomame_font();
	wp_enqueue_style( 'chocomame-font', 'https://fonts.googleapis.com/css2?family=' . $font['google'] . '&display=swap', array(), null );
	wp_enqueue_style( 'chocomame', get_stylesheet_uri(), array( 'chocomame-font' ), CHOCOMAME_VERSION );
	wp_add_inline_style( 'chocomame', ':root{--f:' . $font['stack'] . ';--hw:' . (int) $font['weight'] . '}' );
}
add_action( 'wp_enqueue_scripts', 'chocomame_assets' );

function chocomame_body_class( $classes ) {
	$anim = chocomame_animation();
	if ( 'none' !== $anim ) {
		$classes[] = 'a-' . $anim;
	}
	return $classes;
}
add_filter( 'body_class', 'chocomame_body_class' );

/* ---------- game details box ---------- */

function chocomame_add_meta_box() {
	add_meta_box( 'chocomame_game', 'Game details', 'chocomame_render_meta_box', 'game', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'chocomame_add_meta_box' );

function chocomame_render_meta_box( $post ) {
	wp_nonce_field( 'chocomame_save_game', 'chocomame_game_nonce' );
	$en    = get_post_meta( $post->ID, '_chocomame_en', true );
	$url   = get_post_meta( $post->ID, '_chocomame_url', true );
	$label = get_post_meta( $post->ID, '_chocomame_label', true );
	?>
	<p class="description">Cover = "Featured image" (wide, 1920x620 is ideal). Text shown on hover = "Excerpt". Clicking the cover opens the store link.</p>
	<p><label for="chocomame_en"><strong>English title</strong></label><br>
	<input type="text" class="widefat" id="chocomame_en" name="chocomame_en" value="<?php echo esc_attr( $en ); ?>"></p>
	<p><label for="chocomame_url"><strong>Store link</strong></label><br>
	<input type="url" class="widefat" id="chocomame_url" name="chocomame_url" value="<?php echo esc_attr( $url ); ?>" placeholder="https://store.steampowered.com/app/..."></p>
	<p><label for="chocomame_label"><strong>Link text</strong></label><br>
	<input type="text" id="chocomame_label" name="chocomame_label" value="<?php echo esc_attr( $label ); ?>" placeholder="Steam"></p>
	<?php
}

function chocomame_save_game( $post_id ) {
	if ( ! isset( $_POST['chocomame_game_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['chocomame_game_nonce'] ) ), 'chocomame_save_game' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_chocomame_en', isset( $_POST['chocomame_en'] ) ? sanitize_text_field( wp_unslash( $_POST['chocomame_en'] ) ) : '' );
	update_post_meta( $post_id, '_chocomame_url', isset( $_POST['chocomame_url'] ) ? esc_url_raw( wp_unslash( $_POST['chocomame_url'] ) ) : '' );
	update_post_meta( $post_id, '_chocomame_label', isset( $_POST['chocomame_label'] ) ? sanitize_text_field( wp_unslash( $_POST['chocomame_label'] ) ) : '' );
}
add_action( 'save_post_game', 'chocomame_save_game' );

/* ---------- Customizer ---------- */

function chocomame_sanitize_font( $value ) {
	return array_key_exists( $value, chocomame_fonts() ) ? $value : 'zen-antique';
}

function chocomame_sanitize_animation( $value ) {
	return array_key_exists( $value, chocomame_animations() ) ? $value : 'line';
}

function chocomame_customize( $wp_customize ) {
	$wp_customize->add_section( 'chocomame', array( 'title' => 'Choco Mame', 'priority' => 20 ) );

	$wp_customize->add_setting( 'chocomame_font', array( 'default' => 'zen-antique', 'sanitize_callback' => 'chocomame_sanitize_font' ) );
	$wp_customize->add_control(
		'chocomame_font',
		array(
			'section' => 'chocomame',
			'type'    => 'select',
			'label'   => 'Font',
			'choices' => wp_list_pluck( chocomame_fonts(), 'label' ),
		)
	);

	$wp_customize->add_setting( 'chocomame_animation', array( 'default' => 'line', 'sanitize_callback' => 'chocomame_sanitize_animation' ) );
	$wp_customize->add_control(
		'chocomame_animation',
		array(
			'section' => 'chocomame',
			'type'    => 'select',
			'label'   => 'Page-load animation',
			'choices' => chocomame_animations(),
		)
	);
}
add_action( 'customize_register', 'chocomame_customize' );

/* Tab icon from the theme, unless one is set under Settings > General. */
add_action(
	'wp_head',
	function () {
		echo '<meta name="theme-color" content="#0a0a0c">' . "\n";
	}
);
