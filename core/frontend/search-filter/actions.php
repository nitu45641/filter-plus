<?php

namespace FilterPlus\Core\Frontend\SearchFilter;

use FilterPlus;
use FilterPlus\Utils\Singleton;

/**
 * Ajax action
 *
 * @since 1.0.0
 */
class Actions {

	use Singleton;

	/**
	 * Initialize all modules.
	 *
	 * @since 1.0.0
	 *
	 * @return void
	 */
	public function init() {
		$callback = ['get_filtered_data'];
		if ( ! empty( $callback ) ) {
			foreach ( $callback as $key => $value ) {
				add_action( 'wp_ajax_nopriv_' . $value, [$this, $value] );
				add_action( 'wp_ajax_' . $value, [$this, $value] );
			}
		}
	}

	/**
	 * Get filtered product data
	 *
	 * @return void
	 */
	public function get_filtered_data() {
		$post_data    = filter_input_array( INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS );
		$post_arr     = ! empty( $post_data['params'] ) ? $post_data['params'] : [];
		$limit 	      = ! empty( $post_data['limit'] ) ? $post_data['limit'] : 9;
		$search_value = ! empty( $post_arr['search_value'] ) ? $post_arr['search_value'] : '';
		$order_by     = ! empty( $post_arr['order_by'] ) ? $post_arr['order_by'] : '';
		$cat_id       = ! empty( $post_arr['cat_id'] ) ? $post_arr['cat_id'] : '';
		$taxonomies   = ! empty( $post_arr['taxonomies'] ) ? $post_arr['taxonomies'] : [];
		$brand_id     = ! empty( $post_arr['brand_id'] ) ? array_filter( array_map( 'absint', (array) $post_arr['brand_id'] ) ) : [];
		$rating       = ! empty( $post_arr['rating'] ) ? $post_arr['rating'] : '';
		$pagination_style  = ! empty( $post_data['pagination_style'] ) ? $post_data['pagination_style'] : 'numbers';
		$max          = ! empty( $post_arr['max'] ) ? $post_arr['max'] : '';
		$min          = ! empty( $post_arr['min'] ) ? $post_arr['min'] : '';
		$filter_param = ! empty( $post_arr['filter_param'] ) ? $post_arr['filter_param'] : array();
		$template     = ! empty( $post_data['template'] ) ? absint( $post_data['template'] ) : 1;
		if ( ! in_array( $template, [ 1, 2, 3, 4, 5, 6, 7, 8, 9 ], true ) ) {
			$template = 1;
		}
		$product_categories = ! empty( $post_data['product_categories'] ) ? $post_data['product_categories'] : 'yes';
		$product_tags = ! empty( $post_data['product_tags'] ) ? $post_data['product_tags'] : 'yes';
		$show_sale_badge = isset( $post_data['show_sale_badge'] ) && $post_data['show_sale_badge'] === 'no' ? 'no' : 'yes';
		$post_author  = ! empty( $post_data['post_author'] ) ? $post_data['post_author'] : 'yes';
		$stock        = ! empty( $post_arr['stock'] ) ? $post_arr['stock'] : '';
		$on_sale      = ! empty( $post_arr['on_sale'] ) ? $post_arr['on_sale'] : '';
		$offset       = ! empty( $post_arr['offset'] ) ? $post_arr['offset'] : 1;
		$default_call = ! empty( $post_arr['default_call'] ) ? $post_arr['default_call'] : false;
		$filter_type  = ! empty( $post_arr['filter_type'] ) ? $post_arr['filter_type'] : 'woo-filter';
		$author  	  = ! empty( $post_arr['author'] ) ? $post_arr['author'] : '';
		$cf_list  	  = ! empty( $post_arr['cf_list'] ) ? $post_arr['cf_list'] : [];
		$date_ranges  = ! empty( $post_arr['date_ranges'] ) && is_array( $post_arr['date_ranges'] ) ? $post_arr['date_ranges'] : [];
		$number_ranges = ! empty( $post_arr['number_ranges'] ) && is_array( $post_arr['number_ranges'] ) ? $post_arr['number_ranges'] : [];
		$star_ratings  = ! empty( $post_arr['star_ratings'] ) && is_array( $post_arr['star_ratings'] ) ? $post_arr['star_ratings'] : [];
		$masonry_style  = ! empty( $post_data['masonry_style'] ) ? $post_data['masonry_style'] : 'no';
		$exclude_cat_id = ! empty( $post_data['exclude_cat_id'] ) ? $post_data['exclude_cat_id'] : '';
		$include_cat_id = ! empty( $post_data['include_cat_id'] ) ? $post_data['include_cat_id'] : '';
		$taxonomy	  = $filter_type == 'product' ? 'product_cat' : 'category';
		$current_cat_id = ! empty( $post_data['current_cat_id'] ) ? absint( $post_data['current_cat_id'] ) : '';
		$enable_category_layout = ! empty( $post_data['enable_category_layout'] ) && $post_data['enable_category_layout'] === 'yes' ? 'yes' : 'no';
		$add_to_cart_text = ! empty( $post_data['add_to_cart_text'] ) ? sanitize_text_field( $post_data['add_to_cart_text'] ) : '';
		// Image Size is a Pro feature — ignore it entirely on free installs.
		$product_image_size = ( class_exists( 'FilterPlusPro' ) && ! empty( $post_data['product_image_size'] ) ) ? sanitize_text_field( $post_data['product_image_size'] ) : '';
		$image_width  = ( class_exists( 'FilterPlusPro' ) && ! empty( $post_data['image_width'] ) )  ? absint( $post_data['image_width'] )  : '';
		$image_height = ( class_exists( 'FilterPlusPro' ) && ! empty( $post_data['image_height'] ) ) ? absint( $post_data['image_height'] ) : '';

		$args = array(
			'pagination_style' => $pagination_style,
			'author'   		=> $author,
			'filter_type'   => $filter_type,
			'limit'      	=> $limit,
			'template'      => $template,
			'offset'        => $offset,
			'filter_param'  => $filter_param,
			'cat_id'        => $cat_id,
			'taxonomies'    => $taxonomies,
			'brand_id'      => $brand_id,
			'search_value'  => $search_value,
			'min'           => $min,
			'max'           => $max,
			// product_min_max_price() only filters when the client marked the range as touched
			'price_range'   => ! empty( $post_arr['price_range'] ) ? $post_arr['price_range'] : '',
			'rating'        => $rating,
			'product_tags'  => $product_tags,
			'show_sale_badge' => $show_sale_badge,
			'post_author'   => $post_author,
			'order_by'      => $order_by,
			'product_categories'  => $product_categories,
			'stock'  		=> $stock,
			'on_sale'  		=> $on_sale,
			'cf_list'		=> $cf_list,
			'date_ranges'	=> $date_ranges,
			'number_ranges'	=> $number_ranges,
			'star_ratings'	=> $star_ratings,
			'masonry_style' => $masonry_style,
			'exclude_cat_id'=> $exclude_cat_id,
			'include_cat_id'=> $include_cat_id,
			'taxonomy'  	=> $taxonomy,
			'current_cat_id' => $current_cat_id,
			'enable_category_layout' => $enable_category_layout,
			'add_to_cart_text' => $add_to_cart_text,
			'product_image_size' => $product_image_size,
			'image_width'   => $image_width,
			'image_height'  => $image_height,
		);

		$get_products   = $this->get_products( $args );

		$disable_terms  = \FilterPlus\Utils\Helper::get_single_product_tags( array( 'cat_id' => $cat_id,
		'filter_param' => $filter_param ,'default_call' => $default_call , 'filter_type' => $filter_type ,
		'taxonomy' => $taxonomy ) );

		// Render product HTML
		$rendered_html = $this->render_products_html($get_products['products'], $filter_type, $template);
		$get_products['products_grid_html'] = $rendered_html['grid'];
		$get_products['products_list_html'] = $rendered_html['list'];

		$message = $get_products['total'] == 0  ? esc_html__( 'No Matching Result Found', 'filter-plus' ) : '';
		$response = array(
			'success'        => true,
			'message'        => $message,
			'data'           => $get_products,
			'disable_terms'  => $disable_terms,
		);

		wp_send_json_success( $response );

		wp_die();
	}

