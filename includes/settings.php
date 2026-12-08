<?php
/**
 * Tecnologia Geek Author Box settings page (Settings → Tecnologia Geek Author Box).
 *
 * @package TecnologiaGeekAuthorBox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Tecnologia Geek Author Box', 'tecnologia-geek-author-box' ),
			__( 'Tecnologia Geek Author Box', 'tecnologia-geek-author-box' ),
			'manage_options',
			'tecnologia-geek-author-box',
			'autor_geek_settings_page'
		);
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'autor_geek_group',
			'autor_geek_options',
			array(
				'type'              => 'array',
				'sanitize_callback' => 'autor_geek_sanitize_options',
				'default'           => autor_geek_default_options(),
			)
		);
	}
);

/**
 * Sanitize the options array.
 *
 * @param mixed $input Raw input.
 * @return array
 */
function autor_geek_sanitize_options( $input ) {
	$defaults = autor_geek_default_options();
	$out      = $defaults;
	if ( ! is_array( $input ) ) {
		return $out;
	}
	foreach ( array( 'auto_append', 'show_email', 'show_website', 'show_posts_link', 'override_name', 'hide_theme_box', 'show_site_logo', 'show_credit' ) as $key ) {
		$out[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
	}
	if ( isset( $input['style_bg'] ) && in_array( $input['style_bg'], array( 'auto', 'claro', 'oscuro' ), true ) ) {
		$out['style_bg'] = $input['style_bg'];
	}
	if ( isset( $input['layout'] ) && in_array( $input['layout'], array( 'tarjeta', 'centrada', 'compacta', 'revista', 'minimal' ), true ) ) {
		$out['layout'] = $input['layout'];
	}
	if ( isset( $input['hide_selector'] ) ) {
		$sel               = preg_replace( '/[^a-zA-Z0-9\-_.,# >+~:()\[\]="*]/', '', (string) $input['hide_selector'] );
		$out['hide_selector'] = substr( trim( $sel ), 0, 200 );
	}
	if ( isset( $input['accent'] ) ) {
		$color         = sanitize_hex_color( $input['accent'] );
		$out['accent'] = $color ? $color : $defaults['accent'];
	}
	return $out;
}

/**
 * Render the settings page.
 */
function autor_geek_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = autor_geek_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Tecnologia Geek Author Box', 'tecnologia-geek-author-box' ); ?></h1>
		<p><?php esc_html_e( 'A modern author box for your site. Each author manages their photo, role and social profiles from their own user profile (Users → Profile → Tecnologia Geek Author Box).', 'tecnologia-geek-author-box' ); ?></p>
		<form method="post" action="options.php">
			<?php settings_fields( 'autor_geek_group' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Automatic box', 'tecnologia-geek-author-box' ); ?></th>
					<td><label><input type="checkbox" name="autor_geek_options[auto_append]" value="1" <?php checked( $o['auto_append'], 1 ); ?>> <?php esc_html_e( 'Show the author box automatically at the end of every post', 'tecnologia-geek-author-box' ); ?></label>
					<p class="description"><?php esc_html_e( 'You can also place it anywhere with the Tecnologia Geek Author Box block or the [autor_geek] shortcode.', 'tecnologia-geek-author-box' ); ?></p></td>
				</tr>
				<tr>
					<th scope="row"><label for="ag-layout"><?php esc_html_e( 'Layout', 'tecnologia-geek-author-box' ); ?></label></th>
					<td>
						<select name="autor_geek_options[layout]" id="ag-layout">
							<option value="tarjeta" <?php selected( $o['layout'], 'tarjeta' ); ?>><?php esc_html_e( 'Card (photo on the left)', 'tecnologia-geek-author-box' ); ?></option>
							<option value="centrada" <?php selected( $o['layout'], 'centrada' ); ?>><?php esc_html_e( 'Centered', 'tecnologia-geek-author-box' ); ?></option>
							<option value="compacta" <?php selected( $o['layout'], 'compacta' ); ?>><?php esc_html_e( 'Compact', 'tecnologia-geek-author-box' ); ?></option>
							<option value="revista" <?php selected( $o['layout'], 'revista' ); ?>><?php esc_html_e( 'Magazine (large photo)', 'tecnologia-geek-author-box' ); ?></option>
							<option value="minimal" <?php selected( $o['layout'], 'minimal' ); ?>><?php esc_html_e( 'Minimal bar', 'tecnologia-geek-author-box' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ag-bg"><?php esc_html_e( 'Background', 'tecnologia-geek-author-box' ); ?></label></th>
					<td>
						<select name="autor_geek_options[style_bg]" id="ag-bg">
							<option value="auto" <?php selected( $o['style_bg'], 'auto' ); ?>><?php esc_html_e( 'Auto (follows the visitor’s system)', 'tecnologia-geek-author-box' ); ?></option>
							<option value="claro" <?php selected( $o['style_bg'], 'claro' ); ?>><?php esc_html_e( 'Light', 'tecnologia-geek-author-box' ); ?></option>
							<option value="oscuro" <?php selected( $o['style_bg'], 'oscuro' ); ?>><?php esc_html_e( 'Dark', 'tecnologia-geek-author-box' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ag-accent"><?php esc_html_e( 'Accent color', 'tecnologia-geek-author-box' ); ?></label></th>
					<td><input type="color" name="autor_geek_options[accent]" id="ag-accent" value="<?php echo esc_attr( $o['accent'] ); ?>"></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Site logo', 'tecnologia-geek-author-box' ); ?></th>
					<td><label><input type="checkbox" name="autor_geek_options[show_site_logo]" value="1" <?php checked( $o['show_site_logo'], 1 ); ?>> <?php esc_html_e( 'Show the site logo in the author box footer', 'tecnologia-geek-author-box' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Credit line', 'tecnologia-geek-author-box' ); ?></th>
					<td><label><input type="checkbox" name="autor_geek_options[show_credit]" value="1" <?php checked( $o['show_credit'], 1 ); ?>> <?php esc_html_e( 'Show the “Author box by Tecnologia Geek Author Box” credit in the box footer (off by default)', 'tecnologia-geek-author-box' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Show in the box', 'tecnologia-geek-author-box' ); ?></th>
					<td>
						<label><input type="checkbox" name="autor_geek_options[show_website]" value="1" <?php checked( $o['show_website'], 1 ); ?>> <?php esc_html_e( 'Website icon', 'tecnologia-geek-author-box' ); ?></label><br>
						<label><input type="checkbox" name="autor_geek_options[show_email]" value="1" <?php checked( $o['show_email'], 1 ); ?>> <?php esc_html_e( 'Email icon', 'tecnologia-geek-author-box' ); ?></label><br>
						<label><input type="checkbox" name="autor_geek_options[show_posts_link]" value="1" <?php checked( $o['show_posts_link'], 1 ); ?>> <?php esc_html_e( '“View all posts” link', 'tecnologia-geek-author-box' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Public name', 'tecnologia-geek-author-box' ); ?></th>
					<td><label><input type="checkbox" name="autor_geek_options[override_name]" value="1" <?php checked( $o['override_name'], 1 ); ?>> <?php esc_html_e( 'Use the custom public name from each profile in bylines and structured data', 'tecnologia-geek-author-box' ); ?></label></td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Theme author box', 'tecnologia-geek-author-box' ); ?></th>
					<td><label><input type="checkbox" name="autor_geek_options[hide_theme_box]" value="1" <?php checked( $o['hide_theme_box'], 1 ); ?>> <?php esc_html_e( 'Replace the theme’s author box with Tecnologia Geek Author Box’s — turn it on to fix the duplicate author box', 'tecnologia-geek-author-box' ); ?></label>
					<p class="description"><?php esc_html_e( 'Covers the author boxes of most themes (Tribune/WPZOOM, GeneratePress, Astra, OceanWP and others). If yours uses a different class, add its selector here:', 'tecnologia-geek-author-box' ); ?></p>
					<input type="text" name="autor_geek_options[hide_selector]" value="<?php echo esc_attr( isset( $o['hide_selector'] ) ? $o['hide_selector'] : '' ); ?>" class="regular-text" placeholder=".my-author-box"></td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
