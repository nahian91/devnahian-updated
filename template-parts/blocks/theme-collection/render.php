<?php
/**
 * Server-side render template for dnth/theme-collection.
 *
 * @package devnahian
 */

defined( 'ABSPATH' ) || exit;

$dnth_image_url            = isset( $attributes['imageUrl'] ) ? trim( (string) $attributes['imageUrl'] ) : '';
$dnth_title                = isset( $attributes['title'] ) ? wp_kses_post( $attributes['title'] ) : '';
$dnth_description          = isset( $attributes['description'] ) ? trim( (string) $attributes['description'] ) : '';
$dnth_features             = isset( $attributes['features'] ) && is_array( $attributes['features'] ) ? $attributes['features'] : array();
$dnth_demo_link_label      = isset( $attributes['demoLinkLabel'] ) ? trim( (string) $attributes['demoLinkLabel'] ) : '';
$dnth_demo_link            = isset( $attributes['demoLink'] ) ? trim( (string) $attributes['demoLink'] ) : '';
$dnth_download_link_label  = isset( $attributes['downloadLinkLabel'] ) ? trim( (string) $attributes['downloadLinkLabel'] ) : '';
$dnth_download_link        = isset( $attributes['downloadLink'] ) ? trim( (string) $attributes['downloadLink'] ) : '';

$dnth_wrapper_attributes = get_block_wrapper_attributes(
	array(
		'class' => 'dnth-theme-collection-card',
	)
);
?>

<div <?php echo $dnth_wrapper_attributes; ?>>
	<?php if ( '' !== $dnth_image_url && filter_var( $dnth_image_url, FILTER_VALIDATE_URL ) ) : ?>
		<div class="dnth-theme-collection-media">
			<img
				src="<?php echo esc_url( $dnth_image_url ); ?>"
				alt="<?php echo esc_attr( wp_strip_all_tags( $dnth_title ) ); ?>"
				loading="lazy"
			/>
		</div>
	<?php endif; ?>

	<div class="dnth-theme-collection-body">
		<?php if ( '' !== wp_strip_all_tags( $dnth_title ) ) : ?>
			<h3 class="dnth-theme-collection-title"><?php echo $dnth_title; ?></h3>
		<?php endif; ?>

		<?php if ( '' !== $dnth_description ) : ?>
			<p class="dnth-theme-collection-desc"><?php echo nl2br( esc_html( $dnth_description ) ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $dnth_features ) ) : ?>
			<ul class="dnth-theme-collection-features">
				<?php
				foreach ( $dnth_features as $dnth_feature ) :
					$dnth_feature_title = isset( $dnth_feature['feature_title'] ) ? trim( (string) $dnth_feature['feature_title'] ) : '';
					if ( '' !== $dnth_feature_title ) :
						?>
						<li class="dnth-theme-collection-feature">
							<?php echo esc_html( $dnth_feature_title ); ?>
						</li>
						<?php
					endif;
				endforeach;
				?>
			</ul>
		<?php endif; ?>

		<?php
		$dnth_has_demo     = ( '' !== $dnth_demo_link && '' !== $dnth_demo_link_label );
		$dnth_has_download = ( '' !== $dnth_download_link && '' !== $dnth_download_link_label );
		if ( $dnth_has_demo || $dnth_has_download ) :
			?>
			<div class="dnth-theme-collection-actions">
				<?php if ( $dnth_has_demo ) : ?>
					<a
						href="<?php echo esc_url( $dnth_demo_link ); ?>"
						class="dnth-theme-btn dnth-theme-btn-demo"
						target="_blank"
						rel="noopener noreferrer"
					>
						<?php echo esc_html( $dnth_demo_link_label ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $dnth_has_download ) : ?>
					<a
						href="<?php echo esc_url( $dnth_download_link ); ?>"
						class="dnth-theme-btn dnth-theme-btn-download"
						target="_blank"
						rel="noopener noreferrer"
					>
						<?php echo esc_html( $dnth_download_link_label ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</div>