	/**
	 * Get products
	 *
	 * @return array
	 */
    public function get_products( $param = array() ) {

		$allowed_post_types = get_post_types( [ 'public' => true ] );
		$safe_post_type = isset( $allowed_post_types[ $param['filter_type'] ] ) ? $param['filter_type'] : 'post';

		$args = array(
			'post_type'             => $safe_post_type,
			'post_status'           => 'publish',
			'paged'                 => $param['offset'],
			'posts_per_page'        => $param['limit'],
			'paginate'              => true
		);

		if ($param['author'] !== '' ) {
			$args['author__in'] = array($param['author']);
		}

		// by category
		$args = \FilterPlus\Utils\Helper::product_filter( $param , $args );

		// This plugin builds its own get_posts() query, bypassing the
		// pre_get_posts filtering WooCommerce normally applies on shop/category
		// archives. Without this, products hidden from the catalog (and,
		// depending on store settings, out-of-stock products) leak into the
		// results/count even though the native archive would exclude them.
		if ( 'product' === $safe_post_type && function_exists( 'wc_get_product_visibility_term_ids' ) ) {
			$args = $this->exclude_hidden_products( $args );
		}

		// search
		$args = $this->add_search_value( $param , $args );

		if ( $param['filter_type'] == "product") {
			$args = $this->product_min_max_price( $param , $args );
			$args = $this->product_reviews( $param , $args );
			$args = $this->product_on_stock( $param , $args );
			$args = $this->product_on_sale( $param , $args );
			$args = $this->product_order_by( $param , $args );
		} else {
			$args = $this->post_order_by( $param , $args );
		}

		$args = $this->filter_by_custom_field( $param , $args );

		$posts = get_posts( $args );

		// total products
		$args['posts_per_page'] = -1;
		$posts_count            = count(get_posts($args));

		if ( $param['filter_type'] == "product") {
			$products   = $this->process_product_data( $posts , $param );
		}else{
			$products   = $this->process_wp_data( $posts , $param );
		}

		$pagination_markup = \FilterPlus\Core\Frontend\SearchFilter\Templates\Templates::instance()->pagination( array(
			'totalPages' 	=> ceil($posts_count / $param['limit']),
			'page' 			=> $param['offset'],
			'template' 		=> $param['pagination_style'],
		) );
		return array( 'products' => $products , 'total' => $posts_count , 'pages' => ceil($posts_count / $param['limit'])
		, 'pagination_markup' => $pagination_markup );
	}

	/**
	 * Exclude products WooCommerce would normally hide from catalog/archive
	 * views: catalog-visibility "exclude from catalog" (and, if the store
	 * option is enabled, out-of-stock products too.
	 *
	 * @param array $args WP_Query args.
	 * @return array
	 */
	public function exclude_hidden_products( $args ) {
		$term_ids = wc_get_product_visibility_term_ids();

		$excluded_ids = array();
		if ( ! empty( $term_ids['exclude-from-catalog'] ) ) {
			$excluded_ids[] = $term_ids['exclude-from-catalog'];
		}
		if ( ! empty( $term_ids['outofstock'] ) && 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
			$excluded_ids[] = $term_ids['outofstock'];
		}

		if ( empty( $excluded_ids ) ) {
			return $args;
		}

		$visibility_clause = array(
			'taxonomy' => 'product_visibility',
			'field'    => 'term_taxonomy_id',
			'terms'    => $excluded_ids,
			'operator' => 'NOT IN',
		);

		if ( empty( $args['tax_query'] ) ) {
			$args['tax_query'] = array( $visibility_clause );
		} elseif ( isset( $args['tax_query']['relation'] ) ) {
			$args['tax_query'][] = $visibility_clause;
		} else {
			// Existing tax_query has no relation key of its own — nest it as a
			// sub-group so it is preserved intact alongside the new clause.
			$args['tax_query'] = array( 'relation' => 'AND', $args['tax_query'], $visibility_clause );
		}

		return $args;
	}

	/**
	 * Filter by stock
	 *
	 * @return array
	 */
	public function filter_by_custom_field( $param , $args ) {
		if(!empty($param['cf_list'])){
			// Group values per meta key: values of one field use the meta condition (OR by default),
			// different fields must all match (AND).
			$groups = array();
			foreach ( (array) $param['cf_list'] as $item ) {
				if ( empty( $item['custom_field_value'] ) || empty( $item['custom_field_key'] ) ) {
					continue;
				}
				$key = sanitize_text_field( wp_unslash( $item['custom_field_key'] ) );
				if ( ! isset( $groups[ $key ] ) ) {
					$relation       = isset( $item['meta_condition'] ) && 'AND' === strtoupper( (string) $item['meta_condition'] ) ? 'AND' : 'OR';
					$groups[ $key ] = array( 'relation' => $relation );
				}
				$groups[ $key ][] = array(
					'key'     => $key,
					'value'   => sanitize_text_field( wp_unslash( $item['custom_field_value'] ) ),
					'compare' => 'LIKE'
				);
			}

			$all_list = array();
			foreach ( $groups as $group ) {
				$all_list[] = 2 === count( $group ) ? $group[0] : $group;
			}
			if ( count( $all_list ) > 1 ) {
				$all_list = array_merge( array( 'relation' => 'AND' ), $all_list );
			}

			if (!empty($all_list)) {
				$args = $this->add_meta_clause( $args, $all_list );
			}
		}

		$date_clauses = array_merge(
			$this->date_range_clauses( isset( $param['date_ranges'] ) ? $param['date_ranges'] : array() ),
			$this->number_range_clauses( isset( $param['number_ranges'] ) ? $param['number_ranges'] : array() ),
			$this->star_rating_clauses( isset( $param['star_ratings'] ) ? $param['star_ratings'] : array() )
		);
		if ( ! empty( $date_clauses ) ) {
			$existing = isset( $args['meta_query'] ) && is_array( $args['meta_query'] ) ? $args['meta_query'] : array();
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for date range filtering
			$args['meta_query'] = array_merge( array( 'relation' => 'AND' ), $existing, $date_clauses );
		}

		return $args;
	}

