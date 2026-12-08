<?php
/**
 * Tecnologia Geek Author Box uninstall: remove plugin options. Author profile fields are
 * intentionally kept so reinstalling does not erase author data.
 *
 * @package TecnologiaGeekAuthorBox
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'autor_geek_options' );
