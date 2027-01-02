<?php

namespace FilterPlus\Core\Widgets\Bricks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use FilterPlus\Base\DataFactory;

class Woo_Filter extends \Bricks\Element {
	public $category     = 'filter plus';
	public $name         = 'fplus-woo';
	public $icon         = 'ti-filter';
	public $css_selector = '.fplus-woo-wrapper';

	// Return localised element label
	public function get_label() {
		return esc_html__( 'WooCommerce Product Filter', 'filter-plus' );
	}

	// Set builder control groups
	public function set_control_groups() {

		$this->control_groups['filter_options'] = array(
			'title' => esc_html__( 'Filter Options', 'filter-plus' ),
			'tab' => 'content',
		);

		$this->control_groups['filter-result'] = array(
			'title' => esc_html__( 'Filter Result Options', 'filter-plus' ),
			'tab' => 'content',
		);

		$this->control_groups['product-grid'] = array(
			'title' => esc_html__( 'Product Grid', 'filter-plus' ),
			'tab' => 'content',
		);
	}

	// Set builder controls
	public function set_controls() {
		// masonry style
		$this->controls['masonry_style'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Masonry Style', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => false,
		);

		// apply button mode
		$this->controls['apply_button_mode'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Apply Button Mode', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => false,
		);

		$this->controls['apply_button_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Apply Button Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Apply', 'filter-plus' ),
			'required' => array( 'apply_button_mode', '=', true ),
		);

