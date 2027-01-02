<?php
/**
 * Size filter: Size box (2), Cards with count (3) and List (4). Button (1) is in filter-layout-grid.php.
 */
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="sidebar-row radio-wrap">
	<?php
		if ( file_exists( \FilterPlus::locate_template( 'parts/filter-param-header.php' ) ) ) {
			$filterplus_label = esc_html( $title );
			include \FilterPlus::locate_template( 'parts/filter-param-header.php' );
		}
	?>
	<div class="panel">
		<div class="param-box size-meta size-style-<?php echo esc_attr( $filterplus_size_layout ); ?>">
			<?php
			foreach ( $filterplus_attrs['terms'] as $filterplus_value ) {
				if ( empty( $filterplus_value->term_id ) ) {
					continue;
				}
				?>
				<div class="size-item" role="button" tabindex="0"
					title="<?php echo esc_attr( $filterplus_value->name ); ?>"
					aria-label="<?php echo esc_attr( $filterplus_value->name ); ?>"
					data-term_id="<?php echo esc_attr( $filterplus_value->term_id ); ?>"
					data-taxonomy="<?php echo esc_attr( $filterplus_value->taxonomy ); ?>"
					data-name="<?php echo esc_attr( $filterplus_value->name ); ?>"
					data-slug="<?php echo esc_attr( $filterplus_value->slug ); ?>"
				>
					<?php if ( '4' === $filterplus_size_layout ) { ?>
						<span class="size-check"></span>
					<?php } else { ?>
						<span class="size-code"><?php echo esc_html( \FilterPlus\Base\DataFactory::size_short_name( $filterplus_value->name ) ); ?></span>
					<?php } ?>
					<?php if ( '2' !== $filterplus_size_layout ) { ?>
						<span class="size-name"><?php echo esc_html( $filterplus_value->name ); ?></span>
						<span class="size-count"><?php echo intval( $filterplus_value->count ); ?></span>
					<?php } ?>
				</div>
				<?php
			}
			?>
		</div>
		<span class="reset d-none reset-<?php echo esc_attr( $template ); ?>"><?php esc_html_e( 'Reset', 'filter-plus' ); ?></span>
	</div>
</div>
