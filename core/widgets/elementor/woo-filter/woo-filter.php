<?php

namespace FilterPlus\Core\Widgets\Elementor;

defined( 'ABSPATH' ) || exit;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use FilterPlus\Base\DataFactory;
use FilterPlus\Utils\Helper as Helper;
class Woo_Filter extends Widget_Base {

	/**
	 * Retrieve the widget name.
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'filter-plus-woo';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'WooCommerce Product Filter', 'filter-plus' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-taxonomy-filter';
	}

	/**
	 * Retrieve the widget category.
	 *
	 * @return array Widget category.
	 */
	public function get_categories() {
		return array( 'filter-plus' );
	}

	protected function register_controls() {
		// Start of event section
		$this->start_controls_section(
			'section_tab',
			array(
				'label' => esc_html__( 'Filter Options', 'filter-plus' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			)
		);

		// masonry style
		$this->add_control(
			'masonry_style',
			array(
				'label' => esc_html__( 'Masonry Style', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'no',
			)
		);

		// apply button mode
		$this->add_control(
			'apply_button_mode',
			array(
				'label' => esc_html__( 'Apply Button Mode', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => '',
			)
		);

		$this->add_control(
			'apply_button_label',
			array(
				'label'     => esc_html__( 'Apply Button Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Apply', 'filter-plus' ),
				'condition' => array( 'apply_button_mode' => 'yes' ),
			)
		);

		$this->add_control(
			'reset_button_label',
			array(
				'label'     => esc_html__( 'Reset Button Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Reset', 'filter-plus' ),
				'condition' => array( 'apply_button_mode' => 'yes' ),
			)
		);

		$this->add_control(
			'template',
			array(
				'label' => esc_html__( 'Select Template', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => Helper::widgets_templates(9),
			)
		);
		$this->add_control(
			'title',
			array(
				'label'     => esc_html__( 'Title', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => esc_html__( 'Filters', 'filter-plus' ),
				'placeholder' => esc_html__( 'Filters', 'filter-plus' ),
			)
		);

		$this->add_control(
			'no_of_items',
			array(
				'label'     => esc_html__( 'No of Items Per Page', 'filter-plus' ),
				'type'      => Controls_Manager::NUMBER,
				'placeholder' => esc_html__( 'Place No of Items Per Page', 'filter-plus' ),
			)
		);

		$this->add_control(
			'filter_position',
			array(
				'label' => esc_html__( 'Filter Position', 'filter-plus' ),
				'type' => Controls_Manager::SELECT2,
				'options' => Helper::filter_position(),
				'multiple' => false,
				'default' => 'left'
			)
		);

		$this->add_control(
			'pagination_style',
			array(
				'label' => esc_html__( 'Pagination Style', 'filter-plus' ),
				'type' => Controls_Manager::SELECT2,
				'options' => Helper::pagination_style(),
				'multiple' => false,
				'default' => 'numbers'
			)
		);
		$this->add_control(
			'category_settings_heading',
			array(
				'label' => esc_html__( 'Category Settings', 'filter-plus' ),
				'type'  => Controls_Manager::HEADING,
				'separator' => 'before',
			)
		);
		$this->add_control(
			'category_label',
			array(
				'label'     => esc_html__( 'Category Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Category Label Here', 'filter-plus' ),
			)
		);
		$this->add_control(
			'category_template',
			array(
				'label' => esc_html__( 'Select Category Filter Template', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => DataFactory::category_template('elementor')['template'],
			)
		);
		$this->add_control(
			'categories',
			array(
				'label' => esc_html__( 'Include Categories', 'filter-plus' ),
				'type' => Controls_Manager::SELECT2,
				'options' => Helper::get_categories( '', 'widget' ),
				'multiple' => true,
			)
		);
		$this->add_control(
			'exclude_categories',
			array(
				'label'       => esc_html__( 'Exclude Categories', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => Helper::get_categories( '', 'widget' ),
				'multiple'    => true,
				'disabled'    => ! class_exists( 'FilterPlusPro' ),
				'description' => class_exists( 'FilterPlusPro' ) ? '' : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ),
			)
		);

		if ( class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'category_orderby',
				array(
					'label'   => esc_html__( 'Category Sort By', 'filter-plus' ),
					'type'    => Controls_Manager::SELECT,
					'default' => '',
					'options' => array(
						''          => esc_html__( 'Default', 'filter-plus' ),
						'name'      => esc_html__( 'A-Z (Name)', 'filter-plus' ),
						'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
						'count'     => esc_html__( 'Product Count', 'filter-plus' ),
					),
				)
			);
		}

		$this->add_control(
			'hide_empty_cat',
			array(
				'label' => esc_html__( 'Hide Empty Category', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'sub_categories',
			array(
				'label' => esc_html__( 'Show Sub Categories', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'wrap_sub_categories',
			array(
				'label' => esc_html__( 'Wrap Sub Categories', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Yes', 'filter-plus' ),
				'label_off' => esc_html__( 'No', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'condition' => array( 'sub_categories' => 'yes' ),
			)
		);

		$this->add_control(
			'product_count',
			array(
				'label' => esc_html__( 'Show Product Count', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'colors',
			array(
				'label' => esc_html__( 'Show Color', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'color_template',
			array(
				'label' => esc_html__( 'Select Color Filter Template', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => DataFactory::color_template('elementor')['template'],
				'condition' => array( 'colors' => 'yes' )
			)
		);
		$this->add_control(
			'color_label',
			array(
				'label'     => esc_html__( 'Color Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Color Label Here', 'filter-plus' ),
				'condition' => array( 'colors' => 'yes' ),
			)
		);

		$this->add_control(
			'size',
			array(
				'label' => esc_html__( 'Show Size', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'size_template',
			array(
				'label'     => esc_html__( 'Size Filter Template', 'filter-plus' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => DataFactory::size_template()['template'],
				'condition' => array( 'size' => 'yes' ),
			)
		);
		$this->add_control(
			'size_label',
			array(
				'label'     => esc_html__( 'Size Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Size Label Here', 'filter-plus' ),
				'condition' => array( 'size' => 'yes' ),
			)
		);

		$this->add_control(
			'show_tags',
			array(
				'label' => esc_html__( 'Show Tags', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'tag_label',
			array(
				'label'     => esc_html__( 'Tag Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Tag Label Here', 'filter-plus' ),
				'condition' => array( 'show_tags' => 'yes' ),
			)
		);

		$this->add_control(
			'tags',
			array(
				'label' => esc_html__( 'Tags', 'filter-plus' ),
				'type' => Controls_Manager::SELECT2,
				'options' => Helper::get_product_tags( 'product_tag', 'assoc' ),
				'multiple' => true,
				'condition' => array( 'show_tags' => 'yes' ),
			)
		);

		if ( Helper::is_brand_filter_available() ) {
			$this->add_control(
				'show_brands',
				array(
					'label'        => esc_html__( 'Show Brands', 'filter-plus' ),
					'type'         => Controls_Manager::SWITCHER,
					'label_on'     => esc_html__( 'Show', 'filter-plus' ),
					'label_off'    => esc_html__( 'Hide', 'filter-plus' ),
					'return_value' => 'yes',
					'default'      => '',
					'separator'    => 'before',
					'description'  => '' === Helper::brand_taxonomy() ? esc_html__( 'No brand taxonomy found. Enable WooCommerce Brands or a brand plugin.', 'filter-plus' ) : '',
				)
			);
			$this->add_control(
				'brand_template',
				array(
					'label'     => esc_html__( 'Brand Filter Template', 'filter-plus' ),
					'type'      => Controls_Manager::SELECT,
					'default'   => '1',
					'options'   => DataFactory::brand_template()['template'],
					'condition' => array( 'show_brands' => 'yes' ),
				)
			);
			$this->add_control(
				'brand_label',
				array(
					'label'       => esc_html__( 'Brand Label', 'filter-plus' ),
					'type'        => Controls_Manager::TEXT,
					'placeholder' => esc_html__( 'Brands', 'filter-plus' ),
					'condition'   => array( 'show_brands' => 'yes' ),
				)
			);
			$this->add_control(
				'brands',
				array(
					'label'       => esc_html__( 'Include Brands', 'filter-plus' ),
					'type'        => Controls_Manager::SELECT2,
					'options'     => Helper::get_brands( 'assoc', array( 'hide_empty' => 'no' ) ),
					'multiple'    => true,
					'description' => empty( Helper::get_brands( 'assoc', array( 'hide_empty' => 'no' ) ) ) ? esc_html__( 'No brands found. Add brands under Products > Brands.', 'filter-plus' ) : esc_html__( 'Leave empty to show all brands.', 'filter-plus' ),
					'condition'   => array( 'show_brands' => 'yes' ),
				)
			);
			$this->add_control(
				'brand_orderby',
				array(
					'label'     => esc_html__( 'Brand Sort By', 'filter-plus' ),
					'type'      => Controls_Manager::SELECT,
					'default'   => '',
					'options'   => array(
						''          => esc_html__( 'A-Z (Name)', 'filter-plus' ),
						'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
						'count'     => esc_html__( 'Product Count', 'filter-plus' ),
					),
					'condition' => array( 'show_brands' => 'yes' ),
				)
			);
			$this->add_control(
				'hide_empty_brand',
				array(
					'label'        => esc_html__( 'Hide Empty Brands', 'filter-plus' ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'condition'    => array( 'show_brands' => 'yes' ),
				)
			);
			$this->add_control(
				'brand_count',
				array(
					'label'        => esc_html__( 'Show Brand Product Count', 'filter-plus' ),
					'type'         => Controls_Manager::SWITCHER,
					'return_value' => 'yes',
					'default'      => 'yes',
					'condition'    => array( 'show_brands' => 'yes' ),
					'separator'    => 'after',
				)
			);
		} else {
			$this->add_control(
				'brand_pro_notice',
				array(
					'label'           => esc_html__( 'Brand Filter (Pro)', 'filter-plus' ),
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => sprintf(
						'<div class="elementor-control-field-description">%1$s <a href="%2$s" target="_blank">%3$s</a></div>',
						esc_html__( 'Brand filter with Checkbox, Radio and Image templates is a Pro feature.', 'filter-plus' ),
						esc_url( 'https://wpbens.com/filter-plus/' ),
						esc_html__( 'Upgrade to Pro', 'filter-plus' )
					),
					'separator'       => 'before',
				)
			);
		}

		$this->add_control(
			'show_attributes',
			array(
				'label' => esc_html__( 'Show Attributes', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'attribute_label',
			array(
				'label'     => esc_html__( 'Attribute Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Attribute Label Here', 'filter-plus' ),
				'condition' => array( 'show_attributes' => 'yes' ),
			)
		);

		$this->add_control(
			'attribute_template',
			array(
				'label'     => esc_html__( 'Attribute Filter Template', 'filter-plus' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => DataFactory::attribute_template()['template'],
				'condition' => array( 'show_attributes' => 'yes' ),
			)
		);

		$this->add_control(
			'attributes',
			array(
				'label'     => esc_html__( 'Attributes', 'filter-plus' ),
				'type'      => Controls_Manager::SELECT2,
				'options'   => Helper::woo_attribute_list( 'assoc' ),
				'multiple'  => true,
				'condition' => array( 'show_attributes' => 'yes' ),
			)
		);

		$this->add_control(
			'show_price_range',
			array(
				'label' => esc_html__( 'Show Price Range', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'price_range_label',
			array(
				'label'     => esc_html__( 'Price Range Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Price Range Label Here', 'filter-plus' ),
				'condition' => array( 'show_price_range' => 'yes' ),
			)
		);

		$this->add_control(
			'price_range_template',
			array(
				'label'     => esc_html__( 'Price Range Template', 'filter-plus' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => '1',
				'options'   => DataFactory::price_range_template()['template'],
				'condition' => array( 'show_price_range' => 'yes' ),
			)
		);

		$this->add_control(
			'min_price_range',
			array(
				'label'       => esc_html__( 'Minimum Price Range', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'placeholder' => esc_html__( 'Lowest product price', 'filter-plus' ),
				'disabled'    => ! class_exists( 'FilterPlusPro' ),
				'condition'   => array( 'show_price_range' => 'yes' ),
			)
		);

		$this->add_control(
			'max_price_range',
			array(
				'label'       => esc_html__( 'Maximum Price Range', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'placeholder' => esc_html__( 'Highest product price', 'filter-plus' ),
				'disabled'    => ! class_exists( 'FilterPlusPro' ),
				'condition'   => array( 'show_price_range' => 'yes' ),
			)
		);

		$this->add_control(
			'show_reviews',
			array(
				'label' => esc_html__( 'Show Reviews', 'filter-plus' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'review_template',
			array(
				'label' => esc_html__( 'Select Review Filter Template', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => DataFactory::review_template('elementor')['template'],
				'condition' => array( 'show_reviews' => 'yes' )
			)
		);
		$this->add_control(
			'review_label',
			array(
				'label'     => esc_html__( 'Review Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Review Label Here', 'filter-plus' ),
				'condition' => array( 'show_reviews' => 'yes' ),
			)
		);

		$this->add_control(
			'stock',
			array(
				'label' => esc_html__( 'Filter By Stock', 'filter-plus' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'stock_template',
			array(
				'label' => esc_html__( 'Stock Filter Layout', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => DataFactory::sale_stock_template( 'elementor' )['template'],
				'condition' => array( 'stock' => 'yes' ),
			)
		);
		$this->add_control(
			'stock_label',
			array(
				'label'     => esc_html__( 'Stock Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place Stock Label Here', 'filter-plus' ),
				'condition' => array( 'stock' => 'yes' ),
			)
		);

		$this->add_control(
			'on_sale',
			array(
				'label' => esc_html__( 'Sales', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'on_sale_template',
			array(
				'label' => esc_html__( 'On Sale Filter Layout', 'filter-plus' ),
				'type' => Controls_Manager::SELECT,
				'default' => '1',
				'options' => DataFactory::sale_stock_template( 'elementor' )['template'],
				'condition' => array( 'on_sale' => 'yes' ),
			)
		);
		$this->add_control(
			'on_sale_label',
			array(
				'label'     => esc_html__( 'On Sale Label', 'filter-plus' ),
				'type'      => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Place On Sale Label Here', 'filter-plus' ),
				'condition' => array( 'on_sale' => 'yes' ),
			)
		);

		$this->end_controls_section();


		\FilterPlus\Base\SidebarSections::register_elementor_controls( $this, 'woo' );

		$this->start_controls_section(
			'filter-result',
			array(
				'label' => esc_html__( 'Filter Result Options', 'filter-plus' ),
				'tab' => Controls_Manager::TAB_CONTENT,
			)
		);

		// Right Side
		$this->add_control('product_image_size',
			array(
				'label' => esc_html__( 'Image Size', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type' => Controls_Manager::SELECT,
				'default' => 'woocommerce_thumbnail',
				'options' => Helper::product_image_sizes(),
				'disabled' => ! class_exists( 'FilterPlusPro' ),
				'description' => class_exists( 'FilterPlusPro' ) ? '' : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ),
			)
		);
		$this->add_control('image_width',
			array(
				'label' => esc_html__( 'Image Width (px)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type' => Controls_Manager::NUMBER,
				'placeholder' => 300,
				'min' => 1,
				'disabled' => ! class_exists( 'FilterPlusPro' ),
				'condition' => array( 'product_image_size' => 'custom' ),
			)
		);
		$this->add_control('image_height',
			array(
				'label' => esc_html__( 'Image Height (px)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type' => Controls_Manager::NUMBER,
				'placeholder' => 300,
				'disabled' => ! class_exists( 'FilterPlusPro' ),
				'min' => 1,
				'condition' => array( 'product_image_size' => 'custom' ),
			)
		);
        $this->add_control( 'rollover_image', array( 'label' => esc_html__( 'Rollover Image', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'disabled' => ! class_exists( 'FilterPlusPro' ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) ) );
        $this->add_control( 'rollover_image_number', array( 'label' => esc_html__( 'Hover Gallery Image (1-5)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 1, 'disabled' => ! class_exists( 'FilterPlusPro' ), 'condition' => array( 'rollover_image' => 'yes', 'gallery_slider' => '' ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Choose the gallery image shown on hover; the last available image is used when needed.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) ) );
        $this->add_control( 'rollover_effect', array( 'label' => esc_html__( 'Rollover Transition', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => Controls_Manager::SELECT, 'options' => array( 'fade' => 'Fade', 'zoom' => 'Fade + Zoom', 'none' => 'None' ), 'default' => 'fade', 'disabled' => ! class_exists( 'FilterPlusPro' ), 'condition' => array( 'rollover_image' => 'yes', 'gallery_slider' => '' ), 'description' => class_exists( 'FilterPlusPro' ) ? '' : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) ) );
        $this->add_control( 'wishlist', array( 'label' => esc_html__( 'Enable Wishlist', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'disabled' => ! class_exists( 'FilterPlusPro' ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Show a save (heart) button on each card. Logged-in visitors keep saves on their account; guests keep them in the browser.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) ) );
        $this->add_control( 'gallery_slider', array( 'label' => esc_html__( 'Gallery Slider', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => '', 'disabled' => ! class_exists( 'FilterPlusPro' ), 'description' => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ) ) );
		$this->add_control(
			'show_product_attributes',
			array(
				'label'        => esc_html__( 'Show Product Attributes', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'disabled'     => ! class_exists( 'FilterPlusPro' ),
				'description'  => class_exists( 'FilterPlusPro' ) ? esc_html__( 'Show the selected attributes on each product card.', 'filter-plus' ) : esc_html__( 'Upgrade to Pro to use this feature.', 'filter-plus' ),
			)
		);
		$this->add_control(
			'product_attributes',
			array(
				'label'       => esc_html__( 'Attribute List', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'type'        => Controls_Manager::SELECT2,
				'options'     => Helper::woo_attribute_list( 'assoc' ),
				'multiple'    => true,
				'label_block' => true,
				'disabled'    => ! class_exists( 'FilterPlusPro' ),
				'condition'   => array( 'show_product_attributes' => 'yes' ),
				'description' => empty( Helper::woo_attribute_list( 'assoc' ) ) ? esc_html__( 'No attributes found. Add them under Products > Attributes.', 'filter-plus' ) : '',
			)
		);
		$this->add_control('hide_prod_title',
			array(
				'label' => esc_html__( 'Display Title', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control('hide_prod_desc',
			array(
				'label' => esc_html__( 'Display Descrtiption', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control('hide_prod_price',
			array(
				'label' => esc_html__( 'Display Price', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control('hide_prod_add_cart',
			array(
				'label' => esc_html__( 'Display Add to Cart', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control('add_to_cart_text',
			array(
				'label' => esc_html__( 'Add to Cart Text', 'filter-plus' ),
				'type' => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'Add to cart', 'filter-plus' ),
				'condition' => array( 'hide_prod_add_cart' => 'yes' ),
			)
		);
		$this->add_control('hide_prod_rating',
			array(
				'label' => esc_html__( 'Display Rating', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control('sorting',
			array(
				'label' => esc_html__( 'Display Sorting', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'product_categories',
			array(
				'label' => esc_html__( 'Display Categories', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);
		$this->add_control(
			'show_sale_badge',
			array(
				'label' => esc_html__( 'Display On Sale', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->add_control(
			'product_tags',
			array(
				'label' => esc_html__( 'Display Tags', 'filter-plus' ),
				'type' => Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'Show', 'filter-plus' ),
				'label_off' => esc_html__( 'Hide', 'filter-plus' ),
				'return_value' => 'yes',
				'default' => 'yes',
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'readmore_btn_style',
			array(
				'label' => esc_html__( 'Button Style', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'tab' => Controls_Manager::TAB_STYLE,
				'condition' => array( 'food_cat_style' => 'style-4' ),
			)
		);
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'readmore_btn_style_locked',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => esc_html__( 'Button Style controls are a Pro feature.', 'filter-plus' ) . ' <a href="https://wpbens.com/plugins/filter-plus/" target="_blank" rel="noopener">' . esc_html__( 'Upgrade to Pro', 'filter-plus' ) . '</a>',
					'content_classes' => 'filterplus-pro-lock-notice',
				)
			);
		} else {
		$this->add_control(
			'btn_color',
			array(
				'label'         => esc_html__( 'Button Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .readmore-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_hover_color',
			array(
				'label'         => esc_html__( 'Button Hover Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .single-cat-item:hover .readmore-link' => 'color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'btn_bg_color',
			array(
				'label'         => esc_html__( 'Button BG Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .readmore-link' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_control(
			'btn_bg_hover_color',
			array(
				'label'         => esc_html__( 'Button BG Hover Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .single-cat-item:hover .readmore-link' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'         => 'btn_typo',
				'label'         => esc_html__( 'Typography', 'filter-plus' ),
				'selector'     => '{{WRAPPER}} .readmore-link',
			)
		);
		$this->add_responsive_control(
			'btn_width',
			array(
				'label' => esc_html__( 'Width', 'filter-plus' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .readmore-link' => 'width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'btn_height',
			array(
				'label' => esc_html__( 'Height', 'filter-plus' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .readmore-link' => 'min-height: {{SIZE}}{{UNIT}};',
				),
			)
		);
		}
		$this->end_controls_section();

		// Left Side (Filter) Style
		$this->start_controls_section(
			'filter_left_style',
			array(
				'label' => esc_html__( 'Filter Style (Left Side)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'filter_left_style_locked',
				array(
					'type' => Controls_Manager::RAW_HTML,
					'raw'  => esc_html__( 'Left Side style controls are a Pro feature.', 'filter-plus' ) . ' <a href="https://wpbens.com/plugins/filter-plus/" target="_blank" rel="noopener">' . esc_html__( 'Upgrade to Pro', 'filter-plus' ) . '</a>',
					'content_classes' => 'filterplus-pro-lock-notice',
				)
			);
		} else {
		$this->add_control( 'filter_left_title_style_heading', array(
			'label' => esc_html__( 'Filter Title', 'filter-plus' ),
			'type' => Controls_Manager::HEADING,
			'separator' => 'before',
			'classes' => 'filterplus-style-group-heading',
		) );
		$filter_title_selector = '{{WRAPPER}} .shop-sidebar-title, {{WRAPPER}} .shop-sidebar .title-and-clean-area h2, {{WRAPPER}} .shop-sidebar .sidebar-heading, {{WRAPPER}} .main-wrapper-8 .fp8-filter-label';
		$this->add_control( 'filter_title_color', array(
			'label' => esc_html__( 'Text Color', 'filter-plus' ),
			'type' => Controls_Manager::COLOR,
			'selectors' => array( $filter_title_selector => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'filter_title_hover_color', array(
			'label' => esc_html__( 'Hover Color', 'filter-plus' ),
			'type' => Controls_Manager::COLOR,
			'selectors' => array( $filter_title_selector . ':hover' => 'color: {{VALUE}};' ),
		) );
		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
			'name' => 'filter_title_typography',
			'label' => esc_html__( 'Typography', 'filter-plus' ),
			'selector' => $filter_title_selector,
		) );
		$this->add_responsive_control( 'filter_title_font_size', array(
			'label' => esc_html__( 'Font Size', 'filter-plus' ),
			'type' => Controls_Manager::SLIDER,
			'size_units' => array( 'px', 'em', 'rem' ),
			'range' => array( 'px' => array( 'min' => 8, 'max' => 60 ) ),
			'selectors' => array( $filter_title_selector => 'font-size: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_control( 'filter_options_title_style_heading', array(
			'label' => esc_html__( 'Filter Options Title', 'filter-plus' ),
			'type' => Controls_Manager::HEADING,
			'separator' => 'before',
			'classes' => 'filterplus-style-group-heading',
		) );
		$filter_options_title_selector = '{{WRAPPER}} .shop-sidebar .sidebar-label, {{WRAPPER}} .shop-sidebar .filter-param-header, {{WRAPPER}} .main-wrapper-8 .fp8-pill .heading-wrap h4, {{WRAPPER}} .main-wrapper-8 .fp8-pill .rating-label, {{WRAPPER}} .main-wrapper-8 .fp8-pill .dropdown-label';
		$this->add_control( 'filter_options_title_color', array(
			'label' => esc_html__( 'Text Color', 'filter-plus' ),
			'type' => Controls_Manager::COLOR,
			'selectors' => array( $filter_options_title_selector => 'color: {{VALUE}};' ),
		) );
		$this->add_control( 'filter_options_title_hover_color', array(
			'label' => esc_html__( 'Hover Color', 'filter-plus' ),
			'type' => Controls_Manager::COLOR,
			'selectors' => array( $filter_options_title_selector . ':hover' => 'color: {{VALUE}};' ),
		) );
		$this->add_group_control( \Elementor\Group_Control_Typography::get_type(), array(
			'name' => 'filter_options_title_typography',
			'label' => esc_html__( 'Typography', 'filter-plus' ),
			'selector' => $filter_options_title_selector,
		) );
		$this->add_responsive_control( 'filter_options_title_font_size', array(
			'label' => esc_html__( 'Font Size', 'filter-plus' ),
			'type' => Controls_Manager::SLIDER,
			'size_units' => array( 'px', 'em', 'rem' ),
			'range' => array( 'px' => array( 'min' => 8, 'max' => 60 ) ),
			'selectors' => array( $filter_options_title_selector => 'font-size: {{SIZE}}{{UNIT}};' ),
		) );
		$this->add_control( 'filter_left_wrapper_style_heading', array(
			'label' => esc_html__( 'Filter Wrapper', 'filter-plus' ),
			'type' => Controls_Manager::HEADING,
			'separator' => 'before',
			'classes' => 'filterplus-style-group-heading',
		) );
		$this->add_control(
			'filter_left_background_color',
			array(
				'label'     => esc_html__( 'Wrapper Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .shop-sidebar' => 'background-color: {{VALUE}};',
				),
			)
		);
		$this->add_responsive_control(
			'filter_left_section_gap',
			array(
				'label'      => esc_html__( 'Gap Between Filters', 'filter-plus' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .shop-sidebar .sidebar-row' => 'margin-bottom: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'filter_left_margin',
			array(
				'label'      => esc_html__( 'Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .shop-sidebar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'filter_left_padding',
			array(
				'label'      => esc_html__( 'Padding', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .shop-sidebar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		}
		$this->end_controls_section();

		// Right Side (Result) Style — includes overall wrap style plus per-element styling
		$this->start_controls_section(
			'filter_right_style',
			array(
				'label' => esc_html__( 'Filter Result Style (Right Side)', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'filter_right_style_locked',
				array(
					'type' => Controls_Manager::RAW_HTML,
					'raw'  => esc_html__( 'Right Side style controls are a Pro feature.', 'filter-plus' ) . ' <a href="https://wpbens.com/plugins/filter-plus/" target="_blank" rel="noopener">' . esc_html__( 'Upgrade to Pro', 'filter-plus' ) . '</a>',
					'content_classes' => 'filterplus-pro-lock-notice',
				)
			);
			$this->end_controls_section();
		} else {
		$this->add_control(
			'tab_prod_title_heading',
			array( 'label' => esc_html__( 'Title', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'prod_title_color',
			array(
				'label'     => esc_html__( 'Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .product-name a, {{WRAPPER}} .product-style-3 .product-name a, {{WRAPPER}} .product-style-4 .product-name a, {{WRAPPER}} .filter-wp-title a, {{WRAPPER}} .filter-wp-title h2' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'prod_title_hover_color',
			array(
				'label'     => esc_html__( 'Hover Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .product-name a:hover, {{WRAPPER}} .product-style-3 .product-name a:hover, {{WRAPPER}} .product-style-4 .product-name a:hover, {{WRAPPER}} .filter-wp-title a:hover' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'prod_title_typography',
				'label'    => esc_html__( 'Typography', 'filter-plus' ),
				// Grid products use .product-name; list products use .hpcc-name.
				'selector' => '{{WRAPPER}} .product-name a, {{WRAPPER}} .product-style-3 .product-name a, {{WRAPPER}} .product-style-4 .product-name a, {{WRAPPER}} .hpcc-name a, {{WRAPPER}} .filter-wp-title, {{WRAPPER}} .filter-wp-title a, {{WRAPPER}} .filter-wp-title h2',
			)
		);
		$this->add_responsive_control(
			'prod_title_margin',
			array(
				'label'      => esc_html__( 'Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .product-name, {{WRAPPER}} .filter-wp-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'tab_prod_description_heading',
			array( 'label' => esc_html__( 'Description', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'prod_description_color',
			array(
				'label'     => esc_html__( 'Text Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .hpcc-description, {{WRAPPER}} .t3-desc, {{WRAPPER}} .description, {{WRAPPER}} .desc, {{WRAPPER}} .filter-wp-desc' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'prod_description_typography',
				'label'    => esc_html__( 'Typography', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .hpcc-description, {{WRAPPER}} .t3-desc, {{WRAPPER}} .description, {{WRAPPER}} .desc, {{WRAPPER}} .filter-wp-desc',
			)
		);


		$this->add_control(
			'tab_prod_price_heading',
			array( 'label' => esc_html__( 'Price', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'prod_price_color',
			array(
				'label'     => esc_html__( 'Regular Price Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					// Target nested WooCommerce amounts because template 2 assigns colors directly to .amount.
					'{{WRAPPER}} .product-price, {{WRAPPER}} .price-block' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .product-price del, {{WRAPPER}} .product-price del *, {{WRAPPER}} .price-block del, {{WRAPPER}} .price-block del *' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .product-price > .amount, {{WRAPPER}} .product-price > .amount *, {{WRAPPER}} .price-block > .amount, {{WRAPPER}} .price-block > .amount *' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .hpcc-price' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .hpcc-price del, {{WRAPPER}} .hpcc-price del *' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .hpcc-price > .amount, {{WRAPPER}} .hpcc-price > .amount *' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'prod_price_sale_color',
			array(
				'label'     => esc_html__( 'Sale Price Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .product-price ins, {{WRAPPER}} .product-price ins *, {{WRAPPER}} .price-block ins, {{WRAPPER}} .price-block ins *' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .hpcc-price ins, {{WRAPPER}} .hpcc-price ins *' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'prod_price_typography',
				'label'    => esc_html__( 'Typography', 'filter-plus' ),
				// Target WooCommerce's nested price markup too, whose theme styles can
				// otherwise override inherited typography (notably del/ins amounts).
				'selector' => '{{WRAPPER}} .product-price, {{WRAPPER}} .product-price *, {{WRAPPER}} .price-block, {{WRAPPER}} .price-block *, {{WRAPPER}} .hpcc-price, {{WRAPPER}} .hpcc-price *, {{WRAPPER}} .product-style-1 .product-price del, {{WRAPPER}} .product-style-1 .product-price del *, {{WRAPPER}} .product-style-2 .vartical-prod-card-container .product-content .product-price .amount, {{WRAPPER}} .product-style-2 .vartical-prod-card-container .product-content .product-price ins, {{WRAPPER}} .product-style-2 .vartical-prod-card-container .product-content .product-price del, {{WRAPPER}} .product-style-2 .vartical-prod-card-container .product-content .product-price del *',
			)
		);
		$this->add_responsive_control(
			'prod_price_margin',
			array(
				'label'      => esc_html__( 'Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .product-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
					'{{WRAPPER}} .hpcc-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);


		$this->add_control(
			'tab_prod_review_heading',
			array( 'label' => esc_html__( 'Review', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'prod_star_color',
			array(
				'label'     => esc_html__( 'Star Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rating .star-rating span:before' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .woocommerce-product-rating .star-rating span:before' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'prod_star_bg_color',
			array(
				'label'     => esc_html__( 'Star Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .rating .star-rating:before' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .woocommerce-product-rating .star-rating:before' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'prod_review_count_color',
			array(
				'label'     => esc_html__( 'Review Count Text Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .woocommerce-product-rating' => 'color: {{VALUE}};',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'prod_review_typography',
				'label'    => esc_html__( 'Typography', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .woocommerce-product-rating',
			)
		);
		$this->add_responsive_control(
			'prod_review_margin',
			array(
				'label'      => esc_html__( 'Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);


		$this->add_control(
			'tab_cart_icon_heading',
			array( 'label' => esc_html__( 'Cart Icon', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'cart_icon_color',
			array(
				'label'     => esc_html__( 'Icon Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					// Let the SVG inherit the selected color through the public CSS variable,
					// while explicitly setting paths for theme overrides.
					'{{WRAPPER}} .fplus-cart-icon' => '--filter-fplus-cart-icon-color: {{VALUE}} !important;',
					'{{WRAPPER}} .fplus-cart-icon-path' => 'fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'cart_icon_hover_color',
			array(
				'label'     => esc_html__( 'Icon Hover Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .add_to_cart_button:hover .fplus-cart-icon' => '--filter-fplus-cart-icon-color: {{VALUE}} !important;',
					'{{WRAPPER}} .add_to_cart_button:hover .fplus-cart-icon-path' => 'fill: {{VALUE}} !important; stroke: {{VALUE}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'cart_icon_size',
			array(
				'label'      => esc_html__( 'Icon Size', 'filter-plus' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 100 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .fplus-cart-icon' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->add_control(
			'cart_btn_text_color',
			array(
				'label'     => esc_html__( 'Button Text Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .add_to_cart_button > span' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'cart_btn_text_typography',
				'label'    => esc_html__( 'Button Text Typography', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .add_to_cart_button > span',
			)
		);
		$this->add_control(
			'cart_btn_bg_color',
			array(
				'label'     => esc_html__( 'Button Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					// !important: templates 3/4/5/7 hardcode a fixed button background
					// (e.g. `.cart_button-4{background-color:var(--filter-cart-content,#080808)}`,
					// `.product-style-3 .add-to-cart a.add_to_cart_button{background-color:#fff}`)
					// at equal-or-higher specificity, so the plain selector loses/ties on load order.
					'{{WRAPPER}} .add_to_cart_button' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'cart_btn_bg_hover_color',
			array(
				'label'     => esc_html__( 'Button Hover Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .add_to_cart_button:hover' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'cart_btn_border',
				'label'    => esc_html__( 'Border', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .add_to_cart_button',
			)
		);
		$this->add_responsive_control(
			'cart_btn_padding',
			array(
				'label'      => esc_html__( 'Padding', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors'  => array(
					'{{WRAPPER}} .add_to_cart_button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);


		$this->add_control(
			'tab_prod_thumbnail_heading',
			array( 'label' => esc_html__( 'Thumbnail', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_responsive_control(
			'img_width',
			array(
				'label' => esc_html__( 'Width', 'filter-plus' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
					'%' => array(
						'min' => 0,
						'max' => 100,
					),
				),
				'selectors' => array(
					// .cat-thumb doesn't exist on product markup — real wrappers are .product-thumbnail
					// (grid) and .hpcc-image (list). !important needed to beat the plugin's own
					// chained selectors (e.g. template-2's aspect-ratio square box).
					'{{WRAPPER}} .product-thumbnail, {{WRAPPER}} .image-contianer' => 'width: {{SIZE}}{{UNIT}} !important;',
					'{{WRAPPER}} .hpcc-image' => 'width: {{SIZE}}{{UNIT}} !important; min-width: {{SIZE}}{{UNIT}} !important;',
					'{{WRAPPER}} .image-contianer img' => 'width: {{SIZE}}{{UNIT}} !important; max-width: 100% !important;',
				),
			)
		);
		$this->add_responsive_control(
			'img_height',
			array(
				'label' => esc_html__( 'Height', 'filter-plus' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range' => array(
					'px' => array(
						'min' => 0,
						'max' => 1000,
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .product-thumbnail, {{WRAPPER}} .image-contianer' => 'height: {{SIZE}}{{UNIT}} !important; min-height: {{SIZE}}{{UNIT}} !important; aspect-ratio: auto !important;',
					'{{WRAPPER}} .hpcc-image' => 'height: {{SIZE}}{{UNIT}} !important;',
					'{{WRAPPER}} .image-contianer img' => 'height: {{SIZE}}{{UNIT}} !important; max-height: 100% !important; object-fit: cover;',
				),
			)
		);

		$this->add_control(
			'tab_prod_badge_heading',
			array( 'label' => esc_html__( 'Badge', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'badge_bg_color',
			array(
				'label'     => esc_html__( 'Badge Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .filter-cat-badge span, {{WRAPPER}} .filter-cat-badge .fp-tag-chip, {{WRAPPER}} .t3-badges span, {{WRAPPER}} .t4-meta-badges span, {{WRAPPER}} .badge' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'badge_bg_hover_color',
			array(
				'label'     => esc_html__( 'Badge Hover Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .filter-cat-badge span:hover, {{WRAPPER}} .filter-cat-badge a:hover span, {{WRAPPER}} .t3-badges span:hover, {{WRAPPER}} .t3-badges a:hover span, {{WRAPPER}} .t4-meta-badges span:hover, {{WRAPPER}} .t4-meta-badges a:hover span, {{WRAPPER}} .badge:hover' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'badge_text_color',
			array(
				'label'     => esc_html__( 'Badge Text Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .filter-cat-badge span, {{WRAPPER}} .filter-cat-badge .fp-tag-chip, {{WRAPPER}} .t3-badges span, {{WRAPPER}} .t4-meta-badges span, {{WRAPPER}} .badge' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'badge_padding',
			array(
				'label'      => esc_html__( 'Badge Padding', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .filter-cat-badge span, {{WRAPPER}} .filter-cat-badge .fp-tag-chip, {{WRAPPER}} .t3-badges span, {{WRAPPER}} .t4-meta-badges span, {{WRAPPER}} .badge' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'badge_margin',
			array(
				'label'      => esc_html__( 'Badge Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .filter-cat-badge span, {{WRAPPER}} .filter-cat-badge .fp-tag-chip, {{WRAPPER}} .t3-badges span, {{WRAPPER}} .t4-meta-badges span, {{WRAPPER}} .badge' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);


		$this->add_control(
			'tab_selected_filters_heading',
			array( 'label' => esc_html__( 'Selected Filters', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'selected_filter_text_color',
			array(
				'label' => esc_html__( 'Text Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .selected-filter, {{WRAPPER}} .selected-filter .clear-filter, {{WRAPPER}} .selected-filter .filter-tag' => 'color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'selected_filter_hover_text_color',
			array(
				'label' => esc_html__( 'Hover Text Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .selected-filter .filter-tag:hover, {{WRAPPER}} .selected-filter .clear-filter:hover' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'selected_filter_bg_color',
			array(
				'label' => esc_html__( 'Filter Tag Background Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .selected-filter .filter-tag' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'selected_filter_hover_bg_color',
			array(
				'label' => esc_html__( 'Filter Tag Hover Background Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .selected-filter .filter-tag:hover' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'selected_filter_border_color',
			array(
				'label' => esc_html__( 'Filter Tag Border Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .selected-filter .filter-tag' => 'border-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_responsive_control(
			'selected_filter_border_width',
			array(
				'label'      => esc_html__( 'Filter Tag Border Width', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .selected-filter .filter-tag' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name' => 'selected_filter_typography',
				'label' => esc_html__( 'Typography', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .selected-filter, {{WRAPPER}} .selected-filter .filter-tag, {{WRAPPER}} .selected-filter .clear-filter',
			)
		);
		$this->add_responsive_control(
			'selected_filter_tag_padding',
			array(
				'label' => esc_html__( 'Filter Tag Padding', 'filter-plus' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors' => array( '{{WRAPPER}} .selected-filter .filter-tag' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ),
			)
		);
		$this->add_control(
			'tab_result_count_heading',
			array( 'label' => esc_html__( 'Result Count', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'result_count_color',
			array(
				'label'     => esc_html__( 'Text Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .showing, {{WRAPPER}} .showing p, {{WRAPPER}} .showing span' => 'color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'result_count_typography',
				'label'    => esc_html__( 'Typography', 'filter-plus' ),
				'selector' => '{{WRAPPER}} .showing, {{WRAPPER}} .showing p, {{WRAPPER}} .showing span',
			)
		);
		$this->add_responsive_control(
			'result_count_margin',
			array(
				'label'      => esc_html__( 'Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .showing' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);

		$this->add_control(
			'tab_sortbar_heading',
			array( 'label' => esc_html__( 'Sort Bar', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'sortbar_bg_color',
			array(
				'label'     => esc_html__( 'Bar Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'sortbar_border_color',
			array(
				'label'     => esc_html__( 'Bar Border Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar' => 'border-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'sortbar_border_width',
			array(
				'label'      => esc_html__( 'Bar Border Width', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .sort-bar' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'sortbar_padding',
			array(
				'label'      => esc_html__( 'Bar Padding', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .sort-bar' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'sortbar_margin',
			array(
				'label'      => esc_html__( 'Bar Margin', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .sort-bar' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_control(
			'sortbar_toggle_bg_color',
			array(
				'label'     => esc_html__( 'View Button Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar .sorting-bar' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'sortbar_toggle_border_width',
			array(
				'label'      => esc_html__( 'View Button Border Width', 'filter-plus' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px' ),
				'selectors'  => array(
					'{{WRAPPER}} .sort-bar .sorting-bar' => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_control(
			'sortbar_toggle_hover_bg_color',
			array(
				'label'     => esc_html__( 'View Button Hover Background Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar .sorting-bar:hover' => 'background-color: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'sortbar_toggle_icon_color',
			array(
				'label'     => esc_html__( 'View Button Icon Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar .sorting-bar svg, {{WRAPPER}} .sort-bar .sorting-bar svg path' => 'fill: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'sortbar_toggle_hover_icon_color',
			array(
				'label'     => esc_html__( 'View Button Hover Icon Color', 'filter-plus' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .sort-bar .sorting-bar:hover svg, {{WRAPPER}} .sort-bar .sorting-bar:hover svg path' => 'fill: {{VALUE}} !important;',
				),
			)
		);
		$this->add_responsive_control(
			'sortbar_toggle_icon_size',
			array(
				'label'      => esc_html__( 'View Button Icon Size', 'filter-plus' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 8, 'max' => 64 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .sort-bar .sorting-bar svg' => 'width: {{SIZE}}{{UNIT}} !important; height: {{SIZE}}{{UNIT}} !important;',
				),
			)
		);
		$this->add_control(
			'tab_quick_view_heading',
			array( 'label' => esc_html__( 'Quick View', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'quick_view_overlay_color',
			array(
				'label' => esc_html__( 'Overlay Background', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-overlay' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_modal_background',
			array(
				'label' => esc_html__( 'Modal Background', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-modal' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_gallery_background',
			array(
				'label' => esc_html__( 'Gallery Background', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-gallery, body .fp-qv-main-image' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_close_background',
			array(
				'label' => esc_html__( 'Close Button Background', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-close' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_close_icon_color',
			array(
				'label' => esc_html__( 'Close Icon Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-close, body .fp-qv-close svg' => 'color: {{VALUE}} !important; stroke: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_close_hover_background',
			array(
				'label' => esc_html__( 'Close Button Hover Background', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-close:hover' => 'background-color: {{VALUE}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_close_hover_icon_color',
			array(
				'label' => esc_html__( 'Close Icon Hover Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array( 'body .fp-qv-close:hover, body .fp-qv-close:hover svg' => 'color: {{VALUE}} !important; stroke: {{VALUE}} !important;' ),
			)
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array( 'name' => 'quick_view_close_border', 'label' => esc_html__( 'Close Button Border', 'filter-plus' ), 'selector' => 'body .fp-qv-close' )
		);
		$this->add_responsive_control(
			'quick_view_close_radius',
			array(
				'label' => esc_html__( 'Close Button Radius', 'filter-plus' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors' => array( 'body .fp-qv-close' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ),
			)
		);
		$this->add_control(
			'quick_view_title_color',
			array( 'label' => esc_html__( 'Product Title Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-summary h2' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array( 'name' => 'quick_view_title_typography', 'label' => esc_html__( 'Product Title Typography', 'filter-plus' ), 'selector' => 'body .fp-qv-summary h2' )
		);
		$this->add_control(
			'quick_view_category_color',
			array( 'label' => esc_html__( 'Category Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-categories, body .fp-qv-categories a' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array( 'name' => 'quick_view_category_typography', 'label' => esc_html__( 'Category Typography', 'filter-plus' ), 'selector' => 'body .fp-qv-categories' )
		);
		$this->add_control(
			'quick_view_rating_color',
			array( 'label' => esc_html__( 'Review Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-rating, body .fp-qv-rating span' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_star_color',
			array( 'label' => esc_html__( 'Star Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-rating .star-rating span:before' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_price_color',
			array( 'label' => esc_html__( 'Price Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-price, body .fp-qv-price *' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array( 'name' => 'quick_view_price_typography', 'label' => esc_html__( 'Price Typography', 'filter-plus' ), 'selector' => 'body .fp-qv-price, body .fp-qv-price *' )
		);
		$this->add_control(
			'quick_view_description_color',
			array( 'label' => esc_html__( 'Description Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-description, body .fp-qv-description *' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array( 'name' => 'quick_view_description_typography', 'label' => esc_html__( 'Description Typography', 'filter-plus' ), 'selector' => 'body .fp-qv-description, body .fp-qv-description *' )
		);
		$this->add_control(
			'quick_view_form_label_color',
			array( 'label' => esc_html__( 'Option Label Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart .variations th.label, body .fp-qv-cart .quantity:before' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_input_text_color',
			array( 'label' => esc_html__( 'Option and Quantity Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart select, body .fp-qv-cart input.qty' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_input_background',
			array( 'label' => esc_html__( 'Option and Quantity Background', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart select, body .fp-qv-cart input.qty' => 'background-color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array( 'name' => 'quick_view_input_border', 'label' => esc_html__( 'Option and Quantity Border', 'filter-plus' ), 'selector' => 'body .fp-qv-cart select, body .fp-qv-cart input.qty' )
		);
		$this->add_responsive_control(
			'quick_view_input_radius',
			array( 'label' => esc_html__( 'Option and Quantity Radius', 'filter-plus' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( 'body .fp-qv-cart select, body .fp-qv-cart input.qty' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ) )
		);
		$this->add_control(
			'quick_view_button_text_color',
			array( 'label' => esc_html__( 'Add to Cart Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart .single_add_to_cart_button' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_button_background',
			array( 'label' => esc_html__( 'Add to Cart Background', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart .single_add_to_cart_button' => 'background-color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_button_hover_text_color',
			array( 'label' => esc_html__( 'Add to Cart Hover Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart .single_add_to_cart_button:hover' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_button_hover_background',
			array( 'label' => esc_html__( 'Add to Cart Hover Background', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-cart .single_add_to_cart_button:hover' => 'background-color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array( 'name' => 'quick_view_button_typography', 'label' => esc_html__( 'Add to Cart Typography', 'filter-plus' ), 'selector' => 'body .fp-qv-cart .single_add_to_cart_button' )
		);
		$this->add_responsive_control(
			'quick_view_button_radius',
			array( 'label' => esc_html__( 'Add to Cart Radius', 'filter-plus' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%' ), 'selectors' => array( 'body .fp-qv-cart .single_add_to_cart_button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ) )
		);
		$this->add_control(
			'quick_view_details_link_color',
			array( 'label' => esc_html__( 'Details Link Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-details-link' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'quick_view_details_link_hover_color',
			array( 'label' => esc_html__( 'Details Link Hover Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( 'body .fp-qv-details-link:hover' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'tab_prod_grid_heading',
			array( 'label' => esc_html__( 'Grid', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'grid_columns_desktop',
			array(
				'label'       => esc_html__( 'Desktop Columns', 'filter-plus' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 6,
				'step'        => 1,
				'placeholder' => esc_html__( 'e.g. 3', 'filter-plus' ),
			)
		);
		$this->add_control(
			'grid_columns_tablet',
			array(
				'label'       => esc_html__( 'Tablet Columns (≤1024px)', 'filter-plus' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 4,
				'step'        => 1,
				'placeholder' => esc_html__( 'e.g. 2', 'filter-plus' ),
			)
		);
		$this->add_control(
			'grid_columns_mobile',
			array(
				'label'       => esc_html__( 'Mobile Columns (≤480px)', 'filter-plus' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 1,
				'max'         => 2,
				'step'        => 1,
				'placeholder' => esc_html__( 'e.g. 1', 'filter-plus' ),
			)
		);
		$this->end_controls_section();
		}

		// Pagination styling (Pro).
		$this->start_controls_section(
			'pagination_style_section',
			array(
				'label' => esc_html__( 'Pagination Style', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'pagination_style_section_locked',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => esc_html__( 'Pagination Style controls are a Pro feature.', 'filter-plus' ) . ' <a href="https://wpbens.com/plugins/filter-plus/" target="_blank" rel="noopener">' . esc_html__( 'Upgrade to Pro', 'filter-plus' ) . '</a>',
					'content_classes' => 'filterplus-pro-lock-notice',
				)
			);
		} else {
		$this->add_control(
			'pagination_style_heading',
			array( 'label' => esc_html__( 'Pagination', 'filter-plus' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before', 'classes' => 'filterplus-style-group-heading' )
		);
		$this->add_control(
			'pagination_text_color',
			array( 'label' => esc_html__( 'Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .pagination li, {{WRAPPER}} .pagination li a' => 'color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'pagination_background_color',
			array( 'label' => esc_html__( 'Background Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .pagination li' => 'background-color: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'pagination_hover_text_color',
			array(
				'label' => esc_html__( 'Hover Text Color', 'filter-plus' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .pagination li:hover, {{WRAPPER}} .pagination li:hover *' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .pagination li:hover svg, {{WRAPPER}} .pagination li:hover svg path' => 'fill: {{VALUE}} !important;',
				),
			)
		);
		$this->add_control(
			'pagination_hover_background_color',
			array( 'label' => esc_html__( 'Hover Background Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .pagination li:hover' => 'background-color: {{VALUE}} !important;' ) )
		);
		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array( 'name' => 'pagination_border', 'label' => esc_html__( 'Border', 'filter-plus' ), 'selector' => '{{WRAPPER}} .pagination li' )
		);
		$this->add_responsive_control(
			'pagination_border_radius',
			array( 'label' => esc_html__( 'Border Radius', 'filter-plus' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%', 'em' ), 'selectors' => array( '{{WRAPPER}} .pagination li' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;' ) )
		);
		$this->add_control(
			'pagination_active_text_color',
			array( 'label' => esc_html__( 'Active Text Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .pagination li.active, {{WRAPPER}} .pagination li.active a' => 'color: {{VALUE}} !important;', '{{WRAPPER}} .pagination li.active svg' => 'fill: {{VALUE}} !important;' ) )
		);
		$this->add_control(
			'pagination_active_background_color',
			array( 'label' => esc_html__( 'Active Background Color', 'filter-plus' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .pagination li.active' => 'background-color: {{VALUE}} !important;' ) )
		);
		}
		$this->end_controls_section();

		// Advance Style (bottom of Style tab)
		$this->start_controls_section(
			'advance_style',
			array(
				'label' => esc_html__( 'Advance Style', 'filter-plus' ) . ( class_exists( 'FilterPlusPro' ) ? '' : ' (Pro)' ),
				'tab' => Controls_Manager::TAB_STYLE,
			)
		);
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$this->add_control(
				'advance_style_locked',
				array(
					'type'            => Controls_Manager::RAW_HTML,
					'raw'             => esc_html__( 'Advance Style controls are a Pro feature.', 'filter-plus' ) . ' <a href="https://wpbens.com/plugins/filter-plus/" target="_blank" rel="noopener">' . esc_html__( 'Upgrade to Pro', 'filter-plus' ) . '</a>',
					'content_classes' => 'filterplus-pro-lock-notice',
				)
			);
		} else {
		$this->add_control(
			'box_bg_color',
			array(
				'label'         => esc_html__( 'Box Background Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .category-list-style4 .single-cat-item' => 'background-color: {{VALUE}};',
				),
				'condition' => array( 'food_cat_style' => array( 'style-4' ) ),
			)
		);

		$this->add_control(
			'box_bg_hover_color',
			array(
				'label'         => esc_html__( 'Box Hover Bacground Color', 'filter-plus' ),
				'type'         => Controls_Manager::COLOR,
				'selectors'     => array(
					'{{WRAPPER}} .category-list-style4 .single-cat-item:hover' => 'background-color: {{VALUE}};',
				),
				'condition' => array( 'food_cat_style' => array( 'style-4' ) ),
			)
		);

		$this->add_responsive_control(
			'box_border_radius',
			array(
				'label' => esc_html__( 'Border Radius', 'filter-plus' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors' => array(
					'{{WRAPPER}} .single-cat-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'box_margin',
			array(
				'label' => esc_html__( 'Margin', 'filter-plus' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em' ),
				'selectors' => array(
					'{{WRAPPER}} .single-cat-item' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		}
		$this->end_controls_section();
	}

	/**
	 * Render widget
	 */
	protected function render() {
		$settings = $this->get_settings();

		if ( ! $this->is_elementor_preview() ) {
			\FilterPlus\Base\DataFactory::instance()->woo_render_html( $settings );
			return;
		}

		$products_html = $this->get_editor_products_html( $settings );

		ob_start();
		\FilterPlus\Base\DataFactory::instance()->woo_render_html( $settings );
		$widget_html = ob_get_clean();

		if ( ! empty( $products_html ) ) {
			$widget_html = preg_replace_callback(
				'/<div(\b[^>]*class="[^"]*prods-grid-view[^"]*"[^>]*)>/s',
				function ( $matches ) use ( $products_html ) {
					return '<div' . $matches[1] . ' data-editor-products="1">' . $products_html;
				},
				$widget_html,
				1
			);
		}

		$pagination_html = $this->get_editor_pagination_html( $settings );
		if ( ! empty( $pagination_html ) ) {
			$footer_layout = preg_match( '/<div\b[^>]*class="[^"]*pagination-footer[^"]*"[^>]*>.*?<div\b[^>]*class="[^"]*showing[^"]*"/s', $widget_html )
				? 'two-section'
				: 'one-section';
			$widget_html = preg_replace(
				'/(<div\b[^>]*class="[^"]*pagination-footer)([^"]*")/',
				'$1 ' . $footer_layout . '$2',
				$widget_html,
				1
			);
			$widget_html = preg_replace_callback(
				'/<div(\b[^>]*class="[^"]*\bnaviation\b[^"]*"[^>]*)>\s*<\/div>/s',
				function ( $matches ) use ( $pagination_html ) {
					return '<div' . $matches[1] . '>' . $pagination_html . '</div>';
				},
				$widget_html,
				1
			);
		}

		echo $widget_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML from ob_get_clean()
	}

	private function is_elementor_preview() {
		return defined( 'ELEMENTOR_VERSION' ) && (
			( isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) ||
			isset( $_GET['elementor-preview'] ) // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		);
	}

	private function get_editor_products_html( $settings ) {
		$data             = \FilterPlus\Base\DataFactory::instance()->woo_process_data( $settings );
		$template         = ! empty( $data['template'] )           ? $data['template']           : '1';
		$no_of_items      = ! empty( $data['no_of_items'] )        ? $data['no_of_items']         : 9;
		$masonry_style    = ! empty( $data['masonry_style'] )      ? $data['masonry_style']       : 'no';
		$pagination_style = ! empty( $data['pagination_style'] )   ? $data['pagination_style']    : 'numbers';
		$product_tags     = ! empty( $data['product_tags'] )       ? $data['product_tags']        : 'yes';
		$product_categories = ! empty( $data['product_categories'] ) ? $data['product_categories'] : 'yes';
		$hide_prod_add_cart = ! empty( $data['hide_prod_add_cart'] ) ? $data['hide_prod_add_cart'] : 'yes';
		$hide_prod_title  = ! empty( $data['hide_prod_title'] )    ? $data['hide_prod_title']     : 'yes';
		$hide_prod_desc   = ! empty( $data['hide_prod_desc'] )     ? $data['hide_prod_desc']      : 'yes';
		$hide_prod_rating = ! empty( $data['hide_prod_rating'] )   ? $data['hide_prod_rating']    : 'yes';
		$hide_prod_price  = ! empty( $data['hide_prod_price'] )    ? $data['hide_prod_price']     : 'yes';
		$add_to_cart_text = ! empty( $data['add_to_cart_text'] )   ? $data['add_to_cart_text']    : '';
		$product_image_size = ! empty( $data['product_image_size'] ) ? $data['product_image_size'] : 'woocommerce_thumbnail';
		$image_width  = ! empty( $data['image_width'] )  ? $data['image_width']  : '';
		$image_height = ! empty( $data['image_height'] ) ? $data['image_height'] : '';

		// Try free plugin template first, then fall back to pro plugin template directory.
		$tpl_file = \FilterPlus::locate_template( "woo-filter/template-{$template}/right-side/product-template.php" );
		if ( ! file_exists( $tpl_file ) && class_exists( 'FilterPlusPro' ) ) {
			$folder   = in_array( (int) $template, [ 5, 7, 8 ], true ) ? 'bottom' : 'right-side';
			$tpl_file = \FilterPlusPro::locate_template( "woo-filter/template-{$template}/{$folder}/product-template.php" );
		}
		if ( file_exists( $tpl_file ) ) {
			include_once $tpl_file;
		}

		// Pro templates define filterplus_pro_render_grid_product; free templates define filterplus_render_grid_product.
		$render_fn = function_exists( 'filterplus_pro_render_grid_product' )
			? 'filterplus_pro_render_grid_product'
			: ( function_exists( 'filterplus_render_grid_product' ) ? 'filterplus_render_grid_product' : null );

		if ( ! $render_fn ) {
			return '';
		}

		// Use a direct query to avoid the tax_query-with-empty-terms issue in the editor context.
		$posts = get_posts( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => $no_of_items,
		) );

		if ( empty( $posts ) ) {
			return '';
		}

		$param = array(
			'template'           => $template,
			'post_author'        => 'no',
			'filter_type'        => 'product',
			'masonry_style'      => $masonry_style,
			'product_categories' => $product_categories,
			'product_tags'       => $product_tags,
			'add_to_cart_text'   => $add_to_cart_text,
			'product_image_size' => $product_image_size,
			'image_width'        => $image_width,
			'image_height'       => $image_height,
		);
		$products = \FilterPlus\Core\Frontend\SearchFilter\Actions::process_product_data( $posts, $param );

		ob_start();
		if ( 'yes' === $masonry_style ) {
			echo '<div class="grid-sizer"></div><div class="gutter-sizer"></div>';
		}
		// Same renderer as the frontend AJAX and the Gutenberg preview, so
		// rollover, gallery slider and product attributes show here too.
		$rendered = \FilterPlus\Core\Frontend\SearchFilter\Actions::instance()->render_products_html(
			$products,
			'product',
			$template,
			array(
				'hide_prod_add_cart'      => $hide_prod_add_cart,
				'hide_prod_title'         => $hide_prod_title,
				'hide_prod_desc'          => $hide_prod_desc,
				'hide_prod_rating'        => $hide_prod_rating,
				'hide_prod_price'         => $hide_prod_price,
				'rollover_image'          => ! empty( $data['rollover_image'] ) ? $data['rollover_image'] : 'no',
				'rollover_image_number'   => ! empty( $data['rollover_image_number'] ) ? $data['rollover_image_number'] : 1,
				'rollover_effect'         => ! empty( $data['rollover_effect'] ) ? $data['rollover_effect'] : 'fade',
				'gallery_slider'          => ! empty( $data['gallery_slider'] ) ? $data['gallery_slider'] : 'no',
				'wishlist'                => ! empty( $data['wishlist'] ) ? $data['wishlist'] : 'no',
				'show_product_attributes' => ! empty( $data['show_product_attributes'] ) ? $data['show_product_attributes'] : 'no',
				'product_attributes'      => ! empty( $data['product_attributes'] ) ? $data['product_attributes'] : '',
			)
		);
		echo $rendered['grid']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- template output
		return ob_get_clean();
	}

	/**
	 * Render sample pagination in Elementor's editor preview.
	 *
	 * The editor product cards are rendered server-side, while the frontend
	 * AJAX request that normally fills the pagination container is not run in
	 * the editor preview.
	 *
	 * @param array $settings Widget settings.
	 * @return string
	 */
	private function get_editor_pagination_html( $settings ) {
		$data = \FilterPlus\Base\DataFactory::instance()->woo_process_data( $settings );
		$per_page = ! empty( $data['no_of_items'] ) ? absint( $data['no_of_items'] ) : 9;
		$style    = ! empty( $data['pagination_style'] ) ? sanitize_key( $data['pagination_style'] ) : 'numbers';

		if ( $per_page < 1 ) {
			return '';
		}

		$product_counts = wp_count_posts( 'product' );
		$total_products = isset( $product_counts->publish ) ? absint( $product_counts->publish ) : 0;
		$total_pages    = (int) ceil( $total_products / $per_page );

		return \FilterPlus\Core\Frontend\SearchFilter\Templates\Templates::instance()->pagination( array(
			'totalPages' => $total_pages,
			'page'       => 1,
			'template'   => $style,
		) );
	}

}
