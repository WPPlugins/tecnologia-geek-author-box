<?php
/**
 * Plugin Name:       Tecnologia Geek Author Box
 * Plugin URI:        https://tecnologiageek.com/plugins/
 * Description:       A modern author box by Tecnologia Geek: photo, role, bio and social profiles, custom public name, block and shortcode.
 * Version:           1.1.2
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Tecnologia Geek
 * Author URI:        https://tecnologiageek.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tecnologia-geek-author-box
 *
 * @package TecnologiaGeekAuthorBox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AUTOR_GEEK_VERSION', '1.1.2' );
define( 'AUTOR_GEEK_FILE', __FILE__ );
define( 'AUTOR_GEEK_DIR', plugin_dir_path( __FILE__ ) );
define( 'AUTOR_GEEK_URL', plugin_dir_url( __FILE__ ) );

require_once AUTOR_GEEK_DIR . 'includes/profile-fields.php';
require_once AUTOR_GEEK_DIR . 'includes/box.php';
require_once AUTOR_GEEK_DIR . 'includes/settings.php';

/**
 * Default plugin options.
 *
 * @return array
 */
function autor_geek_default_options() {
	return array(
		'auto_append'    => 1,
		'layout'         => 'tarjeta',
		'accent'         => '#1e6fd9',
		'style_bg'       => 'auto',
		'show_email'     => 0,
		'show_website'   => 1,
		'show_posts_link' => 1,
		'override_name'  => 1,
		'hide_theme_box' => 0,
		'hide_selector'  => '',
		'show_site_logo' => 0,
		'show_credit'    => 0,
	);
}

/**
 * CSS selectors of known theme author boxes, plus the admin's custom one.
 *
 * @return string
 */
function autor_geek_theme_box_selectors() {
	$list = array( '.post_author', '.entry-author', '.author-box', '.post-author-box', '.ast-author-box', '#author-info', '.author-info', '.about-author', '.author-bio-box', '.wpzoom-author-box' );
	$custom = isset( autor_geek_options()['hide_selector'] ) ? trim( (string) autor_geek_options()['hide_selector'] ) : '';
	if ( '' !== $custom ) {
		$list[] = $custom;
	}
	return implode( ',', $list );
}

// Interruptor de sobrescritura: si está encendido, la caja del tema también se
// retira del DOM por script (respaldo cuando el CSS del tema gana en cascada).
// El script se encola como inline script en el pie, nunca impreso a mano.
add_action(
	'wp_enqueue_scripts',
	function () {
		$options = autor_geek_options();
		if ( empty( $options['hide_theme_box'] ) ) {
			return;
		}
		wp_register_script( 'tecnologia-geek-author-box-hide-theme-box', false, array(), AUTOR_GEEK_VERSION, array( 'in_footer' => true ) );
		wp_enqueue_script( 'tecnologia-geek-author-box-hide-theme-box' );
		wp_add_inline_script(
			'tecnologia-geek-author-box-hide-theme-box',
			'(function(){var sel=' . wp_json_encode( autor_geek_theme_box_selectors() ) . ';function kill(){try{document.querySelectorAll(sel).forEach(function(e){e.remove();});}catch(err){}}document.addEventListener(\'DOMContentLoaded\',kill);window.addEventListener(\'load\',kill);setTimeout(kill,1200);})();'
		);
	}
);

/**
 * Get merged plugin options.
 *
 * @return array
 */
function autor_geek_options() {
	$saved = get_option( 'autor_geek_options', array() );
	return array_merge( autor_geek_default_options(), is_array( $saved ) ? $saved : array() );
}

register_activation_hook(
	__FILE__,
	function () {
		if ( false === get_option( 'autor_geek_options', false ) ) {
			add_option( 'autor_geek_options', autor_geek_default_options() );
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'tecnologia-geek-author-box', AUTOR_GEEK_URL . 'assets/css/autor-geek.css', array(), AUTOR_GEEK_VERSION );
		$options = autor_geek_options();
		if ( ! empty( $options['hide_theme_box'] ) ) {
			wp_add_inline_style( 'tecnologia-geek-author-box', autor_geek_theme_box_selectors() . '{display:none !important}' );
		}
	}
);

/**
 * Append the author box at the end of single posts.
 *
 * @param string $content Post content.
 * @return string
 */
