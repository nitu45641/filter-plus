<?php
/**
 * Filter Plus Shortcodes
 *
 * @package Filter_Plus
 * @since 1.0.0
 */
defined( 'ABSPATH' ) || exit;

use \FilterPlus\Base\DataFactory;
use \FilterPlus\Utils\Helper as Helper;
?>
<div class="content-wrapper">
	<div class="shortcode-block" data-name="filter_products">
		<h1 class="mt-1 mb-0 font_bold font_18"><?php esc_html_e("Available WooCommerce Filter Section","filter-plus"); ?></h1>
		<?php
			// templates
			$filterplus_doc_url 	= '<a target="_blank" href="https://wpbens.com/docs/filter-plus/woocommerce/product-filter/"> [' . esc_html__( 'Documentation Link', 'filter-plus' ) . '] </a>';
			$filterplus_docs 		= '<div class="documentation mb-1"><div class="doc">' . esc_html__( 'Gutenberg Block,Elementor widget is available for filter features.', 'filter-plus' ) . ' ' . $filterplus_doc_url . '</div></div>';
			echo wp_kses_post( $filterplus_docs );
		?>
		<?php
			// general settings (not a sidebar section, so never draggable)
			filterplus_field_group_start( 'woo_general', esc_html__( 'General Settings', 'filter-plus' ), true, false );

			// apply button mode
			$filterplus_args = array('label'=>esc_html__("Apply Button Mode:","filter-plus"),'id' => 'apply_button_mode','data_label' => 'apply_button_mode');
			filterplus_checkbox_field($filterplus_args);

			// apply button label
			$filterplus_args = array('label'=>esc_html__("Apply Button Label:","filter-plus"),'id' => 'apply_button_label',
			'placeholder'=>esc_html__("Apply","filter-plus"),
			'data_label' => 'apply_button_label','condition_class' => 'apply_button_mode d-none');
			filterplus_number_input_field($filterplus_args);

			// reset button label
			$filterplus_args = array('label'=>esc_html__("Reset Button Label:","filter-plus"),'id' => 'reset_button_label',
			'placeholder'=>esc_html__("Reset","filter-plus"),
			'data_label' => 'reset_button_label','condition_class' => 'apply_button_mode d-none');
			filterplus_number_input_field($filterplus_args);

			// masonry style
			$filterplus_args = array('label'=>esc_html__("Masonry Style:","filter-plus"),'id' => 'masonry_style','data_label' => 'masonry_style');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args 		= array('label'=>esc_html__("Select Template:","filter-plus"),'id' => 'template',
			'data_label' => 'template','options'=>[1,2,3,4,5,6,7,8,9],'type'=>'template' );

			if ( $filterplus_disable ) {
				$filterplus_args['template_disable'] = 1;
			}
			filterplus_select_field($filterplus_args);

			// Title
			$filterplus_args        = array('label'=>esc_html__("Title:","filter-plus"),'id' => 'title',
			'placeholder'=>esc_html__("Place Title","filter-plus"),
			'value' => esc_html__("Filters","filter-plus"), 'send_empty' => true,
			'data_label' => 'title');

			filterplus_number_input_field($filterplus_args);


			$filterplus_args 		= array('label'=>esc_html__("Filter Position:","filter-plus"),'id' => 'filter_position',
			'data_label' => 'filter_position','options'=> Helper::filter_position(),'type'=>'random' );
			filterplus_select_field($filterplus_args);

			$filterplus_args 		= array('label'=>esc_html__("Pagination Style:","filter-plus"),'id' => 'pagination_style',
			'data_label' => 'pagination_style','options'=> Helper::pagination_style(),'type'=>'random' );
			filterplus_select_field($filterplus_args);

			// Limit
			$filterplus_args        = array('label'=>esc_html__("No of Items Per Page:","filter-plus"),'id' => 'no_of_items',
			'placeholder'=>esc_html__("Place No of Items Per Page","filter-plus"), 'field_type'=> 'number',
			'data_label' => 'no_of_items');
			filterplus_number_input_field($filterplus_args);

			filterplus_field_group_end();

			filterplus_field_groups_start();
			filterplus_field_group_start( 'woo_search', esc_html__( 'Search Filter', 'filter-plus' ) );
			// show / hide the search box in the filter sidebar
			$filterplus_args = array('label'=>esc_html__("Show Search:","filter-plus"),'id' => 'show_search','data_label' => 'show_search','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);
			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_category', esc_html__( 'Category Filter', 'filter-plus' ) );

			// categories template
			$filterplus_args 		= array('label'=>esc_html__("Select Category Filter Template:","filter-plus"),'id' => 'category_template',
			'data_label' => 'category_template','options'=> DataFactory::category_template()['template'],
			'type'=>'named_template' , 'template_disable' => DataFactory::category_template()['template_disable'] );
			filterplus_select_field($filterplus_args);

			// categories
			$filterplus_args        = array('label'=>esc_html__("Category Label:","filter-plus"),'id' => 'category_label',
			'placeholder'=>esc_html__("Place Category Label Here","filter-plus"),
			'data_label' => 'category_label');
			filterplus_number_input_field($filterplus_args);

			$filterplus_get_categories = Helper::get_categories();

			$filterplus_args = array('label'=>esc_html__("Include Categories:","filter-plus"),'id' => 'woo_pro_categories',
			'select_type'=>'multiple','data_label' => 'categories','options'=>$filterplus_get_categories);
			filterplus_select_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Exclude Categories:","filter-plus"),'id' => 'woo_exclude_categories',
			'select_type'=>'multiple','data_label' => 'exclude_categories','options'=>$filterplus_get_categories,
			'disable' => class_exists('FilterPlusPro') ? false : true);
			filterplus_select_field($filterplus_args);

			// Category Sort By
			$filterplus_args = array(
				'label'      => esc_html__( 'Category Sort By:', 'filter-plus' ),
				'id'         => 'category_orderby',
				'data_label' => 'category_orderby',
				'options'    => array(
					''          => esc_html__( 'Default', 'filter-plus' ),
					'name'      => esc_html__( 'A-Z (Name)', 'filter-plus' ),
					'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
					'count'     => esc_html__( 'Product Count', 'filter-plus' ),
				),
				'type'       => 'random',
			);
			filterplus_select_field( $filterplus_args );

			// hide empty categories
			$filterplus_args = array('label'=>esc_html__("Hide Empty Category:","filter-plus"),'id' => 'hide_empty_cat','data_label' => 'hide_empty_cat');
			filterplus_checkbox_field($filterplus_args);
			// sub categories
			$filterplus_args = array('label'=>esc_html__("Show Sub Categories:","filter-plus"),'id' => 'woo_sub_categories','data_label' => 'sub_categories');
			filterplus_checkbox_field($filterplus_args);

			// wrap sub categories
			$filterplus_args = array('label'=>esc_html__("Wrap Sub Categories:","filter-plus"),'id' => 'woo_wrap_sub_categories','data_label' => 'wrap_sub_categories','condition_class' => 'woo_sub_categories d-none','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Show Product Count:","filter-plus"),'id' => 'woo_product_count','data_label' => 'product_count');
			filterplus_checkbox_field($filterplus_args);
			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_brand', esc_html__( 'Brand Filter', 'filter-plus' ) );
			// show brands
			$filterplus_brand_pro = \FilterPlus\Utils\Helper::is_brand_filter_available();
			$filterplus_args = array('label'=>esc_html__("Show Brands:","filter-plus"),'id' => 'show_brands','data_label' => 'show_brands',
			'disable' => ! $filterplus_brand_pro);
			filterplus_checkbox_field($filterplus_args);

			if ( $filterplus_brand_pro ) :

			// brand template
			$filterplus_args = array(
				'label'           => esc_html__( 'Brand Filter Template:', 'filter-plus' ),
				'id'              => 'brand_template',
				'data_label'      => 'brand_template',
				'options'         => DataFactory::brand_template()['template'],
				'type'            => 'named_template',
				'selected'        => '1',
				'condition_class' => 'show_brands d-none',
			);
			filterplus_select_field( $filterplus_args );

			$filterplus_args = array('label'=>esc_html__("Brand Label:","filter-plus"),'id' => 'brand_label',
			'placeholder'=>esc_html__("Brands","filter-plus"),
			'data_label' => 'brand_label','condition_class' => "show_brands d-none",
			'value' => '');
			filterplus_number_input_field($filterplus_args);

			$filterplus_brand_list = Helper::get_brands( '', array( 'hide_empty' => 'no' ) );
			if ( ! empty( $filterplus_brand_list ) ) {
				$filterplus_args = array('label'=>esc_html__("Brand List:","filter-plus"),'id' => 'woo_brands',
				'data_label' => 'brands','options'=> $filterplus_brand_list, 'select_type' => 'multiple', 'condition_class' => "show_brands d-none");
				filterplus_select_field($filterplus_args);
			} else {
				$filterplus_brand_tax = Helper::brand_taxonomy();
				?>
				<div class="single-block show_brands d-none">
					<div class="form-label"><?php esc_html_e( 'Brand List:', 'filter-plus' ); ?></div>
					<div class="input-section">
						<?php if ( '' === $filterplus_brand_tax ) : ?>
							<?php esc_html_e( 'No brand taxonomy found. Enable WooCommerce Brands or a brand plugin.', 'filter-plus' ); ?>
						<?php else : ?>
							<?php esc_html_e( 'No brands found.', 'filter-plus' ); ?>
							<a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=' . $filterplus_brand_tax . '&post_type=product' ) ); ?>" target="_blank"><?php esc_html_e( 'Add brands', 'filter-plus' ); ?></a>
						<?php endif; ?>
					</div>
				</div>
				<?php
			}

			$filterplus_args = array(
				'label'           => esc_html__( 'Brand Sort By:', 'filter-plus' ),
				'id'              => 'brand_orderby',
				'data_label'      => 'brand_orderby',
				'options'         => array(
					''          => esc_html__( 'A-Z (Name)', 'filter-plus' ),
					'name-desc' => esc_html__( 'Z-A (Name)', 'filter-plus' ),
					'count'     => esc_html__( 'Product Count', 'filter-plus' ),
				),
				'type'            => 'random',
				'condition_class' => 'show_brands d-none',
			);
			filterplus_select_field( $filterplus_args );

			$filterplus_args = array('label'=>esc_html__("Hide Empty Brands:","filter-plus"),'id' => 'hide_empty_brand','data_label' => 'hide_empty_brand','condition_class' => "show_brands d-none",'checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Show Brand Product Count:","filter-plus"),'id' => 'brand_count','data_label' => 'brand_count','condition_class' => "show_brands d-none",'checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);
			endif;
			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_color', esc_html__( 'Color Filter', 'filter-plus' ) );
			// colors
			$filterplus_args = array('label'=>esc_html__("Show Color:","filter-plus"),'id' => 'show_colors','data_label' => 'colors');
			filterplus_checkbox_field($filterplus_args);

			// color template
			$filterplus_args 		= array(
			'label'=>esc_html__("Color Filter Template:","filter-plus"),'id' => 'color_template',
			'data_label' => 'color_template','options'=> DataFactory::color_template()['template'],'type'=>'named_template','selected'=>'1',
			'condition_class' => "show_colors d-none", 'template_disable' => DataFactory::color_template()['template_disable']
			);
			filterplus_select_field($filterplus_args);

			$filterplus_args        = array('label'=>esc_html__("Color Label:","filter-plus"),
			'id' => 'color_label',
			'condition_class' => "show_colors d-none",
			'placeholder'=>esc_html__("Place Color Label Here","filter-plus"),
			'data_label' => 'color_label');
			filterplus_number_input_field($filterplus_args);


			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_size', esc_html__( 'Size Filter', 'filter-plus' ) );
			// sizes
			$filterplus_args = array('label'=>esc_html__("Show Size:","filter-plus"),'id' => 'show_size','data_label' => 'size');
		 	filterplus_checkbox_field($filterplus_args);

			// size template
			$filterplus_args = array(
				'label'           => esc_html__( 'Size Filter Template:', 'filter-plus' ),
				'id'              => 'size_template',
				'data_label'      => 'size_template',
				'options'         => DataFactory::size_template()['template'],
				'template_disable' => DataFactory::size_template()['template_disable'],
				'type'            => 'named_template',
				'selected'        => '1',
				'condition_class' => 'show_size d-none',
			);
			filterplus_select_field( $filterplus_args );

			$filterplus_args        = array('label'=>esc_html__("Size Label:","filter-plus"),
			'id' => 'size_label',
			'condition_class' => "show_size d-none",
			'placeholder'=>esc_html__("Place Size Label Here","filter-plus"),
			'data_label' => 'size_label');
			filterplus_number_input_field($filterplus_args);

			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_tags', esc_html__( 'Tag Filter', 'filter-plus' ) );
			// show tags
			$filterplus_args = array('label'=>esc_html__("Show Tags:","filter-plus"),'id' => 'show_tags','data_label' => 'show_tags');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Tag Label:","filter-plus"),'id' => 'tag_label',
			'placeholder'=>esc_html__("Place Tag Label Here","filter-plus"),
			'data_label' => 'tag_label','condition_class' => "show_tags d-none",
			'value' => '');
			filterplus_number_input_field($filterplus_args);

			// get tag list
			$filterplus_get_tags   = Helper::get_product_tags('product_tag');

			$filterplus_args       = array('label'=>esc_html__("Tag List:","filter-plus"),'id' => 'woo_pro_tags',
			'data_label' => 'tags','options'=>$filterplus_get_tags , 'select_type' => 'multiple',  'condition_class' => "show_tags d-none");

			filterplus_select_field($filterplus_args);

			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_attributes', esc_html__( 'Attribute Filter', 'filter-plus' ) );
			// show attributes
			$filterplus_args = array('label'=>esc_html__("Show Attributes:","filter-plus"),'id' => 'show_attributes','data_label' => 'show_attributes');
			filterplus_checkbox_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Attribute Label:","filter-plus"),'id' => 'attribute_label',
			'placeholder'=>esc_html__("Place Attribute Label Here","filter-plus"),
			'data_label' => 'attribute_label',
			'condition_class' => "show_attributes d-none");
			filterplus_number_input_field($filterplus_args);

			// attribute template
			$filterplus_args = array(
				'label'           => esc_html__( 'Attribute Filter Template:', 'filter-plus' ),
				'id'              => 'attribute_template',
				'data_label'      => 'attribute_template',
				'options'         => DataFactory::attribute_template()['template'],
				'template_disable' => DataFactory::attribute_template()['template_disable'],
				'type'            => 'named_template',
				'selected'        => '1',
				'condition_class' => 'show_attributes d-none',
			);
			filterplus_select_field( $filterplus_args );

			// get attributes list
			global $product;
			$filterplus_get_attributes     = class_exists('WooCommerce') ? wc_get_attribute_taxonomies() : array();
			$filterplus_args               = array('label'=>esc_html__("Attribute List:","filter-plus"),'id' => 'woo_pro_attributes',
			'data_label' => 'attributes', 'options'=>$filterplus_get_attributes , 'select_type' => 'multiple', 'condition_class' => "show_attributes d-none" , 'type'=>'attributes');
			filterplus_select_field($filterplus_args);

			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_price', esc_html__( 'Price Range Filter', 'filter-plus' ) );
			// show price range
			$filterplus_args = array('label'=>esc_html__("Show Price Range:","filter-plus"),'id' => 'show_price_range','data_label' => 'show_price_range');
			filterplus_checkbox_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Price Range Label:","filter-plus"),
			'placeholder'=>esc_html__("Place Price Range Label Here","filter-plus"),
			'id' => 'price_range_label','data_label' => 'price_range_label',
			'condition_class' => "show_price_range d-none");
			filterplus_number_input_field($filterplus_args);

			// price range template
			$filterplus_args = array(
				'label'            => esc_html__( 'Price Range Template:', 'filter-plus' ),
				'id'               => 'price_range_template',
				'data_label'       => 'price_range_template',
				'options'          => DataFactory::price_range_template()['template'],
				'template_disable' => DataFactory::price_range_template()['template_disable'],
				'type'             => 'named_template',
				'selected'         => '1',
				'condition_class'  => 'show_price_range d-none',
			);
			filterplus_select_field( $filterplus_args );

			$filterplus_args = array(
				'label'           => esc_html__( 'Minimum Price Range:', 'filter-plus' ),
				'placeholder'     => esc_html__( 'Lowest product price', 'filter-plus' ),
				'id'              => 'min_price_range',
				'data_label'      => 'min_price_range',
				'field_type'      => 'number',
				'min'             => 1,
				'condition_class' => 'show_price_range d-none',
				'disable'         => class_exists( 'FilterPlusPro' ) ? false : true,
			);
			filterplus_number_input_field( $filterplus_args );

			$filterplus_args = array(
				'label'           => esc_html__( 'Maximum Price Range:', 'filter-plus' ),
				'placeholder'     => esc_html__( 'Highest product price', 'filter-plus' ),
				'id'              => 'max_price_range',
				'data_label'      => 'max_price_range',
				'field_type'      => 'number',
				'min'             => 1,
				'condition_class' => 'show_price_range d-none',
				'disable'         => class_exists( 'FilterPlusPro' ) ? false : true,
			);
			filterplus_number_input_field( $filterplus_args );


			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_reviews', esc_html__( 'Review Filter', 'filter-plus' ) );
			// show reviews
			$filterplus_args = array('label'=>esc_html__("Show Reviews:","filter-plus"),'id' => 'show_reviews','data_label' => 'show_reviews');
			filterplus_checkbox_field($filterplus_args);

			// review template
			$filterplus_args 		= array(
			'label'=>esc_html__("Select Review Filter Template:","filter-plus"),'id' => 'review_template',
			'data_label' => 'review_template','options'=> DataFactory::review_template()['template'],'type'=>'template',
			'condition_class' => "show_reviews d-none", 'template_disable' => DataFactory::review_template()['template_disable']
			);
			filterplus_select_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Review Label:","filter-plus"),
			'placeholder'=>esc_html__("Place Review Label Here","filter-plus"),
			'id' => 'review_label','data_label' => 'review_label',
			'condition_class' => "show_reviews d-none");
			filterplus_number_input_field($filterplus_args);


			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_stock', esc_html__( 'Stock Filter', 'filter-plus' ) );
			// filter by stock
			$filterplus_args = array('label'=>esc_html__("Filter By Stock:","filter-plus"),'id' => 'stock','data_label' => 'stock');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Stock Label:","filter-plus"),'id' => 'stock_label',
			'placeholder'=>esc_html__("Place Stock Label Here","filter-plus"),
			'data_label' => 'stock_label','condition_class' => 'stock d-none' );
			filterplus_number_input_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Stock Filter Layout:","filter-plus"),'id' => 'stock_template',
			'data_label' => 'stock_template','options'=> DataFactory::sale_stock_template()['template'],'type'=>'named_template',
			'condition_class' => 'stock d-none','template_disable' => DataFactory::sale_stock_template()['template_disable'] );
			filterplus_select_field($filterplus_args);

			filterplus_field_group_end();

			filterplus_field_group_start( 'woo_on_sale', esc_html__( 'On Sale Filter', 'filter-plus' ) );
			// filter by on sale
			$filterplus_args = array('label'=>esc_html__("Filter By On Sale:","filter-plus"),'id' =>'on_sale','data_label' => 'on_sale');
			filterplus_checkbox_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("On Sale Label:","filter-plus"),
			'placeholder'=>esc_html__("Place On Sale Label Here","filter-plus"),
			'id' => 'on_sale_label','data_label' => 'on_sale_label',
			'condition_class' => "on_sale d-none");

			filterplus_number_input_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("On Sale Filter Layout:","filter-plus"),'id' => 'on_sale_template',
			'data_label' => 'on_sale_template','options'=> DataFactory::sale_stock_template()['template'],'type'=>'named_template',
			'condition_class' => 'on_sale d-none','template_disable' => DataFactory::sale_stock_template()['template_disable'] );
			filterplus_select_field($filterplus_args);

			filterplus_field_group_end();
			filterplus_field_groups_end();

		?>

		<h1 class="font_bold font_18 mb-1"><?php esc_html_e("Filter Result Products","filter-plus"); ?></h1>

		<?php

			// Product Grid Columns - one row, three device inputs (same names/ids as before)
			$filterplus_grid_cols = array(
				'grid_columns_desktop' => array( esc_html__( 'Desktop', 'filter-plus' ), '3' ),
				'grid_columns_tablet'  => array( esc_html__( 'Tablet', 'filter-plus' ), '2' ),
				'grid_columns_mobile'  => array( esc_html__( 'Mobile', 'filter-plus' ), '1' ),
			);
			?>
			<div class="single-block flp-columns-row">
				<div class="form-label"><?php esc_html_e( 'Grid Columns:', 'filter-plus' ); ?></div>
				<div class="flp-columns-inputs">
					<?php foreach ( $filterplus_grid_cols as $filterplus_col_key => $filterplus_col ) : ?>
					<label class="input-section flp-col-field" for="<?php echo esc_attr( $filterplus_col_key ); ?>">
						<span class="flp-col-label"><?php echo esc_html( $filterplus_col[0] ); ?></span>
						<input type="number" min="1" name="<?php echo esc_attr( $filterplus_col_key ); ?>" id="<?php echo esc_attr( $filterplus_col_key ); ?>"
							data-option="<?php echo esc_attr( $filterplus_col_key ); ?>" value=""
							placeholder="<?php echo esc_attr( $filterplus_col[1] ); ?>" />
					</label>
					<?php endforeach; ?>
				</div>
			</div>
			<?php

			// show title
			$filterplus_args = array('label'=>esc_html__("Show Title:","filter-plus"),'id' => 'hide_prod_title',
			'data_label' => 'hide_prod_title','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			// show description
			$filterplus_args = array('label'=>esc_html__("Show Description:","filter-plus"),'id' => 'hide_prod_desc',
			'data_label' => 'hide_prod_desc','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			// show price
			$filterplus_args = array('label'=>esc_html__("Show Price:","filter-plus"),'id' => 'hide_prod_price',
			'data_label' => 'hide_prod_price','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			// show Add to Cart
			$filterplus_args = array('label'=>esc_html__("Show Add to Cart:","filter-plus"),'id' => 'hide_prod_add_cart',
			'data_label' => 'hide_prod_add_cart','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			// Add to Cart button text
			$filterplus_args = array('label'=>esc_html__("Add to Cart Text:","filter-plus"),'id' => 'add_to_cart_text',
			'placeholder'=>esc_html__("Add to cart","filter-plus"),'data_label' => 'add_to_cart_text');
			filterplus_number_input_field($filterplus_args);

			// Wishlist heart on every product card (Pro)
			$filterplus_args = array('label'=>esc_html__("Enable Wishlist:","filter-plus"),'id' => 'woo_wishlist',
			'data_label' => 'wishlist','disable' => ! class_exists('FilterPlusPro'));
			filterplus_checkbox_field($filterplus_args);

			filterplus_field_group_start( "woo_product_images", esc_html__( "Product Image Settings", "filter-plus" ), true, false );
			// Product image size (Pro)
			$filterplus_args = array('label'=>esc_html__("Image Size:","filter-plus"),'id' => 'product_image_size',
			'data_label' => 'product_image_size','options'=> Helper::product_image_sizes(),'type'=>'random','selected' => 'woocommerce_thumbnail',
			'disable' => class_exists('FilterPlusPro') ? false : true);
			filterplus_select_field($filterplus_args);

			// custom image width/height (shown only when Image Size = Custom Size)
			$filterplus_args = array('label'=>esc_html__("Image Width (px):","filter-plus"),'id' => 'image_width',
			'placeholder'=>esc_html__("300","filter-plus"),'field_type'=> 'number',
			'condition_class' => 'product_image_size d-none','data_label' => 'image_width',
			'disable' => class_exists('FilterPlusPro') ? false : true);
			filterplus_number_input_field($filterplus_args);

			$filterplus_args = array('label'=>esc_html__("Image Height (px):","filter-plus"),'id' => 'image_height',
			'placeholder'=>esc_html__("300","filter-plus"),'field_type'=> 'number',
			'condition_class' => 'product_image_size d-none','data_label' => 'image_height',
			'disable' => class_exists('FilterPlusPro') ? false : true);
			filterplus_number_input_field($filterplus_args);

			// Pro gallery image display options
			?>
			<div class="single-block flp-image-mode-notice"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><p><?php esc_html_e("Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.", "filter-plus"); ?></p></div>
			<?php
			$filterplus_args = array('label'=>esc_html__("Rollover Image:","filter-plus"),'id' => 'rollover_image',
			'data_label' => 'rollover_image','disable' => ! class_exists('FilterPlusPro'));
			filterplus_checkbox_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Hover Gallery Image (1-5):","filter-plus"),'id' => 'rollover_image_number','data_label' => 'rollover_image_number','field_type' => 'number','placeholder' => '1','min' => 1,'max' => 5,'disable' => ! class_exists('FilterPlusPro'));
			filterplus_number_input_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Rollover Transition:","filter-plus"),'id' => 'rollover_effect','data_label' => 'rollover_effect','options' => array('fade' => 'Fade','zoom' => 'Fade + Zoom','none' => 'None'),'type' => 'random','selected' => 'fade','disable' => ! class_exists('FilterPlusPro'));
			filterplus_select_field($filterplus_args);
			$filterplus_args = array('label'=>esc_html__("Gallery Slider:","filter-plus"),'id' => 'gallery_slider',
			'data_label' => 'gallery_slider','disable' => ! class_exists('FilterPlusPro'));
			filterplus_checkbox_field($filterplus_args);
			filterplus_field_group_end();
			filterplus_field_group_start( 'woo_product_attributes', esc_html__( 'Product Attributes', 'filter-plus' ), true, false );
			$filterplus_args = array('label'=>esc_html__("Show Attributes:","filter-plus"),'id' => 'show_product_attributes','data_label' => 'show_product_attributes','disable' => ! class_exists('FilterPlusPro'));
			filterplus_checkbox_field($filterplus_args);
			$filterplus_product_attribute_options = class_exists('WooCommerce') ? wc_get_attribute_taxonomies() : array();
			$filterplus_args = array('label'=>esc_html__("Attribute List:","filter-plus"),'id' => 'woo_pro_product_attributes','data_label' => 'product_attributes','options' => $filterplus_product_attribute_options,'select_type' => 'multiple','condition_class' => 'show_product_attributes d-none','type' => 'attributes','disable' => ! class_exists('FilterPlusPro'));
			filterplus_select_field($filterplus_args);
			filterplus_field_group_end();

			// show Rating
			$filterplus_args = array('label'=>esc_html__("Show Rating:","filter-plus"),'id' => 'hide_prod_rating',
			'data_label' => 'hide_prod_rating','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

			// show sorting
			$filterplus_args = array('label'=>esc_html__("Show Sorting:","filter-plus"),'id' => 'sorting','data_label' => 'sorting');
			filterplus_checkbox_field($filterplus_args);

			// show tags
			$filterplus_args = array('label'=>esc_html__("Show Tags:","filter-plus"),'id' => 'product_tags','data_label' => 'product_tags');
			filterplus_checkbox_field($filterplus_args);
			// show product categories
			$filterplus_args = array('label'=>esc_html__("Show Categories:","filter-plus"),'id' => 'product_categories',
			'data_label' => 'product_categories');
			filterplus_checkbox_field($filterplus_args);
			// show on sale badge
			$filterplus_args = array('label'=>esc_html__("Show On Sale:","filter-plus"),'id' => 'show_sale_badge',
			'data_label' => 'show_sale_badge','checked' => 'yes');
			filterplus_checkbox_field($filterplus_args);

		?>
		<div class="single-block">
			<div class="generate-block"><button class="button button-primary"><?php esc_html_e("Copy Filter Shortcodes","filter-plus");?></button></div>
			<input type="text" class="full_input" id="result_shortcode" value="">
		</div>
	</div>
</div>
