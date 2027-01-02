<?php

if ( ! defined( 'ABSPATH' ) ) exit; 

/* Filter By Color */

if ( 'yes' == $colors ) {
	$filterplus_get_attr = \FilterPlus\Utils\Helper::get_attributes( 'pa_color' );
	// Templates 7 and 8 style the color list on their own.
	$filterplus_color_ui = ! in_array( (string) $template, array( '7', '8' ), true );
	// Natural shades for common names: the plain CSS ones are harsh, and CSS "brown" is a dark red.
	$filterplus_shades = apply_filters(
		'filterplus_color_swatches',
		array(
			'beige'  => '#ead9bd',
			'black'  => '#15171c',
			'brown'  => '#7b4a2b',
			'gold'   => '#d9a928',
			'navy'   => '#1d2b5c',
			'olive'  => '#737a32',
			'orange' => '#f5821f',
			'silver' => '#c5cad3',
			'teal'   => '#0f8b8d',
			'white'  => '#ffffff',
			'blue'   => '#2563eb',
			'gray'   => '#858b96',
			'grey'   => '#858b96',
			'green'  => '#1f9d55',
			'red'    => '#e02d3c',
			'yellow' => '#fbd02d',
			'pink'   => '#f58fb5',
			'purple' => '#7c3aed',
		)
	);
	?>
	<div class="sidebar-row radio-wrap">
		<?php
			if (file_exists(\FilterPlus::locate_template( "parts/filter-param-header.php" ))) {
				$filterplus_label =  ! empty( $color_label ) ? $color_label : esc_html__( 'Filter By', 'filter-plus' ) . ' ' . esc_html( $filterplus_get_attr['label'] );
				include \FilterPlus::locate_template( "parts/filter-param-header.php" );
			}
		?>
		<div class="panel">
			<div class="param-box color-meta color-style-<?php echo esc_attr( $color_template ); ?><?php echo $filterplus_color_ui ? ' color-ui' : ''; ?>">
			<?php
			if ( ! empty( $filterplus_get_attr['terms'] ) ) {
				$filterplus_tooltip = ( '1' == $color_template && ! $filterplus_color_ui ) ? 'tooltips' : '';
				foreach ( $filterplus_get_attr['terms'] as $filterplus_key => $filterplus_value ) {
					if ( ! empty( $filterplus_value->name ) ) {
						$filterplus_style = ( $color_template !== '3' ) ? 'style="background-color: ' . esc_attr( $filterplus_value->name ) . ';"' : '';
						$filterplus_slug  = strtolower( trim( $filterplus_value->name ) );
						$filterplus_shade = isset( $filterplus_shades[ $filterplus_slug ] ) ? $filterplus_shades[ $filterplus_slug ] : $filterplus_value->name;
						// Light swatches need a dark tick to stay visible.
						$filterplus_light = in_array( $filterplus_slug, array( 'white', 'ivory', 'beige', 'yellow', 'lightyellow', 'cream', 'snow', 'linen', 'azure', 'lavender', 'pink', 'khaki', 'gold', 'silver', 'lime', 'cyan', 'aqua', '#fff', '#ffffff' ), true ) ? ' is-light' : '';
						?>
						<?php if ( $filterplus_color_ui ) { ?>
							<div class="color-option">
							<div class="checkbox-item color-item <?php echo esc_attr( $filterplus_tooltip . $filterplus_light ); ?>"
								<?php if ( '1' != $color_template ) { ?>
								title="<?php echo esc_attr( $filterplus_value->name ); ?>"
								<?php } ?>
								<?php if ( '3' != $color_template ) { ?>
								role="button" tabindex="0" aria-label="<?php echo esc_attr( $filterplus_value->name ); ?>"
								<?php } ?>
								data-term_id="<?php echo esc_attr( $filterplus_value->term_id ); ?>"
								data-taxonomy="<?php echo esc_attr( $filterplus_value->taxonomy ); ?>"
								data-name="<?php echo esc_attr( $filterplus_value->name ); ?>"
								data-slug="<?php echo esc_attr( $filterplus_value->slug ); ?>"
								>
								<?php if ( '3' == $color_template ) { ?>
									<label>
										<input type="checkbox"
											data-taxonomy="<?php echo esc_attr( $filterplus_value->taxonomy ); ?>"
											data-term_id="<?php echo esc_attr( $filterplus_value->term_id ); ?>"
											data-slug="<?php echo esc_attr( $filterplus_value->slug ); ?>"
										/>
										<span class="color-dot" style="background-color: <?php echo esc_attr( $filterplus_shade ); ?>;"></span>
										<span class="color-name"><?php echo esc_html( $filterplus_value->name ); ?></span>
									</label>
								<?php } else { ?>
									<span class="color-dot" style="background-color: <?php echo esc_attr( $filterplus_shade ); ?>;"></span>
								<?php } ?>
								<?php if ( '3' != $color_template ) { ?>
									<span class="color-name"><?php echo esc_html( $filterplus_value->name ); ?></span>
								<?php } ?>
								<?php if ( '2' == $color_template ) { ?>
									<span class="meta-count"><?php echo intval( $filterplus_value->count ); ?></span>
								<?php } ?>
							</div>
							</div>
						<?php } else { ?>
							<div class="color-option">
							<div class="checkbox-item color-item <?php echo esc_attr( $filterplus_tooltip ); ?>" title="<?php echo esc_attr( $filterplus_value->name ); ?>"
								data-term_id="<?php echo esc_attr( $filterplus_value->term_id ); ?>"
								data-taxonomy="<?php echo esc_attr( $filterplus_value->taxonomy ); ?>"
								data-name="<?php echo esc_attr( $filterplus_value->name ); ?>"
								data-slug="<?php echo esc_attr( $filterplus_value->slug ); ?>"
								<?php
									// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- $filterplus_style is built with esc_attr() above
									echo $filterplus_style;
								?>
								>
								<?php if (  $color_template == "3" ) { ?>
									<label>
										<input type="checkbox"
											data-taxonomy="<?php echo esc_attr($filterplus_value->taxonomy); ?>"
											data-term_id="<?php echo esc_attr($filterplus_value->term_id); ?>"
											data-slug="<?php echo esc_attr($filterplus_value->slug); ?>"
										/>
										<span><?php echo esc_attr( $filterplus_value->name ); ?></span>
									</label>
								<?php } ?>
							</div>
							<?php if (  $color_template == "2" ) { ?>
								<div class="meta-count"><?php echo '(' . intval( $filterplus_value->count ) . ')'; ?></div>
							<?php } ?>
							</div>
						<?php } ?>
						<?php
					}
				}
			}
			?>
			</div>
			<span class="reset d-none reset-<?php echo esc_attr( $template ); ?>"><?php esc_html_e( 'Reset', 'filter-plus' ); ?></span>
		</div>
	</div>
	<?php
}
