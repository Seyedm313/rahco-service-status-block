<?php
/**
 * Server-side rendering for the rahco/service-status block.
 *
 * @package RahcoServiceStatusBlock
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner content (unused, dynamic block).
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$rahco_status_labels = array(
	'operational' => __( 'Operational', 'rahco-service-status-block' ),
	'degraded'    => __( 'Degraded performance', 'rahco-service-status-block' ),
	'down'        => __( 'Down', 'rahco-service-status-block' ),
);

$rahco_status = isset( $attributes['status'] ) && isset( $rahco_status_labels[ $attributes['status'] ] )
	? $attributes['status']
	: 'operational';

$rahco_service_name = isset( $attributes['serviceName'] ) && '' !== trim( (string) $attributes['serviceName'] )
	? (string) $attributes['serviceName']
	: __( 'Service', 'rahco-service-status-block' );

$rahco_message      = isset( $attributes['message'] ) ? (string) $attributes['message'] : '';
$rahco_show_updated = ! empty( $attributes['showUpdated'] );

/*
 * In production the status would be resolved here, for example from a
 * cached remote API response, and $rahco_status overridden before
 * rendering. Keeping that decision on the server is the point of a
 * dynamic block: editors place the card once and it stays current.
 */

$rahco_wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'rahco-service-status rahco-service-status--' . $rahco_status,
	)
);
?>
<div <?php echo $rahco_wrapper_attributes; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<span class="rahco-service-status__dot" aria-hidden="true"></span>
	<span class="rahco-service-status__name"><?php echo esc_html( $rahco_service_name ); ?></span>
	<span class="rahco-service-status__label"><?php echo esc_html( $rahco_status_labels[ $rahco_status ] ); ?></span>
	<?php if ( '' !== $rahco_message ) : ?>
		<p class="rahco-service-status__message"><?php echo esc_html( $rahco_message ); ?></p>
	<?php endif; ?>
	<?php if ( $rahco_show_updated ) : ?>
		<p class="rahco-service-status__updated">
			<?php
			printf(
				/* translators: %s: date and time the status was rendered. */
				esc_html__( 'Last updated: %s', 'rahco-service-status-block' ),
				esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) ) )
			);
			?>
		</p>
	<?php endif; ?>
</div>
