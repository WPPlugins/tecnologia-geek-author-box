<?php
/**
 * Tecnologia Geek Author Box author box renderer.
 *
 * @package TecnologiaGeekAuthorBox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Inline SVG icon for a social network.
 *
 * @param string $key Network key.
 * @return string SVG markup.
 */
function autor_geek_icon( $key ) {
	$paths = array(
		'facebook'  => 'M13.5 21v-7h2.4l.4-3h-2.8V9.1c0-.9.3-1.5 1.6-1.5h1.3V4.9c-.3 0-1.1-.1-2.1-.1-2.1 0-3.6 1.3-3.6 3.7V11H8.3v3h2.4v7h2.8z',
		'instagram' => 'M12 8.9A3.1 3.1 0 1 0 12 15.1 3.1 3.1 0 0 0 12 8.9zm0-1.7a4.8 4.8 0 1 1 0 9.6 4.8 4.8 0 0 1 0-9.6zm6.3-.3a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0zM12 5.2c-2.2 0-2.5 0-3.4.1a5 5 0 0 0-1.7.3 3.4 3.4 0 0 0-2 2 5 5 0 0 0-.3 1.7c0 .9 0 1.1 0 3.3s0 2.5.1 3.4a5 5 0 0 0 .3 1.7 3.4 3.4 0 0 0 2 2 5 5 0 0 0 1.7.3c.9 0 1.1 0 3.3 0s2.5 0 3.4-.1a5 5 0 0 0 1.7-.3 3.4 3.4 0 0 0 2-2 5 5 0 0 0 .3-1.7c0-.9 0-1.1 0-3.3s0-2.5-.1-3.4a5 5 0 0 0-.3-1.7 3.4 3.4 0 0 0-2-2 5 5 0 0 0-1.7-.3c-.9 0-1.1 0-3.3 0z',
		'x'         => 'M17.8 5h2.7l-6 6.8L21.5 19h-5.5l-4.3-5.6L6.7 19H4l6.4-7.3L3.7 5H9.4l3.9 5.1L17.8 5zm-1 12.7h1.5L8.6 6.4H7L16.8 17.7z',
		'linkedin'  => 'M6.9 8.6H4V20h2.9V8.6zM5.4 7.3a1.7 1.7 0 1 0 0-3.4 1.7 1.7 0 0 0 0 3.4zM9.5 20h2.9v-5.7c0-.3 0-.6.1-.8.2-.6.7-1.2 1.6-1.2 1.1 0 1.6.9 1.6 2.1V20h2.9v-6c0-2.9-1.5-4.2-3.6-4.2-1.7 0-2.4.9-2.9 1.6V8.6H9.5V20z',
		'youtube'   => 'M21.6 8.2a2.5 2.5 0 0 0-1.8-1.8C18.2 6 12 6 12 6s-6.2 0-7.8.4A2.5 2.5 0 0 0 2.4 8.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 3.8 2.5 2.5 0 0 0 1.8 1.8c1.6.4 7.8.4 7.8.4s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-3.8zM10 15.2V8.8L15.5 12 10 15.2z',
		'tiktok'    => 'M16.6 4c.4 2 1.8 3.6 3.9 3.9v3c-1.5 0-2.9-.5-3.9-1.3v6.6a6.1 6.1 0 1 1-6.1-6.1c.3 0 .7 0 1 .1v3.1a3 3 0 1 0 2 2.9V4h3.1z',
		'whatsapp'  => 'M12 3.5a8.5 8.5 0 0 0-7.3 13.2L3.5 21l4.4-1.2A8.5 8.5 0 1 0 12 3.5zm0 15.5c-1.3 0-2.6-.4-3.7-1l-.3-.2-2.6.7.7-2.5-.2-.3A7 7 0 1 1 12 19zm3.9-5.3c-.2-.1-1.3-.6-1.5-.7-.2-.1-.4-.1-.5.1l-.7.9c-.1.2-.3.2-.5.1a5.7 5.7 0 0 1-2.8-2.5c-.2-.4.2-.4.6-1.3.1-.2 0-.4 0-.5l-.7-1.6c-.2-.4-.4-.4-.5-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.1s.9 2.5 1 2.7c.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.6.6.2 1.2.2 1.6.1.5-.1 1.3-.6 1.5-1.2.2-.6.2-1.1.1-1.2 0-.1-.2-.2-.4-.3z',
		'threads'   => 'M12 3.5a8.5 8.5 0 1 0 8.5 8.5 8.5 8.5 0 0 0-8.5-8.5zm3.6 11.4c-.7.9-1.8 1.3-3 1.2-1.6-.1-2.8-1.2-2.8-2.8 0-1.7 1.3-2.9 3.1-2.9.6 0 1.1.1 1.5.3l-.4 1.2c-.3-.2-.7-.3-1.1-.3-1.1 0-1.9.7-1.9 1.7s.7 1.7 1.8 1.7c.8.1 1.4-.2 1.9-.7.5-.6.6-1.4.4-2.4l-.5-2.5 1.3-.3.5 2.6c.3 1.3.1 2.4-.5 2.9z',
		'pinterest' => 'M12 3.5a8.5 8.5 0 0 0-3 16.3c-.1-.7-.2-1.8 0-2.6l1.2-5s-.3-.6-.3-1.5c0-1.4.8-2.4 1.8-2.4.9 0 1.3.6 1.3 1.4 0 .9-.6 2.2-.9 3.4-.2 1 .5 1.9 1.6 1.9 1.9 0 3.3-2 3.3-4.8 0-2.5-1.8-4.3-4.4-4.3a4.6 4.6 0 0 0-4.8 4.6c0 .9.4 1.9.8 2.4.1.1.1.2.1.3l-.3 1.2c0 .2-.2.3-.4.2-1.3-.6-2.1-2.5-2.1-4 0-3.3 2.4-6.3 6.9-6.3 3.6 0 6.4 2.6 6.4 6 0 3.6-2.3 6.5-5.4 6.5-1.1 0-2.1-.6-2.4-1.2l-.7 2.5c-.2.9-.9 2-1.3 2.7A8.5 8.5 0 1 0 12 3.5z',
		'telegram'  => 'M21.9 4.4l-3.1 14.6c-.2 1-.8 1.3-1.7.8l-4.7-3.5-2.3 2.2c-.3.3-.5.5-1 .5l.3-4.9 9-8.1c.4-.3-.1-.5-.6-.2l-11.1 7-4.8-1.5c-1-.3-1.1-1 .2-1.6l18.7-7.2c.9-.3 1.6.2 1.3 1.6z',
		'web'       => 'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zm6.7 6h-2.6a15 15 0 0 0-1.2-3.3A7.5 7.5 0 0 1 18.7 9zM12 4.6c.9 1 1.9 2.5 2.3 4.4H9.7c.4-1.9 1.4-3.4 2.3-4.4zM4.6 13.5H7.2c.1 1 .4 2 .8 2.9a7.6 7.6 0 0 1-3.4-2.9zm.7-4.5a7.5 7.5 0 0 1 3.8-2.7A15 15 0 0 0 7.9 9H5.3zm.7 6h2.6c.3 1.2.7 2.3 1.2 3.3A7.5 7.5 0 0 1 5.3 15zm6 4.4c-.9-1-1.9-2.5-2.3-4.4h4.6c-.4 1.9-1.4 3.4-2.3 4.4zm2.5-6.4H9.5a13 13 0 0 1 0-3h5a13 13 0 0 1 0 3zm.4 5.3c.5-1 .9-2.1 1.2-3.3h2.6a7.5 7.5 0 0 1-3.8 2.7zm1.1-5.8c-.2-1-.5-2-.8-2.9h3.4a7.6 7.6 0 0 1-3.4 2.9z',
		'mail'      => 'M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6zm2 .5V18h14V6.5l-7 5-7-5z',
	);
	if ( ! isset( $paths[ $key ] ) ) {
		return '';
	}
	return '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true" focusable="false"><path d="' . $paths[ $key ] . '"/></svg>';
}

