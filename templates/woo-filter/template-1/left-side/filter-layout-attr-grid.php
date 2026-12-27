
<?php

if ( ! defined( 'ABSPATH' ) ) exit;

$attribute_label = \FilterPlus\Base\DataFactory::attribute_group_label( $attribute_label ?? '', $filterplus_attributes );
$filterplus_attr_layout = \FilterPlus\Base\DataFactory::attribute_layout( $attribute_template ?? '1' );
if ( '1' !== $filterplus_attr_layout ) {
	include \FilterPlus::locate_template( 'woo-filter/parts/attribute/attribute-options.php' );
	return;
}

foreach ( $filterplus_attributes as $filterplus_key => $filterplus_item ) {
	$filterplus_attr = \FilterPlus\Utils\Helper::get_attributes( ! empty( wc_get_attribute( $filterplus_item ) ) ? wc_get_attribute( $filterplus_item )->slug : '' );
?>
<div class="sidebar-row radio-wrap">
	<h4 class="sidebar-label"><?php echo ! empty( $attribute_label ) ? esc_html( $attribute_label ) : esc_html( $filterplus_attr['label'] ); ?></h4>
	<div class="param-box param-box-<?php echo esc_attr( $template ); ?>">
		<?php
			foreach ( $filterplus_attr['terms'] as $filterplus_term_key => $filterplus_term ) {
				if ( ! empty( $filterplus_term ) ) {
					?>
						<div class="radio-item taxonomy-item-<?php echo esc_attr( $template ); ?>"
						data-taxonomy="<?php echo esc_attr( $filterplus_term->taxonomy ); ?>"
						data-term_id="<?php echo esc_attr( $filterplus_term->term_id ); ?>"
						data-slug="<?php echo esc_attr( $filterplus_term->slug ); ?>"
						data-name="<?php echo esc_attr( $filterplus_term->name ); ?>"
						>
							<?php echo esc_html( $filterplus_term->name ); ?>
						</div>
					<?php
				}
			}
		?>
	</div>
	<span class="reset d-none reset-<?php echo esc_attr( $template ); ?>"><?php esc_html_e( 'Reset', 'filter-plus' ); ?></span>
</div>
<?php } ?>