	/**
	 * Meta query clauses for "Price Range" filter options: { key, min, max }.
	 *
	 * @param array $ranges Ranges sent by the filter.
	 * @return array
	 */
	public function number_range_clauses( $ranges ) {
		$clauses = array();
		$allowed = \FilterPlus\Core\Admin\FilterOptions\Helper::keys_with_style( 'price_range' );

		foreach ( (array) $ranges as $range ) {
			$key = isset( $range['key'] ) ? sanitize_text_field( wp_unslash( $range['key'] ) ) : '';
			$min = isset( $range['min'] ) && is_numeric( $range['min'] ) ? (float) $range['min'] : null;
			$max = isset( $range['max'] ) && is_numeric( $range['max'] ) ? (float) $range['max'] : null;
			if ( '' === $key || ! in_array( $key, $allowed, true ) || ( null === $min && null === $max ) ) {
				continue;
			}
			if ( null !== $min && null !== $max && $min > $max ) {
				list( $min, $max ) = array( $max, $min );
			}
			// DECIMAL keeps cents (NUMERIC would round 5.50 down to 5).
			$type = 'DECIMAL(12,2)';
			if ( null !== $min && null !== $max ) {
				$clauses[] = array( 'key' => $key, 'value' => array( $min, $max ), 'compare' => 'BETWEEN', 'type' => $type );
			} elseif ( null !== $min ) {
				$clauses[] = array( 'key' => $key, 'value' => $min, 'compare' => '>=', 'type' => $type );
			} else {
				$clauses[] = array( 'key' => $key, 'value' => $max, 'compare' => '<=', 'type' => $type );
			}
		}

		return $clauses;
	}

	/**
	 * Meta query clauses for "Star Rating" filter options: { key, min } → rating ≥ min.
	 *
	 * @param array $ratings Ratings sent by the filter.
	 * @return array
	 */
	public function star_rating_clauses( $ratings ) {
		$clauses = array();
		$allowed = \FilterPlus\Core\Admin\FilterOptions\Helper::keys_with_style( 'rating' );

		foreach ( (array) $ratings as $rating ) {
			$key = isset( $rating['key'] ) ? sanitize_text_field( wp_unslash( $rating['key'] ) ) : '';
			$min = isset( $rating['min'] ) ? absint( $rating['min'] ) : 0;
			if ( '' === $key || ! in_array( $key, $allowed, true ) || $min < 1 || $min > 5 ) {
				continue;
			}
			$clauses[] = array( 'key' => $key, 'value' => $min, 'compare' => '>=', 'type' => 'DECIMAL(3,1)' );
		}

		return $clauses;
	}

