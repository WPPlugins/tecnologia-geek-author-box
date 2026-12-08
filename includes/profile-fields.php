<?php
/**
 * Tecnologia Geek Author Box profile fields: role, custom public name, photo and social links.
 *
 * @package TecnologiaGeekAuthorBox
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Social networks supported by Tecnologia Geek Author Box.
 *
 * @return array<string,string> Key => label.
 */
function autor_geek_social_networks() {
	return array(
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
		'x'         => 'X (Twitter)',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
		'whatsapp'  => 'WhatsApp',
		'threads'   => 'Threads',
		'pinterest' => 'Pinterest',
		'telegram'  => 'Telegram',
	);
}

/**
 * Render the Tecnologia Geek Author Box section in the user profile.
 *
 * @param WP_User $user User being edited.
 */
function autor_geek_profile_fields( $user ) {
	if ( ! current_user_can( 'edit_user', $user->ID ) ) {
		return;
	}
	$photo_id = (int) get_user_meta( $user->ID, 'ag_foto_id', true );
	$photo    = $photo_id ? wp_get_attachment_image_src( $photo_id, 'thumbnail' ) : false;
	?>
	<h2><?php esc_html_e( 'Tecnologia Geek Author Box', 'tecnologia-geek-author-box' ); ?></h2>
	<table class="form-table" role="presentation">
		<tr>
			<th><label for="ag_nombre_publico"><?php esc_html_e( 'Public name on posts', 'tecnologia-geek-author-box' ); ?></label></th>
			<td>
				<input type="text" name="ag_nombre_publico" id="ag_nombre_publico" class="regular-text" value="<?php echo esc_attr( get_user_meta( $user->ID, 'ag_nombre_publico', true ) ); ?>">
				<p class="description"><?php esc_html_e( 'Optional. If filled in, this name replaces your display name in post bylines, the author box and structured data.', 'tecnologia-geek-author-box' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="ag_cargo"><?php esc_html_e( 'Role / title', 'tecnologia-geek-author-box' ); ?></label></th>
			<td>
				<input type="text" name="ag_cargo" id="ag_cargo" class="regular-text" value="<?php echo esc_attr( get_user_meta( $user->ID, 'ag_cargo', true ) ); ?>">
				<p class="description"><?php esc_html_e( 'For example: Editor, Director, Columnist.', 'tecnologia-geek-author-box' ); ?></p>
			</td>
		</tr>
		<tr>
			<th><label for="ag_foto_id"><?php esc_html_e( 'Author photo', 'tecnologia-geek-author-box' ); ?></label></th>
			<td>
				<input type="hidden" name="ag_foto_id" id="ag_foto_id" value="<?php echo esc_attr( $photo_id ); ?>">
				<p><img id="ag_foto_preview" src="<?php echo $photo ? esc_url( $photo[0] ) : ''; ?>" alt="" style="width:80px;height:80px;object-fit:cover;border-radius:50%<?php echo $photo ? '' : ';display:none'; ?>"></p>
				<button type="button" class="button autor-geek-photo-upload"><?php esc_html_e( 'Choose photo', 'tecnologia-geek-author-box' ); ?></button>
				<button type="button" class="button autor-geek-photo-remove"><?php esc_html_e( 'Remove', 'tecnologia-geek-author-box' ); ?></button>
				<p class="description"><?php esc_html_e( 'Square photo recommended. If none is chosen, the WordPress avatar (Gravatar) is used.', 'tecnologia-geek-author-box' ); ?></p>
			</td>
		</tr>
		<?php foreach ( autor_geek_social_networks() as $key => $label ) : ?>
		<tr>
			<th><label for="ag_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
			<td>
				<input type="url" name="ag_<?php echo esc_attr( $key ); ?>" id="ag_<?php echo esc_attr( $key ); ?>" class="regular-text" value="<?php echo esc_attr( get_user_meta( $user->ID, 'ag_' . $key, true ) ); ?>" placeholder="https://">
			</td>
		</tr>
		<?php endforeach; ?>
	</table>
	<?php
}
add_action( 'show_user_profile', 'autor_geek_profile_fields' );
add_action( 'edit_user_profile', 'autor_geek_profile_fields' );

/**
 * Save the Tecnologia Geek Author Box profile fields.
 *
 * @param int $user_id User being saved.
 */
function autor_geek_save_profile_fields( $user_id ) {
	if ( ! current_user_can( 'edit_user', $user_id ) ) {
		return;
	}
	if ( isset( $_POST['ag_nombre_publico'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- the profile form nonce is verified by WordPress core before this hook completes.
		update_user_meta( $user_id, 'ag_nombre_publico', sanitize_text_field( wp_unslash( $_POST['ag_nombre_publico'] ) ) );
	}
	if ( isset( $_POST['ag_cargo'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_user_meta( $user_id, 'ag_cargo', sanitize_text_field( wp_unslash( $_POST['ag_cargo'] ) ) );
	}
	if ( isset( $_POST['ag_foto_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		update_user_meta( $user_id, 'ag_foto_id', absint( $_POST['ag_foto_id'] ) );
	}
	foreach ( array_keys( autor_geek_social_networks() ) as $key ) {
		$field = 'ag_' . $key;
		if ( isset( $_POST[ $field ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			$value = esc_url_raw( wp_unslash( $_POST[ $field ] ) );
			if ( 'whatsapp' === $key && '' !== $value && ! preg_match( '#^https?://#', $value ) ) {
				$value = 'https://wa.me/' . preg_replace( '/\D+/', '', $value );
			}
			update_user_meta( $user_id, $field, $value );
		}
	}
}
add_action( 'personal_options_update', 'autor_geek_save_profile_fields' );
add_action( 'edit_user_profile_update', 'autor_geek_save_profile_fields' );

/**
 * Media picker script on profile screens.
 *
 * @param string $hook Current admin page.
 */
function autor_geek_admin_assets( $hook ) {
	if ( 'profile.php' !== $hook && 'user-edit.php' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'autor-geek-admin', AUTOR_GEEK_URL . 'assets/js/admin.js', array( 'jquery' ), AUTOR_GEEK_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'autor_geek_admin_assets' );
