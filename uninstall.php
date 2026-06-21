<?php
/**
 * Uninstall Siddik Chat Widget (free).
 *
 * @package MDSCW
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'mdscw_settings' );