	/**
	 * Meta query clauses for "Date Range" filter options.
	 *
	 * Each range is { key, from, to } with Y-m-d dates (either side may be empty).
	 * The comparison matches how the field is stored (ACF Ymd, Y-m-d, timestamp).
	 *
	 * @param array $ranges Ranges sent by the filter.
	 * @return array
	 */
	public function date_range_clauses( $ranges ) {
		$clauses = array();
		$allowed = array();
		foreach ( \FilterPlus\Core\Admin\FilterOptions\Helper::get_filter_options( -1 ) as $option ) {
			if ( isset( $option['style'] ) && 'date_range' === $option['style'] && ! empty( $option['custom_field_list'] ) ) {
				$allowed[] = $option['custom_field_list'];
			}
		}

		foreach ( (array) $ranges as $range ) {
			$key  = isset( $range['key'] ) ? sanitize_text_field( wp_unslash( $range['key'] ) ) : '';
			$from = isset( $range['from'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $range['from'] ) ? $range['from'] : '';
			$to   = isset( $range['to'] ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $range['to'] ) ? $range['to'] : '';
			// Only keys set up as Date Range filter options; never arbitrary meta.
			if ( '' === $key || ! in_array( $key, $allowed, true ) || ( '' === $from && '' === $to ) ) {
				continue;
			}
			if ( '' !== $from && '' !== $to && $from > $to ) {
				list( $from, $to ) = array( $to, $from );
			}

			$format = \FilterPlus\Core\Admin\FilterOptions\Helper::date_storage_format( $key );
			if ( 'ymd' === $format ) {
				$conv = static function ( $d ) { return str_replace( '-', '', $d ); };
				$type = 'NUMERIC';
				$from = '' !== $from ? $conv( $from ) : '';
				$to   = '' !== $to ? $conv( $to ) : '';
			} elseif ( 'timestamp' === $format ) {
				$type = 'NUMERIC';
				$from = '' !== $from ? (string) strtotime( $from . ' 00:00:00 UTC' ) : '';
				$to   = '' !== $to ? (string) strtotime( $to . ' 23:59:59 UTC' ) : '';
			} else {
				// Y-m-d or Y-m-d H:i:s stored as text: compare as strings so times on the "to" day still match.
				$type = 'CHAR';
				$to   = '' !== $to ? $to . ' 23:59:59' : '';
			}

			if ( '' !== $from && '' !== $to ) {
				$clauses[] = array( 'key' => $key, 'value' => array( $from, $to ), 'compare' => 'BETWEEN', 'type' => $type );
			} elseif ( '' !== $from ) {
				$clauses[] = array( 'key' => $key, 'value' => $from, 'compare' => '>=', 'type' => $type );
			} else {
				$clauses[] = array( 'key' => $key, 'value' => $to, 'compare' => '<=', 'type' => $type );
			}
		}

		return $clauses;
	}

	/**
	 * Add a meta query clause that must match together with the ones already set,
	 * so filters such as price, rating and stock combine instead of replacing each other.
	 *
	 * @param array $args   WP_Query args.
	 * @param array $clause Single meta clause or a group of clauses.
	 * @return array
	 */
	private function add_meta_clause( $args, $clause ) {
		if ( empty( $args['meta_query'] ) || ! is_array( $args['meta_query'] ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- Required for product and custom field filtering
			$args['meta_query'] = array( 'relation' => 'AND' );
		}
		$args['meta_query'][] = $clause;

		return $args;
	}

	/**
	 * Filter by stock
	 *
	 * @return array
	 */
	public function product_on_stock( $param , $args ) {
		if(!empty($param['stock'])){
			$args = $this->add_meta_clause( $args, array(
				'key'   => '_stock_status',
				'value' => $param['stock'],
			) );
		}

		return $args;
	}

	/**
	 * Filter by sale
	 *
	 * @return array
	 */
	public function product_on_sale( $param , $args ) {
		if ( empty($param['on_sale']) ) {
			return $args;
		}
		if( $param['on_sale'] == "true" ){
			$args['post__in'] = wc_get_product_ids_on_sale();
		}
		else if($param['on_sale'] == "false" ){
			$args['post__not_in'] = wc_get_product_ids_on_sale();
		}

		return $args;
	}

	/**
	 * Post order by (non-product filters)
	 *
	 * @param [type] $args
	 * @param [type] $param
	 * @return array
	 */
	public function post_order_by( $param , $args ) {
		// Posts only sort on core columns; product-only keys (price, rating…) are ignored.
		$map = array(
			'date'       => array( 'date', 'DESC' ),
			'date-asc'   => array( 'date', 'ASC' ),
			'title'      => array( 'title', 'ASC' ),
			'title-desc' => array( 'title', 'DESC' ),
			'comments'   => array( 'comment_count', 'DESC' ),
			'modified'   => array( 'modified', 'DESC' ),
		);
		$key = ! empty( $param['order_by'] ) ? sanitize_key( $param['order_by'] ) : '';
		if ( isset( $map[ $key ] ) ) {
			$args['orderby'] = $map[ $key ][0];
			$args['order']   = $map[ $key ][1];
		}

		return $args;
	}

	/**
	 * Product order by
	 *
	 * @param [type] $param
	 * @param [type] $args
	 * @return array
	 */
	public function product_order_by( $param , $args ) {
		if(!empty($param['order_by'])){
			switch ($param['order_by']) {
				case 'date':
					$args['order']      = 'DESC';
					$args['orderby']    = $param['order_by'];
					break;
				case 'price':
					$args['order']      = 'ASC';
					$args['orderby']    = 'meta_value_num';
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for price ordering
					$args['meta_key']   = '_price';
					break;
				case 'price-desc':
					$args['order']      = 'DESC';
					$args['orderby']    = 'meta_value_num';
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for price ordering
					$args['meta_key']   = '_price';
					break;
				case 'title':
					$args['order']   = 'ASC';
					$args['orderby'] = 'title';
					break;
				case 'title-desc':
					$args['order']   = 'DESC';
					$args['orderby'] = 'title';
					break;
				case 'rating':
					$args['order']      = 'DESC';
					$args['orderby']    = 'rating';
					break;
				case 'popularity':
					$args['orderby']  = ['menu_order' => 'DESC', 'meta_value_num' => 'DESC'];
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Required for popularity ordering
					$args['meta_key'] = 'total_sales';
					break;
				default:
					$args['order']      = 'DESC';
					$args['orderby']    = $param['order_by'];
					break;
			}
		}

		return $args;
	}
	

	/**
	 * Product review
	 *
	 * @param [type] $param
	 * @param [type] $args
	 * @return array
	 */
	public function product_reviews( $param , $args ) {
		if(!empty($param['rating'])){
			$star = (int) $param['rating'];
			$args = $this->add_meta_clause( $args, array(
				'key'     => '_wc_average_rating',
				'value'   => array( $star, $star + 0.99 ),
				'compare' => 'BETWEEN',
				'type'    => 'DECIMAL(3,2)',
			) );
		}

		return $args;
	}


	/**
	 * Add search value
	 *
	 * @param [type] $param
	 * @param [type] $args
	 * @return array
	 */
	public function add_search_value( $param , $args ) {
		if(!empty($param['search_value'])){
			$search_data = trim( $param['search_value'] , ' ' );
			$args['s']   = $search_data;
		}

		return $args;
	}

	/**
	 * Product min max price
	 *
	 * @param [type] $param
	 * @param [type] $args
	 * @return array
	 */
	public function product_min_max_price( $param , $args ) {
		$price_range_active = isset( $param['price_range'] ) && filter_var( $param['price_range'], FILTER_VALIDATE_BOOLEAN );
		if ( $price_range_active && ! empty( $param['min'] ) && ! empty( $param['max'] ) ) {
			$args = $this->add_meta_clause( $args, array(
				'key'     => '_price',
				'value'   => array( $param['min'], $param['max'] ),
				'compare' => 'BETWEEN',
				// DECIMAL keeps cents: NUMERIC casts to a whole number, so 5.50 matched a max of 5.
				'type'    => 'DECIMAL(10,2)',
			) );
		}

		return $args;
	}

		/**
	 * Process product data
	 *
	 * @param [type] $param
	 * @param [type] $args
	 * @return array
	 */
	public static function process_product_data( $posts  , $param ) {
		$products = self::process_wp_data( $posts , $param );
		if ( !empty($posts) ) {
			foreach ( $posts as $key => $post ):
				$product_instance = wc_get_product($post->ID);
				$products[$key]['rating']           = class_exists('FilterPlusPro') ? self::rating_html( $product_instance ) : "";
				$products[$key]['post_description'] = wp_trim_words($product_instance->get_short_description(), 80 , '...');
				$products[$key]['post_image_alt']   = esc_html__('product image', 'filter-plus');
				$products[$key]['post_price']       = $product_instance->get_price_html();
				$products[$key]['cart_btn']         = self::cart_btn_html( $product_instance , $param['template'] , isset( $param['add_to_cart_text'] ) ? $param['add_to_cart_text'] : '' );
				$products[$key]['type']    			= $product_instance->get_type();
				$products[$key]['rating_status']    = $product_instance->get_average_rating() > 0 ? true: false;
				$products[$key]['template']    		= $param['template'];
				$products[$key]['on_sale']    		= ( empty( $param['show_sale_badge'] ) || $param['show_sale_badge'] === 'yes' ) ? $product_instance->is_on_sale() : false;
				$products[$key]['on_sale_text']    	= esc_html__('Sale!', 'filter-plus');
			endforeach;
		}

		return $products;
	}

	/**
	 * Filter item description
	 * @param mixed $id
	 * @return string
	 */
	public static function filter_item_description( $id  ) {
		$read_more = '<a href="'.get_permalink($id).'" class="wp-read-more">'.esc_html__('[...]','filter-plus').'</a>';
		$desc = wp_trim_words( get_post_field('post_excerpt', $id  ) , 12 , $read_more );
		if ($desc == '' ) {
			$desc = wp_trim_words( get_post_field('post_content', $id  ) , 12 , 
			$read_more );
		}

		return $desc;
	}

	public static function filter_item_author( $post , $post_author ) {
		$author = '';
		if ( $post_author == 'yes' ) {
			if ( get_the_author_meta( 'first_name',$post->post_author ) == '' ) {
				$author_name =  get_the_author_meta( 'display_name',$post->post_author );
			} else {
				$author_name =  get_the_author_meta( 'first_name',$post->post_author ) .' '. get_the_author_meta( 'last_name', $post->post_author );;
			}
			
			$author = $author_name;

		}

		return $author;
	}

	/**
	 * format wp data
	 *
	 * @return array
	 */
	public static function process_wp_data( $posts , $param ) {
		$products 	= array();

		// Resolve the configured image size: 'custom' means a manual width/height pair.
		// Image Size is a Pro feature — free installs ignore whatever was submitted.
		$resolved_image_size = '';
		if ( class_exists( 'FilterPlusPro' ) && $param['filter_type'] == 'product' && ! empty( $param['product_image_size'] ) ) {
			if ( $param['product_image_size'] === 'custom' ) {
				$custom_w = ! empty( $param['image_width'] ) ? intval( $param['image_width'] ) : 300;
				$custom_h = ! empty( $param['image_height'] ) ? intval( $param['image_height'] ) : 300;
				$resolved_image_size = array( $custom_w, $custom_h );
			} else {
				$resolved_image_size = $param['product_image_size'];
			}
		}

		// Masonry controls card positioning, not image generation. Always request
		// the configured product thumbnail size; an empty size can produce image
		// markup without a usable source on the live AJAX results.
		$size  		= self::product_size( $param['filter_type'] , $param['template'] , $resolved_image_size );
		$cats  		= $param['filter_type'] == "product" ? 'product_cat' : 'category';
		$tags 		= $param['filter_type'] == "product" ? 'product_tag' : 'post_tag';
		if ( !empty($posts) ) {
			foreach ( $posts as $key => $post ):
				if(has_post_thumbnail($post->ID)){
					if ( is_array( $size ) ) {
						// Custom Image Size (Pro): wp_get_attachment_image() can't generate an
						// arbitrary crop on its own, so build a real resized file on demand.
						$image = \FilterPlus\Utils\Helper::custom_sized_attachment_image( get_post_thumbnail_id( $post->ID ), $size[0], $size[1] );
						if ( empty( $image ) ) {
							$image = wp_get_attachment_image( get_post_thumbnail_id( $post->ID ), $size, '', '' );
						}
					} else {
						$image = wp_get_attachment_image( get_post_thumbnail_id( $post->ID ), $size  , '', '' );
					}
				} else {
					$image_url  = ( class_exists('WooCommerce') && $param['filter_type'] == "product") ? wc_placeholder_img_src( 'woocommerce_single' ) : get_post_meta($post->ID, 'featured_image', true);
					$size_slug  = is_array( $size ) ? implode( 'x', $size ) : $size;
					$image_class = ! empty( $size_slug ) ? 'attachment-' . $size_slug . ' size-' . $size_slug . ' wp-post-image' : 'wp-post-image';
					// Posts without a featured image: neutral placeholder instead of a broken <img>.
					if ( empty( $image_url ) ) {
						$image_url    = \FilterPlus::assets_url() . 'images/post-placeholder.svg';
						$image_class .= ' fp-placeholder-img';
					}
					$image = '<img class="'.esc_attr($image_class).'" src="'.esc_url($image_url).'" alt="'.esc_attr( get_the_title( $post->ID ) ).'" loading="lazy">';
				}

				$products[$key]['id'] 	= $post->ID;
				$post_date       		 = get_post_datetime( $post->ID );
				$products[$key]['post_date']       	= $post_date->format( 'F j, Y' );
				$products[$key]['post_title']       = get_the_title( $post->ID );
				$products[$key]['post_image']       = $image;
				$products[$key]['image_size']       = $resolved_image_size;
				$products[$key]['post_description'] = self::filter_item_description($post->ID);
				$products[$key]['post_permalink']   = get_permalink( $post->ID );
				$products[$key]['template']    		= $param['template'];
				$products[$key]['author'] 			= self::filter_item_author( $post , $param['post_author'] );
				$products[$key]['posts_author_link']= $param['post_author'] =='yes' ? get_author_posts_url( $post->post_author ) : '#';
				$products[$key]['categories']       =  $param['product_categories'] == "yes" ? self::tags_info ( $post->ID , $cats ) : [];
				$products[$key]['categories_label'] =  ( count($products[$key]['categories']) > 0 ) ? esc_html__('Category:','filter-plus') : '';
				$products[$key]['tags']             =  $param['product_tags'] == "yes" ? self::tags_info ( $post->ID , $tags  ) : [];
				$products[$key]['tag_label'] 		=  ( count($products[$key]['tags']) > 0 ) ? esc_html__('Tag:','filter-plus') : '';
				$products[$key]['read_more'] 		=  esc_html__('Read More','filter-plus');
			endforeach;
		}

		return $products;
	}

	public static function tags_info( $id , $tags )  {
		$taxonomy = $tags;
		$tags = get_the_terms ( $id , $tags  );

		if ( empty($tags) || is_wp_error($tags) ) {
			return array();
		}

		// Limit to 2 tags per post
		$tags = array_slice($tags, 0, 2);

		foreach ($tags as $key => &$tag) {
			$link = get_term_link($tag);
			$tag->link = is_wp_error($link) ? '#' : $link;
		}

		return $tags;
	}

	/**
	 * Cart Btn Html
	 *
	 * @param [type] $product_instance
	 * @param [type] $template
	 */
	public static function cart_btn_html( $product_instance , $template , $add_to_cart_text = '' ) {
		$not_text = array('1','3','4','5','7');
		$cart_text = ! empty( $add_to_cart_text ) ? $add_to_cart_text : esc_html__('Add to cart' , 'filter-plus');
		// show cart button
		$cart_args = array(
			'template'      => $template,
			'product'       => $product_instance,
			'cart_button'   => 'yes',
			'btn_text'      => in_array($template,$not_text) ? '': '<span>' .esc_html($cart_text).'</span>',
			'customize_btn' => '',
			'widget_id'     => '',
			'icon'          => '
			<svg class="fplus-cart-icon" viewBox="10 26 234 204" xmlns="http://www.w3.org/2000/svg">
				<g transform="translate(1.4065934065934016 1.4065934065934016) scale(2.81 2.81)">
					<path class="fplus-cart-icon-path" d="M 72.975 58.994 H 31.855 c -1.539 0 -2.897 -1.005 -3.347 -2.477 L 15.199 13.006 H 3.5 c -1.933 0 -3.5 -1.567 -3.5 -3.5 s 1.567 -3.5 3.5 -3.5 h 14.289 c 1.539 0 2.897 1.005 3.347 2.476 l 13.309 43.512 h 36.204 l 10.585 -25.191 h -6.021 c -1.933 0 -3.5 -1.567 -3.5 -3.5 s 1.567 -3.5 3.5 -3.5 H 86.5 c 1.172 0 2.267 0.587 2.915 1.563 s 0.766 2.212 0.312 3.293 L 76.201 56.85 C 75.655 58.149 74.384 58.994 72.975 58.994 z"/>
					<circle class="fplus-cart-icon-path" cx="28.88" cy="74.33" r="6.16"/>
					<circle class="fplus-cart-icon-path" cx="74.59" cy="74.33" r="6.16"/>
					<path class="fplus-cart-icon-path" d="M 62.278 19.546 H 52.237 V 9.506 c 0 -1.933 -1.567 -3.5 -3.5 -3.5 s -3.5 1.567 -3.5 3.5 v 10.04 h -10.04 c -1.933 0 -3.5 1.567 -3.5 3.5 s 1.567 3.5 3.5 3.5 h 10.04 v 10.04 c 0 1.933 1.567 3.5 3.5 3.5 s 3.5 -1.567 3.5 -3.5 v -10.04 h 10.041 c 1.933 0 3.5 -1.567 3.5 -3.5 S 64.211 19.546 62.278 19.546 z"/>
				</g>
			</svg>',
		);

		$cart_html = self::cart_btn( $cart_args );

		return apply_filters( 'filterplus_product_cart_button_html', $cart_html, $product_instance, $template, $add_to_cart_text );
	}

	/**
	 * Rating Html
	 *
	 * @param [type] $product_instance
	 */
	public static function rating_html( $product_instance ){
		$average      = $product_instance->get_average_rating();
		$rating_count = $product_instance->get_rating_count();
		$review_count = $product_instance->get_review_count();
		if ( $rating_count == 0 ) {
			return '';
		}
		$rating = '<div class="rating"><div class="woocommerce">';
		if ( $rating_count > 0 ) :
		$rating .= '<div class="woocommerce-product-rating">';
		$rating .= wc_get_rating_html( $average, $rating_count ).'('.$review_count.' reviews)';
		$rating .= '</div>';
		endif;
		$rating .= '</div></div>';

		return $rating;
	}

	/**
	 * Get cart template
	 *
	 * @param [type] $args
	 */
	public static function cart_btn ( $args ) {
		extract( $args );
		$cart_html = "";

		switch ( $product->get_type() ) {
			case ($product->get_type() == 'simple' ) && ($cart_button == 'yes' ) && $product->is_in_stock() == true :
				$add_to_cart_url = esc_url( add_query_arg( 'add-to-cart', $product->get_id(), $product->get_permalink() ) );
				$cart_html = '
				<a href="'.$add_to_cart_url.'" value="'.esc_attr( $product->get_id() ).'"
				 class="ajax_add_to_cart add_to_cart_button cart_button-'.$template.'"
				 data-product_id="'. $product->get_id().'"
				 data-product_sku="'.esc_attr($product->get_sku()).'"
				 data-quantity="1"
				 aria-label="'.esc_attr( sprintf( /* translators: %s: product name */ __( 'Add %s to your cart', 'filter-plus' ), $product->get_name() ) ).'">
					'. $icon . $btn_text .'
				</a>
				';

				break;
			case ($product->get_type() !== 'simple' ) && ($cart_button == 'yes' ) && $product->is_in_stock() == true :
				$cart_html .= '<a href="'.$product->get_permalink().'" class="add_to_cart_button cart_button-'.$template.'">'.$icon . $btn_text .'</a>';

				break;

		}

		return $cart_html;
	}

	/**
	 * Product image size
	 *
	 * @param [type] $template
	 * @return array
	 */
	public static function product_size( $filter_type , $template , $override_size = ''){

		// Custom Image Size is a Pro feature — free installs always fall through to the default below.
		if ( $filter_type == 'product' && ! empty( $override_size ) && class_exists( 'FilterPlusPro' ) ) {
			return apply_filters( 'filterplus_product_thumbnail_size', $override_size, $filter_type, $template, 'query' );
		}

		$size = $filter_type == 'product' ? 'woocommerce_thumbnail' : array(300, 300);
		if ( $filter_type == 'product' && ( $template == '7' || $template == '8' ) ) {
			$size = array(220, 220);
		}
		// Fix: add template 2 and 3 for non-product types
		else if ( $filter_type !== 'product' && ( $template == '3' ) ) {
			$size = array(380, 210);
		}
				// Fix: add template 2 and 3 for non-product types
		else if ( $filter_type !== 'product' && ( $template == '2' ) ) {
			$size = array(380, 210);
		}
		else if ( $filter_type !== 'product' && $template == '4' ) {
			$size = array(600, 380);
		}
		else if ( $filter_type == 'product' && $template == '3') {
			$size = array(340, 210 );
		}

		/**
		 * Filter the image size used for Filter Plus results (grid query size).
		 *
		 * @param string|array $size        Registered image size name or array( width, height ).
		 * @param string       $filter_type 'product' or the post/CPT filter type.
		 * @param string       $template    Active template number.
		 * @param string       $context     Where this size is used: 'query', 'grid', or 'list'.
		 */
		return apply_filters( 'filterplus_product_thumbnail_size', $size, $filter_type, $template, 'query' );
	}

	/**
	 * Render products HTML
	 *
	 * @param array $products
	 * @param string $filter_type
	 * @param int $template
	 * @return array
	 */
	public function render_products_html($products, $filter_type, $template, $render_settings = null) {
		$render_selected_attributes = static function ( $card_html, $product_data, $post_data ) {
			// Only the attributes selected in "Attribute List" are shown.
			if ( ! class_exists( 'FilterPlusPro' ) || 'yes' !== ( $post_data['show_product_attributes'] ?? 'no' ) || empty( $post_data['product_attributes'] ) || empty( $product_data['id'] ) || ! function_exists( 'wc_get_product' ) ) {
				return $card_html;
			}
			$selected = is_array( $post_data['product_attributes'] ) ? $post_data['product_attributes'] : explode( ',', (string) $post_data['product_attributes'] );
			$selected_keys = array();
			foreach ( $selected as $selected_attribute ) {
				$selected_attribute = trim( (string) $selected_attribute );
				if ( is_numeric( $selected_attribute ) && function_exists( 'wc_attribute_taxonomy_name_by_id' ) ) {
					$selected_attribute = wc_attribute_taxonomy_name_by_id( absint( $selected_attribute ) );
				}
				$selected_keys[] = sanitize_title( preg_replace( '/^pa_/', '', (string) $selected_attribute ) );
			}
			$selected = array_filter( $selected_keys );
			if ( empty( $selected ) ) { return $card_html; }
			// Template 7 draws its own color swatches unless the color attribute
			// was present in the AJAX POST. Keep preview and live output aligned.
			if ( in_array( 'color', $selected, true ) ) {
				$card_html = preg_replace( '/<div class="t7-swatches">.*?<\/div>/s', '', $card_html );
			}
			$wc_product = wc_get_product( absint( $product_data['id'] ) );
			if ( ! $wc_product ) { return $card_html; }
			$items = '';
			foreach ( $wc_product->get_attributes() as $attribute ) {
				if ( ! $attribute->is_taxonomy() ) { continue; }
				$taxonomy = $attribute->get_name();
				$attribute_key = 0 === strpos( $taxonomy, 'pa_' ) ? substr( $taxonomy, 3 ) : $taxonomy;
				if ( ! in_array( sanitize_title( $attribute_key ), $selected, true ) ) { continue; }
				$values = wc_get_product_terms( $wc_product->get_id(), $taxonomy, array( 'fields' => 'names' ) );
				if ( empty( $values ) || is_wp_error( $values ) ) { continue; }
				$label    = wc_attribute_label( $taxonomy, $wc_product );
				// Colour attributes: term names are CSS colours in Filter Plus, so show dots.
				$is_color = (bool) preg_match( '/colou?r/i', $attribute_key );
				$chips    = '';
				if ( $is_color ) {
					// Show every colour in the store; ring the ones this product comes in.
					$all_colors = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false, 'fields' => 'names', 'orderby' => 'menu_order' ) );
					$all_colors = ( is_wp_error( $all_colors ) || empty( $all_colors ) ) ? $values : $all_colors;
					foreach ( $all_colors as $value ) {
						$chips .= '<span class="fp-attr-swatch' . ( in_array( $value, $values, true ) ? ' is-active' : '' ) . '" title="' . esc_attr( $value ) . '"><span style="background-color: ' . esc_attr( $value ) . ';"></span></span>';
					}
				}
				if ( ! $is_color ) {
					foreach ( $values as $value ) {
						$chips .= '<span class="fp-attr-chip">' . esc_html( $value ) . '</span>';
					}
				}
				$items .= '<div class="fp-attr' . ( $is_color ? ' fp-attr--color' : '' ) . '" aria-label="' . esc_attr( $label ) . '" title="' . esc_attr( $label ) . '">' . $chips . '</div>';
			}
			if ( '' === $items ) { return $card_html; }
			$markup = '<div class="fp-product-attrs">' . $items . '</div>';
			// Templates mark where attributes belong (under the price, outside image overlays).
			if ( false !== strpos( $card_html, '<!--fp-product-attributes-->' ) ) {
				return str_replace( '<!--fp-product-attributes-->', $markup, $card_html );
			}
			if ( preg_match( '/<a\b[^>]*class=["\'][^"\']*(?:add_to_cart_button|product_type_)[^"\']*["\'][^>]*>/i', $card_html, $match, PREG_OFFSET_CAPTURE ) ) {
				$offset = $match[0][1];
				return substr( $card_html, 0, $offset ) . $markup . substr( $card_html, $offset );
			}
			return $card_html;
		};
		$render_requested_slider = static function ( $card_html, $product_data, $template_number, $post_data ) {
			if ( 'yes' !== ( $post_data['gallery_slider'] ?? 'no' ) || ! class_exists( 'FilterPlusPro' ) || ! function_exists( 'filterplus_pro_gallery_slider_markup' ) || ! in_array( (int) $template_number, array( 4, 5, 6, 7, 8, 9 ), true ) ) {
				return $card_html;
			}
			$slider = filterplus_pro_gallery_slider_markup( $product_data );
			$primary_image = isset( $product_data['post_image'] ) ? (string) $product_data['post_image'] : '';
			$position = '' !== $primary_image ? strpos( $card_html, $primary_image ) : false;
			if ( '' === $slider || false === $position ) {
				return $card_html;
			}
			return substr( $card_html, 0, $position ) . $slider . substr( $card_html, $position + strlen( $primary_image ) );
		};
		$html = array(
			'grid' => '',
			'list' => ''
		);

		if (empty($products)) {
			return $html;
		}

		if ($filter_type == 'product') {
			$template_path = \FilterPlus::locate_template( "woo-filter/template-{$template}/right-side/product-template.php" );
			if ( !file_exists($template_path) && in_array($template, [2, 3, 4, 5, 6, 7, 8, 9]) && class_exists('FilterPlusPro') ) {
				// Templates 5, 7 and 8 use bottom folder, others use right-side
				$folder = in_array($template, [5, 7, 8]) ? 'bottom' : 'right-side';
				$template_path = \FilterPlusPro::locate_template( "woo-filter/template-{$template}/{$folder}/product-template.php" );
			}
		} else {
			$template_path = \FilterPlus::locate_template( "wp-filter/template-{$template}/right-side/product-template.php" );
			if ( !file_exists($template_path) && in_array($template, [2, 3, 4, 5, 6, 7]) && class_exists('FilterPlusPro') ) {
				// For wp-filter: template-3 uses bottom folder, others use right-side
				$folder = $template == 3 ? 'bottom' : 'right-side';
				$template_path = \FilterPlusPro::locate_template( "wp-filter/template-{$template}/{$folder}/product-template.php" );
			}
		}

		if (file_exists($template_path)) {
			// Include the template file to load the functions
			include_once $template_path;

			// Get template variables from POST data
			$post_data = is_array( $render_settings ) ? $render_settings : filter_input_array( INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS );
			$post_data = is_array( $post_data ) ? $post_data : array();

			// Render each product using the new functions
			foreach ($products as $product) {
				// Grid template
				if (function_exists('filterplus_pro_render_grid_product')) {
					ob_start();
					if ($filter_type == 'product') {
						filterplus_pro_render_grid_product(
							$product,
							isset($post_data['hide_prod_add_cart']) ? $post_data['hide_prod_add_cart'] : 'yes',
							isset($post_data['hide_prod_title']) ? $post_data['hide_prod_title'] : 'yes',
							isset($post_data['hide_prod_desc']) ? $post_data['hide_prod_desc'] : 'yes',
							isset($post_data['hide_prod_rating']) ? $post_data['hide_prod_rating'] : 'yes',
							isset($post_data['hide_prod_price']) ? $post_data['hide_prod_price'] : 'yes',
							isset($post_data['rollover_image']) && 'yes' === $post_data['rollover_image'] && ( ! isset($post_data['gallery_slider']) || 'yes' !== $post_data['gallery_slider'] ) ? 'yes' : 'no',
							isset($post_data['rollover_image_number']) ? max(1, min(5, absint($post_data['rollover_image_number']))) : 1,
							isset($post_data['rollover_effect']) ? sanitize_key($post_data['rollover_effect']) : 'fade',
							isset($post_data['gallery_slider']) && 'yes' === $post_data['gallery_slider'] ? 'yes' : 'no'
						);
					} else {
						filterplus_pro_render_grid_product(
							$product,
							isset($post_data['hide_wp_title']) ? $post_data['hide_wp_title'] : 'yes',
							isset($post_data['hide_wp_desc']) ? $post_data['hide_wp_desc'] : 'yes'
						);
					}
					$rendered_card = ob_get_clean();
					$rendered_card = $render_requested_slider( $rendered_card, $product, $template, $post_data );
					$rendered_card = $filter_type === 'product' ? $render_selected_attributes( $rendered_card, $product, $post_data ) : $rendered_card;
					/**
					 * Filter one rendered result card (Pro adds the wishlist heart here).
					 *
					 * @param string $card_html  Card markup.
					 * @param array  $product    Card data (id, title, …).
					 * @param string $template   Template number.
					 * @param array  $post_data  Render settings (wishlist, hide_*, …).
					 * @param string $filter_type 'product' or post type.
					 * @param string $view       'grid' or 'list'.
					 */
					$html['grid'] .= apply_filters( 'filterplus_result_card_html', $rendered_card, $product, $template, $post_data, $filter_type, 'grid' );
				} elseif (function_exists('filterplus_render_grid_product')) {
					ob_start();
					if ($filter_type == 'product') {
						filterplus_render_grid_product(
							$product,
							isset($post_data['hide_prod_add_cart']) ? $post_data['hide_prod_add_cart'] : 'yes',
							isset($post_data['hide_prod_title']) ? $post_data['hide_prod_title'] : 'yes',
							isset($post_data['hide_prod_desc']) ? $post_data['hide_prod_desc'] : 'yes',
							isset($post_data['hide_prod_rating']) ? $post_data['hide_prod_rating'] : 'yes',
							isset($post_data['hide_prod_price']) ? $post_data['hide_prod_price'] : 'yes',
							isset($post_data['rollover_image']) && 'yes' === $post_data['rollover_image'] && ( ! isset($post_data['gallery_slider']) || 'yes' !== $post_data['gallery_slider'] ) ? 'yes' : 'no',
							isset($post_data['rollover_image_number']) ? max(1, min(5, absint($post_data['rollover_image_number']))) : 1,
							isset($post_data['rollover_effect']) ? sanitize_key($post_data['rollover_effect']) : 'fade',
							isset($post_data['gallery_slider']) && 'yes' === $post_data['gallery_slider'] ? 'yes' : 'no'
						);
					} else {
						filterplus_render_grid_product(
							$product,
							isset($post_data['hide_wp_title']) ? $post_data['hide_wp_title'] : 'yes',
							isset($post_data['hide_wp_desc']) ? $post_data['hide_wp_desc'] : 'yes'
						);
					}
					$rendered_card = ob_get_clean();
					$rendered_card = $render_requested_slider( $rendered_card, $product, $template, $post_data );
					$rendered_card = $filter_type === 'product' ? $render_selected_attributes( $rendered_card, $product, $post_data ) : $rendered_card;
					/**
					 * Filter one rendered result card (Pro adds the wishlist heart here).
					 *
					 * @param string $card_html  Card markup.
					 * @param array  $product    Card data (id, title, …).
					 * @param string $template   Template number.
					 * @param array  $post_data  Render settings (wishlist, hide_*, …).
					 * @param string $filter_type 'product' or post type.
					 * @param string $view       'grid' or 'list'.
					 */
					$html['grid'] .= apply_filters( 'filterplus_result_card_html', $rendered_card, $product, $template, $post_data, $filter_type, 'grid' );
				}

				// List template
				if (function_exists('filterplus_pro_render_list_product')) {
					ob_start();
					if ($filter_type == 'product') {
						filterplus_pro_render_list_product(
							$product,
							isset($post_data['hide_prod_add_cart']) ? $post_data['hide_prod_add_cart'] : 'yes',
							isset($post_data['hide_prod_title']) ? $post_data['hide_prod_title'] : 'yes',
							isset($post_data['hide_prod_desc']) ? $post_data['hide_prod_desc'] : 'yes',
							isset($post_data['hide_prod_rating']) ? $post_data['hide_prod_rating'] : 'yes',
							isset($post_data['hide_prod_price']) ? $post_data['hide_prod_price'] : 'yes'
						);
					} else {
						filterplus_pro_render_list_product(
							$product,
							isset($post_data['hide_wp_title']) ? $post_data['hide_wp_title'] : 'yes',
							isset($post_data['hide_wp_desc']) ? $post_data['hide_wp_desc'] : 'yes'
						);
					}
					$rendered_card = ob_get_clean();
					$rendered_card = $filter_type === 'product' ? $render_selected_attributes( $rendered_card, $product, $post_data ) : $rendered_card;
					$html['list'] .= apply_filters( 'filterplus_result_card_html', $rendered_card, $product, $template, $post_data, $filter_type, 'list' );
				} elseif (function_exists('filterplus_render_list_product')) {
					ob_start();
					if ($filter_type == 'product') {
						filterplus_render_list_product(
							$product,
							isset($post_data['hide_prod_add_cart']) ? $post_data['hide_prod_add_cart'] : 'yes',
							isset($post_data['hide_prod_title']) ? $post_data['hide_prod_title'] : 'yes',
							isset($post_data['hide_prod_desc']) ? $post_data['hide_prod_desc'] : 'yes',
							isset($post_data['hide_prod_rating']) ? $post_data['hide_prod_rating'] : 'yes',
							isset($post_data['hide_prod_price']) ? $post_data['hide_prod_price'] : 'yes'
						);
					} else {
						filterplus_render_list_product(
							$product,
							isset($post_data['hide_wp_title']) ? $post_data['hide_wp_title'] : 'yes',
							isset($post_data['hide_wp_desc']) ? $post_data['hide_wp_desc'] : 'yes'
						);
					}
					$rendered_card = ob_get_clean();
					$rendered_card = $filter_type === 'product' ? $render_selected_attributes( $rendered_card, $product, $post_data ) : $rendered_card;
					$html['list'] .= apply_filters( 'filterplus_result_card_html', $rendered_card, $product, $template, $post_data, $filter_type, 'list' );
				}
			}
		}

		return $html;
	}