		$this->controls['reset_button_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Reset Button Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Reset', 'filter-plus' ),
			'required' => array( 'apply_button_mode', '=', true ),
		);

		// templates
		$this->controls['template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Style', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::widgets_templates(9),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Template', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '1',
		);

		//title
		$this->controls['title'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Title', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Filters', 'filter-plus' ),
		);

		//limit
		$this->controls['no_of_items'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'No of Items Per Page', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place No of Items Per Page', 'filter-plus' ),
		);

		// filter position
		$this->controls['filter_position'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Filter Position', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::filter_position(),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Filter Position', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => 'left',
		);

		// pagination style
		$this->controls['pagination_style'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Pagination Style', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::pagination_style(),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Pagination Style', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => 'numbers',
		);

		// Category
		$this->controls['category_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Select Category Filter Template', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::category_template('elementor')['template'],
			'inline' => true,
			'placeholder' => esc_html__( 'Select Template', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '1',
		);
		$this->controls['category_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Category Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Category Label Here', 'filter-plus' ),
		);

		$this->controls['categories'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Include Categories', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::get_categories( '', 'widget' ),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Categories', 'filter-plus' ),
			'multiple' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '',
		);
		$this->controls['exclude_categories'] = array(
			'tab'         => 'content',
			'group'       => 'filter_options',
			'label'       => esc_html__( 'Exclude Categories', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type'        => 'select',
			'options'     => \FilterPlus\Utils\Helper::get_categories( '', 'widget' ),
			'inline'      => true,
			'placeholder' => esc_html__( 'Select Categories to Exclude', 'filter-plus' ),
			'multiple'    => true,
			'searchable'  => true,
			'clearable'   => true,
			'default'     => '',
		);

		if ( class_exists( 'FilterPlusPro' ) ) {
			$this->controls['category_orderby'] = array(
				'tab'     => 'content',
				'group'   => 'filter_options',
				'label'   => esc_html__( 'Category Sort By (Pro)', 'filter-plus' ),
				'type'    => 'select',
				'options' => array(
					''          => esc_html__( 'Default', 'filter-plus' ),
					'name'      => esc_html__( 'A-Z (Name)', 'filter-plus' ),
					'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
					'count'     => esc_html__( 'Product Count', 'filter-plus' ),
				),
				'inline'  => true,
				'default' => '',
			);
		}

		// sub categories
		$this->controls['hide_empty_cat'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Hide Empty Category', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		// sub categories
		$this->controls['sub_categories'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Sub Categories', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		// wrap sub categories
		$this->controls['wrap_sub_categories'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Wrap Sub Categories', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
			'required' => array( 'sub_categories', '=', true ),
		);

		// product count
		$this->controls['product_count'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Product Count', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);
		
		// colors
		$this->controls['colors'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Color', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['color_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Select Color Filter Template', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::color_template('elementor')['template'],
			'inline' => true,
			'placeholder' => esc_html__( 'Select Template', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '1',
			'required' => array( 'colors', '=', true ),
		);

		$this->controls['color_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Color Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Color Label Here', 'filter-plus' ),
			'required' => array( 'colors', '=', true ),
		);

		// Size
		$this->controls['size'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Size', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['size_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Size Filter Template', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::size_template()['template'],
			'default' => '1',
			'required' => array( 'size', '=', true ),
		);

		$this->controls['size_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Size Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Size Label Here', 'filter-plus' ),
			'required' => array( 'size', '=', true ),
		);

		// Tags
		$this->controls['show_tags'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Tags', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['tag_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Tag Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Tag Label Here', 'filter-plus' ),
			'required' => array( 'show_tags', '=', true ),
		);

		$this->controls['tags'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Tags', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::get_product_tags( 'product_tag', 'assoc' ),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Tag', 'filter-plus' ),
			'multiple' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '',
			'required' => array( 'show_tags', '=', true ),
		);

		if ( \FilterPlus\Utils\Helper::is_brand_filter_available() ) {
			// Brands
			$this->controls['show_brands'] = array(
				'tab'         => 'content',
				'group'       => 'filter_options',
				'label'       => esc_html__( 'Show Brands', 'filter-plus' ),
				'type'        => 'checkbox',
				'inline'      => true,
				'small'       => true,
				'default'     => false,
				'description' => '' === \FilterPlus\Utils\Helper::brand_taxonomy() ? esc_html__( 'No brand taxonomy found. Enable WooCommerce Brands or a brand plugin.', 'filter-plus' ) : '',
			);

			$this->controls['brand_template'] = array(
				'tab'      => 'content',
				'group'    => 'filter_options',
				'label'    => esc_html__( 'Brand Filter Template', 'filter-plus' ),
				'type'     => 'select',
				'options'  => \FilterPlus\Base\DataFactory::brand_template()['template'],
				'inline'   => true,
				'default'  => '1',
				'required' => array( 'show_brands', '=', true ),
			);

			$this->controls['brand_label'] = array(
				'tab'         => 'content',
				'group'       => 'filter_options',
				'label'       => esc_html__( 'Brand Label', 'filter-plus' ),
				'type'        => 'text',
				'placeholder' => esc_html__( 'Brands', 'filter-plus' ),
				'required'    => array( 'show_brands', '=', true ),
			);

			$this->controls['brands'] = array(
				'tab'         => 'content',
				'group'       => 'filter_options',
				'label'       => esc_html__( 'Include Brands', 'filter-plus' ),
				'type'        => 'select',
				'options'     => \FilterPlus\Utils\Helper::get_brands( 'assoc', array( 'hide_empty' => 'no' ) ),
				'inline'      => true,
				'placeholder' => empty( \FilterPlus\Utils\Helper::get_brands( 'assoc', array( 'hide_empty' => 'no' ) ) ) ? esc_html__( 'No brands found - add under Products > Brands', 'filter-plus' ) : esc_html__( 'All brands', 'filter-plus' ),
				'multiple'    => true,
				'searchable'  => true,
				'clearable'   => true,
				'default'     => '',
				'required'    => array( 'show_brands', '=', true ),
			);

			$this->controls['brand_orderby'] = array(
				'tab'      => 'content',
				'group'    => 'filter_options',
				'label'    => esc_html__( 'Brand Sort By', 'filter-plus' ),
				'type'     => 'select',
				'options'  => array(
					'name'      => esc_html__( 'A-Z (Name)', 'filter-plus' ),
					'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
					'count'     => esc_html__( 'Product Count', 'filter-plus' ),
				),
				'inline'   => true,
				'default'  => 'name',
				'required' => array( 'show_brands', '=', true ),
			);

			$this->controls['hide_empty_brand'] = array(
				'tab'      => 'content',
				'group'    => 'filter_options',
				'label'    => esc_html__( 'Hide Empty Brands', 'filter-plus' ),
				'type'     => 'checkbox',
				'inline'   => true,
				'small'    => true,
				'default'  => true,
				'required' => array( 'show_brands', '=', true ),
			);

			$this->controls['brand_count'] = array(
				'tab'      => 'content',
				'group'    => 'filter_options',
				'label'    => esc_html__( 'Show Brand Product Count', 'filter-plus' ),
				'type'     => 'checkbox',
				'inline'   => true,
				'small'    => true,
				'default'  => true,
				'required' => array( 'show_brands', '=', true ),
			);
		} else {
			$this->controls['brand_pro_notice'] = array(
				'tab'     => 'content',
				'group'   => 'filter_options',
				'label'   => esc_html__( 'Brand Filter (Pro)', 'filter-plus' ),
				'type'    => 'info',
				'content' => esc_html__( 'Brand filter with Checkbox, Radio and Image templates is a Pro feature. Upgrade to Filter Plus Pro to use it.', 'filter-plus' ),
			);
		}

		// Attributes
		$this->controls['show_attributes'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Attributes', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['attribute_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Attribute Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Attribute Label Here', 'filter-plus' ),
			'required' => array( 'show_attributes', '=', true ),
		);

		$this->controls['attribute_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Attribute Filter Template', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Base\DataFactory::attribute_template()['template'],
			'default' => '1',
			'required' => array( 'show_attributes', '=', true ),
		);

		$this->controls['attributes'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Attributes', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::woo_attribute_list( 'assoc' ),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Attributes', 'filter-plus' ),
			'multiple' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '',
			'required' => array( 'show_attributes', '=', true ),
		);

		// price range
		$this->controls['show_price_range'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Price Range', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['price_range_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Price Range Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Price Range Label Here', 'filter-plus' ),
			'required' => array( 'show_price_range', '=', true ),
		);

		$this->controls['price_range_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Price Range Template', 'filter-plus' ),
			'type' => 'select',
			'options' => \FilterPlus\Base\DataFactory::price_range_template()['template'],
			'default' => '1',
			'required' => array( 'show_price_range', '=', true ),
		);

		$this->controls['min_price_range'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Minimum Price Range', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type' => 'number',
			'min' => 1,
			'placeholder' => esc_html__( 'Lowest product price', 'filter-plus' ),
			'disabled' => ! class_exists( 'FilterPlusPro' ),
			'required' => array( 'show_price_range', '=', true ),
		);

		$this->controls['max_price_range'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Maximum Price Range', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type' => 'number',
			'min' => 1,
			'placeholder' => esc_html__( 'Highest product price', 'filter-plus' ),
			'disabled' => ! class_exists( 'FilterPlusPro' ),
			'required' => array( 'show_price_range', '=', true ),
		);

		// review

		$this->controls['show_reviews'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Show Reviews', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['review_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Select Review Filter Template', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::review_template('elementor')['template'],
			'inline' => true,
			'placeholder' => esc_html__( 'Select Template', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => '1',
			'required' => array( 'show_reviews', '=', true ),
		);

		$this->controls['review_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Review Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Review Label Here', 'filter-plus' ),
			'required' => array( 'show_reviews', '=', true ),
		);

		// stock

		$this->controls['stock'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Filter By Stock', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['stock_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Stock Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place Stock Label Here', 'filter-plus' ),
			'required' => array( 'stock', '=', true ),
		);

		$this->controls['stock_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Stock Filter Layout', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::sale_stock_template( 'elementor' )['template'],
			'default' => '1',
			'required' => array( 'stock', '=', true ),
		);

		// on sale

		$this->controls['on_sale'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'Sales', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['on_sale_label'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'On Sale Label', 'filter-plus' ),
			'type' => 'text',
			'default' => esc_html__( 'Place On Sale Label Here', 'filter-plus' ),
			'required' => array( 'on_sale', '=', true ),
		);

		$this->controls['on_sale_template'] = array(
			'tab' => 'content',
			'group' => 'filter_options',
			'label' => esc_html__( 'On Sale Filter Layout', 'filter-plus' ),
			'type' => 'select',
			'options' => DataFactory::sale_stock_template( 'elementor' )['template'],
			'default' => '1',
			'required' => array( 'on_sale', '=', true ),
		);

		// Filter Results

		$this->controls['hide_prod_title'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Title', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['hide_prod_desc'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Descrtiption', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);
		
		$this->controls['hide_prod_price'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Price', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);
		$this->controls['hide_prod_add_cart'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Add to Cart', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);
		$this->controls['add_to_cart_text'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Add to Cart Text', 'filter-plus' ),
			'type' => 'text',
			'placeholder' => esc_html__( 'Add to cart', 'filter-plus' ),
			'required' => array( 'hide_prod_add_cart', '=', true ),
		);
		$this->controls['product_image_size'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Image Size', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type' => 'select',
			'options' => \FilterPlus\Utils\Helper::product_image_sizes(),
			'inline' => true,
			'placeholder' => esc_html__( 'Select Image Size', 'filter-plus' ),
			'single' => true,
			'searchable' => true,
			'clearable' => true,
			'default' => 'woocommerce_thumbnail',
		);
		$this->controls['image_width'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Image Width (px)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type' => 'number',
			'min' => 1,
			'placeholder' => 300,
			'required' => array( 'product_image_size', '=', 'custom' ),
		);
		$this->controls['image_height'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Image Height (px)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
			'type' => 'number',
			'min' => 1,
			'placeholder' => 300,
			'required' => array( 'product_image_size', '=', 'custom' ),
		);
        $this->controls['rollover_image'] = array( 'tab' => 'content', 'group' => 'filter-result', 'label' => esc_html__( 'Rollover Image', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => 'checkbox', 'default' => false, 'disabled' => ! class_exists( 'FilterPlusPro' ), 'required' => array( 'gallery_slider', '=', false ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) );
        $this->controls['rollover_image_number'] = array( 'tab' => 'content', 'group' => 'filter-result', 'label' => esc_html__( 'Hover Gallery Image (1-5)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => 'number', 'min' => 1, 'max' => 5, 'default' => 1, 'disabled' => ! class_exists( 'FilterPlusPro' ), 'required' => array( 'rollover_image', '=', true ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Select the gallery image shown on hover; the last available image is used when needed.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) );
        $this->controls['rollover_effect'] = array( 'tab' => 'content', 'group' => 'filter-result', 'label' => esc_html__( 'Rollover Transition', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => 'select', 'options' => array( 'fade' => 'Fade', 'zoom' => 'Fade + Zoom', 'none' => 'None' ), 'default' => 'fade', 'disabled' => ! class_exists( 'FilterPlusPro' ), 'required' => array( 'rollover_image', '=', true ), 'description' => class_exists( 'FilterPlusPro' ) ? '' : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) );
        $this->controls['wishlist'] = array( 'tab' => 'content', 'group' => 'filter-result', 'label' => esc_html__( 'Enable Wishlist', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => 'checkbox', 'default' => false, 'disabled' => ! class_exists( 'FilterPlusPro' ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Show a save (heart) button on each card. Logged-in visitors keep saves on their account; guests keep them in the browser.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) );
        $this->controls['gallery_slider'] = array( 'tab' => 'content', 'group' => 'filter-result', 'label' => esc_html__( 'Gallery Slider', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => 'checkbox', 'default' => false, 'disabled' => ! class_exists( 'FilterPlusPro' ), 'required' => array( 'rollover_image', '=', false ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) );
		$this->controls['hide_prod_rating'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Rating', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);
		$this->controls['sorting'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Sorting', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['product_categories'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Categories', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['show_sale_badge'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display On Sale', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['product_tags'] = array(
			'tab' => 'content',
			'group' => 'filter-result',
			'label' => esc_html__( 'Display Tags', 'filter-plus' ),
			'type' => 'checkbox',
			'inline' => true,
			'small' => true,
			'default' => true,
		);

		$this->controls['grid_columns_desktop'] = array(
			'tab'         => 'content',
			'group'       => 'product-grid',
			'label'       => esc_html__( 'Desktop Columns', 'filter-plus' ),
			'type'        => 'number',
			'min'         => 1,
			'max'         => 6,
			'step'        => 1,
			'placeholder' => 3,
		);

		$this->controls['grid_columns_tablet'] = array(
			'tab'         => 'content',
			'group'       => 'product-grid',
			'label'       => esc_html__( 'Tablet Columns (≤1024px)', 'filter-plus' ),
			'type'        => 'number',
			'min'         => 1,
			'max'         => 4,
			'step'        => 1,
			'placeholder' => 2,
		);

		$this->controls['grid_columns_mobile'] = array(
			'tab'         => 'content',
			'group'       => 'product-grid',
			'label'       => esc_html__( 'Mobile Columns (≤480px)', 'filter-plus' ),
			'type'        => 'number',
			'min'         => 1,
			'max'         => 2,
			'step'        => 1,
			'placeholder' => 1,
		);
	}

	// Enqueue element styles and scripts
	public function enqueue_scripts() {
		wp_enqueue_script( 'fplus-woo-script' );
	}

	// Render element HTML
	public function render() {
		$settings = $this->settings;
		$root_classes[] = 'fplus-woo-wrapper';
		if ( ! empty( $this->settings['type'] ) ) {
			$root_classes[] = "color-{$this->settings['type']}";
		}
		$this->set_attribute( '_root', 'class', $root_classes );

		echo "<div " . $this->render_attributes( '_root' ) . ">"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo \FilterPlus\Base\DataFactory::instance()->woo_render_html( $settings ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		echo '</div>';
	}
}