function autor_geek_append_box( $content ) {
	$options = autor_geek_options();
	if ( empty( $options['auto_append'] ) ) {
		return $content;
	}
	if ( ! is_single() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$author_id = (int) get_the_author_meta( 'ID' );
	if ( $author_id <= 0 ) {
		return $content;
	}
	return $content . autor_geek_render_box( $author_id );
}
add_filter( 'the_content', 'autor_geek_append_box' );

/**
 * Shortcode: [autor_geek id="3" layout="centrada"]
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function autor_geek_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'id'     => 0,
			'layout' => '',
		),
		$atts,
		'autor_geek'
	);
	$author_id = (int) $atts['id'];
	if ( $author_id <= 0 ) {
		$author_id = (int) get_the_author_meta( 'ID' );
	}
	if ( $author_id <= 0 ) {
		$author_id = (int) get_current_user_id();
	}
	if ( $author_id <= 0 ) {
		return '';
	}
	wp_enqueue_style( 'tecnologia-geek-author-box' );
	return autor_geek_render_box( $author_id, sanitize_key( $atts['layout'] ) );
}
add_shortcode( 'autor_geek', 'autor_geek_shortcode' );
add_shortcode( 'tecnologia_geek_author_box', 'autor_geek_shortcode' );

/**
 * Gutenberg block (server-side rendered).
 */
function autor_geek_register_block() {
	$dir = AUTOR_GEEK_DIR . 'blocks/tecnologia-geek-author-box';
	if ( file_exists( $dir . '/block.json' ) ) {
		register_block_type_from_metadata(
			$dir,
			array(
				'render_callback' => function ( $attributes ) {
					$author_id = isset( $attributes['authorId'] ) ? (int) $attributes['authorId'] : 0;
					if ( $author_id <= 0 ) {
						$author_id = (int) get_the_author_meta( 'ID' );
					}
					if ( $author_id <= 0 ) {
						return '';
					}
					wp_enqueue_style( 'tecnologia-geek-author-box' );
					$layout = isset( $attributes['layout'] ) ? sanitize_key( $attributes['layout'] ) : '';
					return autor_geek_render_box( $author_id, $layout );
				},
			)
		);
	}
}
add_action( 'init', 'autor_geek_register_block' );

/**
 * Public name override: when an author sets a custom public name in their
 * profile (Tecnologia Geek Author Box section), use it everywhere the display name appears.
 */
function autor_geek_public_name( $user_id ) {
	$name = get_user_meta( (int) $user_id, 'ag_nombre_publico', true );
	return is_string( $name ) ? trim( $name ) : '';
}

add_filter(
	'the_author',
	function ( $name ) {
		$options = autor_geek_options();
		if ( empty( $options['override_name'] ) ) {
			return $name;
		}
		$public = autor_geek_public_name( get_the_author_meta( 'ID' ) );
		return '' !== $public ? $public : $name;
	}
);

add_filter(
	'get_the_author_display_name',
	function ( $name, $user_id ) {
		$options = autor_geek_options();
		if ( empty( $options['override_name'] ) ) {
			return $name;
		}
		$public = autor_geek_public_name( $user_id );
		return '' !== $public ? $public : $name;
	},
	10,
	2
);

// Keep the author name consistent in Yoast SEO structured data.
add_filter(
	'wpseo_schema_graph',
	function ( $graph ) {
		$options = autor_geek_options();
		if ( empty( $options['override_name'] ) || ! is_array( $graph ) ) {
			return $graph;
		}
		$author_id = (int) get_the_author_meta( 'ID' );
		if ( $author_id <= 0 ) {
			return $graph;
		}
		$public = autor_geek_public_name( $author_id );
		$user   = get_userdata( $author_id );
		if ( '' === $public || ! $user ) {
			return $graph;
		}
		$same_as = array();
		foreach ( autor_geek_social_networks() as $net => $label ) {
			$u = get_user_meta( $author_id, 'ag_' . $net, true );
			if ( is_string( $u ) && '' !== $u ) {
				$same_as[] = $u;
			}
		}
		if ( ! empty( $user->user_url ) ) {
			$same_as[] = $user->user_url;
		}
		foreach ( $graph as $i => $piece ) {
			if ( isset( $piece['@type'], $piece['name'] ) && 'Person' === $piece['@type'] && $piece['name'] === $user->display_name ) {
				$graph[ $i ]['name'] = $public;
				if ( ! empty( $same_as ) ) {
					$graph[ $i ]['sameAs'] = array_values( array_unique( $same_as ) );
				}
			}
		}
		return $graph;
	}
);