	/**
	 * Pre-render the post grid for builder previews (Gutenberg REST render,
	 * Elementor editor, Bricks builder), where the frontend AJAX load either
	 * doesn't run or runs before the widget exists.
	 * Call from wp-filter template files; returns empty string on the frontend.
	 *
	 * @param array $vars  Pass get_defined_vars() from the template scope.
	 * @return string  Rendered grid HTML (empty string outside a builder preview).
	 */
	public static function editor_preview_grid( array $vars ): string {
		if ( ! \FilterPlus\Base\DataFactory::is_builder_preview() ) {
			return '';
		}

		$filter_type = isset( $vars['filter_type'] ) ? $vars['filter_type'] : 'post';
		$custom_post = isset( $vars['custom_post'] ) ? $vars['custom_post'] : '';
		$actual_type = ( $filter_type !== 'post' && ! empty( $custom_post ) ) ? $custom_post : 'post';
		$template    = isset( $vars['template'] ) ? $vars['template'] : '1';

		$actions = self::instance();
		$result  = $actions->get_products( array(
			'filter_type'        => $actual_type,
			'offset'             => 1,
			'limit'              => isset( $vars['no_of_items'] ) ? intval( $vars['no_of_items'] ) : 9,
			'author'             => '',
			'filter_param'       => array(),
			'cat_id'             => '',
			'taxonomies'         => array(),
			'search_value'       => '',
			'min'                => '',
			'max'                => '',
			'rating'             => '',
			'product_tags'       => 'yes',
			'show_sale_badge'    => 'yes',
			'post_author'        => isset( $vars['post_author'] ) ? $vars['post_author'] : 'yes',
			'order_by'           => '',
			'product_categories' => isset( $vars['post_categories'] ) ? $vars['post_categories'] : 'yes',
			'stock'              => '',
			'on_sale'            => '',
			'cf_list'            => array(),
			'masonry_style'      => isset( $vars['masonry_style'] ) ? $vars['masonry_style'] : 'no',
			'exclude_cat_id'     => '',
			'taxonomy'           => 'category',
			'pagination_style'   => 'numbers',
			'template'           => $template,
			'hide_wp_title'      => isset( $vars['hide_wp_title'] ) ? $vars['hide_wp_title'] : 'yes',
			'hide_wp_desc'       => isset( $vars['hide_wp_desc'] ) ? $vars['hide_wp_desc'] : 'yes',
		) );

		$rendered = $actions->render_products_html( $result['products'], $actual_type, $template, array(
			'hide_wp_title' => isset( $vars['hide_wp_title'] ) ? $vars['hide_wp_title'] : 'yes',
			'hide_wp_desc'  => isset( $vars['hide_wp_desc'] ) ? $vars['hide_wp_desc'] : 'yes',
			'wishlist'      => isset( $vars['wishlist'] ) ? $vars['wishlist'] : 'no',
		) );
		return $rendered['grid'];
	}

}
