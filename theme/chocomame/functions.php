<?php
/**
 * チョコマメ (Choco Mame) theme.
 *
 * Games are added in the admin under "Games". Each game has:
 *   - title (shown large on hover), cover (featured image, wide 1920x620 works best)
 *   - short text (the excerpt)
 *   - English title, English text, status, platform, store link and link text (the "Game details" box)
 * Visitors switch between Japanese and English at the top right (browser language decides the start).
 * Order: the "Order" number in the editor (small first), then newest first.
 * Font and page-load animation: Appearance > Customize > Choco Mame.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CHOCOMAME_VERSION', '1.1.1' );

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

function chocomame_statuses() {
	return array(
		'released' => array( 'ja' => '発売中', 'en' => 'RELEASED', 'label' => 'Released' ),
		'dev'      => array( 'ja' => '開発中', 'en' => 'IN DEVELOPMENT', 'label' => 'In development' ),
		'hold'     => array( 'ja' => '開発休止中', 'en' => 'ON HOLD', 'label' => 'On hold' ),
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
	$label    = get_post_meta( $post->ID, '_chocomame_label', true );
	$text_en  = get_post_meta( $post->ID, '_chocomame_text_en', true );
	$status   = get_post_meta( $post->ID, '_chocomame_status', true );
	$platform = get_post_meta( $post->ID, '_chocomame_platform', true );
	?>
	<p class="description">Cover = "Featured image" (wide, 1920x620 is ideal). Text shown on hover = "Excerpt". Clicking the cover opens the store link.</p>
	<p><label for="chocomame_en"><strong>English title</strong></label><br>
	<input type="text" class="widefat" id="chocomame_en" name="chocomame_en" value="<?php echo esc_attr( $en ); ?>"></p>
	<p><label for="chocomame_text_en"><strong>English text</strong> (shown on hover when the visitor reads in English; the Excerpt is the Japanese one)</label><br>
	<textarea class="widefat" rows="3" id="chocomame_text_en" name="chocomame_text_en"><?php echo esc_textarea( $text_en ); ?></textarea></p>
	<p><label for="chocomame_status"><strong>Status</strong></label><br>
	<select id="chocomame_status" name="chocomame_status">
		<option value="">(not shown)</option>
		<?php foreach ( chocomame_statuses() as $chocomame_key => $chocomame_s ) : ?>
		<option value="<?php echo esc_attr( $chocomame_key ); ?>" <?php selected( $status, $chocomame_key ); ?>><?php echo esc_html( $chocomame_s['label'] . ' / ' . $chocomame_s['ja'] ); ?></option>
		<?php endforeach; ?>
	</select></p>
	<p><label for="chocomame_platform"><strong>Platform</strong></label><br>
	<input type="text" id="chocomame_platform" name="chocomame_platform" value="<?php echo esc_attr( $platform ); ?>" placeholder="PC"></p>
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
	$status = isset( $_POST['chocomame_status'] ) ? sanitize_key( wp_unslash( $_POST['chocomame_status'] ) ) : '';
	update_post_meta( $post_id, '_chocomame_status', array_key_exists( $status, chocomame_statuses() ) ? $status : '' );
	update_post_meta( $post_id, '_chocomame_platform', isset( $_POST['chocomame_platform'] ) ? sanitize_text_field( wp_unslash( $_POST['chocomame_platform'] ) ) : '' );
	update_post_meta( $post_id, '_chocomame_text_en', isset( $_POST['chocomame_text_en'] ) ? sanitize_textarea_field( wp_unslash( $_POST['chocomame_text_en'] ) ) : '' );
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
		if ( ! has_site_icon() ) {
			$chocomame_assets = get_template_directory_uri() . '/assets/';
			echo '<link rel="icon" type="image/png" href="' . esc_url( $chocomame_assets . 'icon.png?v=' . CHOCOMAME_VERSION ) . '">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url( $chocomame_assets . 'icon-180.png?v=' . CHOCOMAME_VERSION ) . '">' . "\n";
		}
		// Language: the visitor's saved choice, else Japanese for Japanese browsers and English for the rest.
		echo "<script>(function(){var l;try{l=localStorage.getItem('chocomame-lang')}catch(e){}if(l!=='ja'&&l!=='en'){l=/^ja/i.test(navigator.language||'')?'ja':'en'}var d=document.documentElement;d.className+=' l-'+l;d.lang=l})();</script>\n";
	}
);

add_action(
	'wp_footer',
	function () {
		echo "<script>document.addEventListener('click',function(e){var b=e.target.closest('[data-lang]');if(!b)return;var l=b.getAttribute('data-lang'),d=document.documentElement;d.classList.remove('l-ja','l-en');d.classList.add('l-'+l);d.lang=l;try{localStorage.setItem('chocomame-lang',l)}catch(x){}});</script>\n";
	}
);
