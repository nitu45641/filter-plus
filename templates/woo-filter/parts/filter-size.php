<?php

if ( ! defined( 'ABSPATH' ) ) exit; 
if ( 'yes' !== $size ) {
	return;
}

/* Filter Size */
$filterplus_attrs      = \FilterPlus\Utils\Helper::get_attributes( 'pa_size' );
$title      = ! empty( $size_label ) ? $size_label : esc_html__( 'Best Match Item', 'filter-plus' );
$filterplus_get_attr   = array();
foreach ( $filterplus_attrs['terms'] as $filterplus_key => $filterplus_value ) {
	if ( ! empty( $filterplus_value->term_id ) ) {
		$filterplus_get_attr[ $filterplus_key ]  = $filterplus_value->term_id;
	}
}
$filterplus_size_layout = \FilterPlus\Base\DataFactory::size_layout( $size_template ?? '1' );
// Template 7 lists sizes in its own style.
if ( '1' !== $filterplus_size_layout && '7' !== (string) $template && file_exists( \FilterPlus::locate_template( 'woo-filter/parts/filter-size-options.php' ) ) ) {
	include \FilterPlus::locate_template( 'woo-filter/parts/filter-size-options.php' );
	return;
}
if ( file_exists( \FilterPlus::locate_template( 'woo-filter/parts/filter-layout-grid.php' ) ) ) {
	include \FilterPlus::locate_template( 'woo-filter/parts/filter-layout-grid.php' );
}
