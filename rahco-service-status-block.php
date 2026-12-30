<?php
/**
 * Plugin Name:       Rahco Service Status Block
 * Description:       A dynamic Gutenberg block that shows a service status card, rendered on the server so the status can come from a live API.
 * Version:           1.0.0
 * Author:            Seyed Mahdi Hosseini
 * Author URI:        https://drseyedmahdi.ir
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       rahco-service-status-block
 * Requires at least: 6.1
 * Requires PHP:      7.4
 *
 * @package RahcoServiceStatusBlock
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the block from its block.json metadata.
 *
 * The block is dynamic: block.json points at build/render.php, so the
 * front-end markup is produced by PHP on every request. That keeps the
 * displayed status fresh (for example from a remote API) instead of
 * freezing it into post content at save time.
 */
function rahco_service_status_block_init() {
	register_block_type( __DIR__ . '/build' );
}
add_action( 'init', 'rahco_service_status_block_init' );