/**
 * Author photo URL: custom photo from the profile, else the WP avatar.
 *
 * @param int $user_id Author ID.
 * @return string
 */
function autor_geek_photo_url( $user_id ) {
	$photo_id = (int) get_user_meta( $user_id, 'ag_foto_id', true );
	if ( $photo_id > 0 ) {
		$src = wp_get_attachment_image_src( $photo_id, 'medium' );
		if ( $src ) {
			return $src[0];
		}
	}
	$avatar = get_avatar_url( $user_id, array( 'size' => 300 ) );
	return $avatar ? $avatar : '';
}

/**
 * Render the author box.
 *
 * @param int    $user_id Author ID.
 * @param string $layout  Optional layout override: tarjeta|centrada|compacta.
 * @return string HTML.
 */
function autor_geek_render_box( $user_id, $layout = '' ) {
	$user = get_userdata( (int) $user_id );
	if ( ! $user ) {
		return '';
	}
	$options = autor_geek_options();
	if ( '' === $layout || ! in_array( $layout, array( 'tarjeta', 'centrada', 'compacta', 'revista', 'minimal' ), true ) ) {
		$layout = $options['layout'];
	}
	$public = autor_geek_public_name( $user->ID );
	$name   = '' !== $public ? $public : $user->display_name;
	$role   = get_user_meta( $user->ID, 'ag_cargo', true );
	$bio    = get_user_meta( $user->ID, 'description', true );
	$photo  = autor_geek_photo_url( $user->ID );
	$accent = preg_match( '/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', (string) $options['accent'] ) ? $options['accent'] : '#1e6fd9';

	$links = array();
	foreach ( autor_geek_social_networks() as $key => $label ) {
		$url = get_user_meta( $user->ID, 'ag_' . $key, true );
		if ( is_string( $url ) && '' !== $url ) {
			$links[] = '<a class="ag-social ag-' . esc_attr( $key ) . '" href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( $label ) . '">' . autor_geek_icon( $key ) . '</a>';
		}
	}
	if ( ! empty( $options['show_website'] ) && ! empty( $user->user_url ) ) {
		$links[] = '<a class="ag-social ag-web" href="' . esc_url( $user->user_url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr__( 'Website', 'tecnologia-geek-author-box' ) . '">' . autor_geek_icon( 'web' ) . '</a>';
	}
	if ( ! empty( $options['show_email'] ) && ! empty( $user->user_email ) ) {
		$links[] = '<a class="ag-social ag-mail" href="mailto:' . esc_attr( $user->user_email ) . '" aria-label="' . esc_attr__( 'Email', 'tecnologia-geek-author-box' ) . '">' . autor_geek_icon( 'mail' ) . '</a>';
	}

	$bg    = isset( $options['style_bg'] ) && in_array( $options['style_bg'], array( 'auto', 'claro', 'oscuro' ), true ) ? $options['style_bg'] : 'auto';
	$html  = '<aside class="ag-box ag-layout-' . esc_attr( $layout ) . ' ag-bg-' . esc_attr( $bg ) . '" style="--ag-accent:' . esc_attr( $accent ) . '">';
	if ( '' !== $photo ) {
		$html .= '<img class="ag-photo" src="' . esc_url( $photo ) . '" alt="' . esc_attr( $name ) . '" width="96" height="96" loading="lazy">';
	}
	$html .= '<div class="ag-info">';
	$html .= '<p class="ag-name">' . esc_html( $name ) . '</p>';
	if ( is_string( $role ) && '' !== $role ) {
		$html .= '<p class="ag-role">' . esc_html( $role ) . '</p>';
	}
	if ( is_string( $bio ) && '' !== $bio ) {
		$html .= '<p class="ag-bio">' . esc_html( $bio ) . '</p>';
	}
	if ( ! empty( $links ) ) {
		$html .= '<p class="ag-socials">' . implode( '', $links ) . '</p>';
	}
	if ( 'minimal' === $layout ) {
		// Barra mínima: sin bio ni enlace de entradas; nombre y cargo en una línea.
		$html = '<aside class="ag-box ag-layout-minimal ag-bg-' . esc_attr( $bg ) . '" style="--ag-accent:' . esc_attr( $accent ) . '">';
		if ( '' !== $photo ) {
			$html .= '<img class="ag-photo" src="' . esc_url( $photo ) . '" alt="' . esc_attr( $name ) . '" width="44" height="44" loading="lazy">';
		}
		$html .= '<p class="ag-name">' . esc_html( $name );
		if ( is_string( $role ) && '' !== $role ) {
			$html .= ' <span class="ag-role-inline">· ' . esc_html( $role ) . '</span>';
		}
		$html .= '</p>';
		if ( ! empty( $links ) ) {
			$html .= '<p class="ag-socials">' . implode( '', $links ) . '</p>';
		}
		$html .= autor_geek_box_footer( $options, true );
		$html .= '</aside>';
		return $html;
	}
	if ( ! empty( $options['show_posts_link'] ) ) {
		$html .= '<p class="ag-more"><a href="' . esc_url( get_author_posts_url( $user->ID ) ) . '">' . esc_html__( 'View all posts', 'tecnologia-geek-author-box' ) . '</a></p>';
	}
	$html .= '</div>';
	$html .= autor_geek_box_footer( $options );
	$html .= '</aside>';
	return $html;
}

/**
 * Box footer: the optional credit line (an opt-in setting, off by default)
 * and, optionally, the site logo.
 *
 * @param array $options Plugin options.
 * @param bool  $mini    True for the minimal bar (credit only, no logo).
 * @return string HTML.
 */
function autor_geek_box_footer( $options, $mini = false ) {
	$credit = '';
	if ( ! empty( $options['show_credit'] ) ) {
		$credit = '<span class="ag-credit">' . esc_html__( 'Author box by', 'tecnologia-geek-author-box' ) . ' <a href="https://tecnologiageek.com/plugins/" target="_blank" rel="noopener">Tecnologia Geek</a></span>';
	}
	if ( $mini ) {
		return $credit;
	}
	$logo = '';
	if ( ! empty( $options['show_site_logo'] ) ) {
		$logo_id = (int) get_theme_mod( 'custom_logo' );
		if ( $logo_id > 0 ) {
			$src = wp_get_attachment_image_src( $logo_id, 'thumbnail' );
			if ( $src ) {
				$logo = '<img class="ag-logo" src="' . esc_url( $src[0] ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" loading="lazy">';
			}
		}
	}
	if ( '' === $credit && '' === $logo ) {
		return '';
	}
	return '<div class="ag-foot">' . $credit . $logo . '</div>';
}
