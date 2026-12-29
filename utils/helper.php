<?php

namespace FilterPlus\Utils;

defined( 'ABSPATH' ) || exit;

/**
 * Helper function
 */
class Helper {

	use Singleton;

	/**
	 * Html markup validation
	 */
	public static function kses( $raw ) {
		$allowed_tags = [
			'a'                             => [
				'class'            => [],
				'href'             => [],
				'rel'              => [],
				'title'            => [],
				'target'           => [],
				'value'            => [],
				'data-product_id'  => [],
				'data-product_sku' => [],
				'data-quantity'    => [],
				'aria-label'       => [],
			],
			'input'                         => [
				'value'       => [],
				'type'        => [],
				'size'        => [],
				'name'        => [],
				'checked'     => [],
				'placeholder' => [],
				'id'          => [],
				'class'       => [],
				'data-label'  => [],
				'data-option'  => [],
				'data-send-empty' => []
			],

			'select'                        => [
				'value'       => [],
				'type'        => [],
				'size'        => [],
				'name'        => [],
				'placeholder' => [],
				'id'          => [],
				'class'       => [],
				'multiple'    => [],
				'data-option' => []							
			],
			'option'      => [
				'selected'    	=> [],
				'value'   		=> [],
				'disabled'    	=> []
			],
			'textarea'                      => [
				'value'       => [],
				'type'        => [],
				'size'        => [],
				'name'        => [],
				'rows'        => [],
				'cols'        => [],
				'placeholder' => [],
				'id'          => [],
				'class'       => [],
			],
			'abbr'                          => [
				'title' => [],
			],
			'b'                             => [],
			'blockquote'                    => [
				'cite' => [],
			],
			'cite'                          => [
				'title' => [],
			],
			'code'                          => [],
			'del'                           => [
				'datetime' => [],
				'title'    => [],
			],
			'dd'                            => [],
			'div'                           => [
				'data'  => [],
				'class' => [],
				'title' => [],
				'style' => [],
			],
			'dl'                            => [],
			'dt'                            => [],
			'em'                            => [],
			'h1'                            => [
				'class' => [],
			],
			'h2'                            => [
				'class' => [],
			],
			'h3'                            => [
				'class' => [],
			],
			'h4'                            => [
				'class' => [],
			],
			'h5'                            => [
				'class' => [],
			],
			'h6'                            => [
				'class' => [],
			],
			'i'                             => [
				'class' => [],
			],
			'img'                           => [
				'alt'    => [],
				'class'  => [],
				'height' => [],
				'src'    => [],
				'width'  => [],
			],
			'li'                            => [
				'class' => [],
			],
			'ol'                            => [
				'class' => [],
			],
			'p'                             => [
				'class' => [],
			],
			'q'                             => [
				'cite'  => [],
				'title' => [],
			],
			'span'                          => [
				'class' => [],
				'title' => [],
				'style' => [],
			],
			'small'                          => [
				'class' => [],
				'title' => [],
				'style' => [],
			],
			'iframe'                        => [
				'width'       => [],
				'height'      => [],
				'scrolling'   => [],
				'frameborder' => [],
				'allow'       => [],
				'src'         => [],
			],
			'strike'                        => [],
			'br'                            => [],
			'strong'                        => [],
			'data-wow-duration'             => [],
			'data-wow-delay'                => [],
			'data-wallpaper-options'        => [],
			'data-stellar-background-ratio' => [],
			'ul'                            => [
				'class' => [],
			],
			'label'                         => [
				'class' => [],
				'for' => [],
			],
			'svg' => [
					'class'           => [],
					'aria-hidden'     => [],
					'aria-labelledby' => [],
					'role'            => [],
					'xmlns'           => [],
					'width'           => [],
					'height'          => [],
					'viewbox'         => [],
					'viewBox'         => [],
					'preserveAspectRatio' => [],
					'focusable'       => [],
				],
				'g' => [
					'fill' => [],
					'transform' => [],
					'stroke' => [],
					'stroke-width' => [],
				],
				'title' => [],
				'path' => [
					'd' => [],
					'fill' => [],
					'stroke' => [],
					'fill-rule' => [],
					'transform' => [],
				],
				'circle' => [
					'cx' => [],
					'cy' => [],
					'r' => [],
					'fill' => [],
				],
				'rect' => [
					'x' => [],
					'y' => [],
					'width' => [],
					'height' => [],
					'rx' => [],
					'ry' => [],
					'fill' => [],
				],
				'polygon' => [
					'points' => [],
					'fill' => [],
				],
				'line' => [
					'x1'=>[],
					'y1'=>[],
					'x2'=>[],
					'y2'=>[],
					'stroke'=>[],
				],
				'polyline' => [
					'points'=>[],
					'fill'=>[],
					'stroke'=>[],
				],
				'ellipse' => [
					'cx'=>[], 'cy'=>[], 'rx'=>[], 'ry'=>[], 'fill'=>[],
				],
		];

		if ( function_exists( 'wp_kses' ) ) { // WP is here
			return wp_kses( $raw, $allowed_tags );
		} else {
			return $raw;
		}

	}

	/**
	 * Auto generate classname from path.
	 */
	public static function make_classname( $dirname ) {
		$dirname    = pathinfo( $dirname, PATHINFO_FILENAME );
		$class_name = explode( '-', $dirname );
		$class_name = array_map( 'ucfirst', $class_name );
		$class_name = implode( '_', $class_name );

		return $class_name;
	}

	/**
	 * Show Notices
	 */
	public static function push( $notice ) {

		$defaults = array(
			'id'               => '',
			'type'             => 'info',
			'show_if'          => true,
			'message'          => '',
			'class'            => 'active-notice',
			'dismissible'      => false,
			'btn'              => array(),
			'dismissible-meta' => 'user',
			'dismissible-time' => WEEK_IN_SECONDS,
			'data'             => '',
		);

		$notice = wp_parse_args( $notice, $defaults );

		$classes = array( 'notice', 'notice' );

		$classes[] = $notice['class'];

		if ( isset( $notice['type'] ) ) {
			$classes[] = 'notice-' . $notice['type'];
		}

		// Is notice dismissible?
		if ( true === $notice['dismissible'] ) {
			$classes[] = 'is-dismissible';

			// Dismissable time.
			$notice['data'] = ' dismissible-time=' . esc_attr( $notice['dismissible-time'] ) . ' ';
		}

		// Notice ID.
		$notice_id    = 'sites-notice-id-' . $notice['id'];
		$notice['id'] = $notice_id;

		if ( ! isset( $notice['id'] ) ) {
			$notice_id    = 'sites-notice-id-' . $notice['id'];
			$notice['id'] = $notice_id;
		} else {
			$notice_id = $notice['id'];
		}

		$notice['classes'] = implode( ' ', $classes );

		// User meta.
		$notice['data'] .= ' dismissible-meta=' . esc_attr( $notice['dismissible-meta'] ) . ' ';

		if ( 'user' === $notice['dismissible-meta'] ) {
			$expired = get_user_meta( get_current_user_id(), $notice_id, true );
		} elseif ( 'transient' === $notice['dismissible-meta'] ) {
			$expired = get_transient( $notice_id );
		}
		
		// Notice visible after transient expire.
		if ( isset( $notice['show_if'] ) ) {
			if ( true === $notice['show_if'] ) {
				// Is transient expired?
				if ( false === $expired || empty( $expired ) ) {
					self::markup( $notice );
				}
			}
		} else {
			self::markup( $notice );
		}
	}
	
	/**
	 * Markup Notice.
	 */
	public static function markup( $notice = [] ) {
		?>
		<div id="<?php echo esc_attr( $notice['id'] ); ?>" class="<?php echo esc_attr( $notice['classes'] ); ?>" <?php echo esc_html( $notice['data'] ); ?>>
			<p>
				<?php echo esc_html($notice['message']); ?>
			</p>

			<?php if ( !empty( $notice['btn'] ) ): ?>
				<p>
					<a href="<?php echo esc_url( $notice['btn']['url'] ); ?>" class="button-primary"><?php echo esc_html( $notice['btn']['label'] ); ?></a>
				</p>
			<?php endif;?>
		</div>
		<?php
	}

	/**
	 * Admin pages array
	 *
	 * @return array
	 */
	public static function admin_unique_id( ) {
		$admin_pages =  array(
			'filterplus_page_filter-plus-settings',
			'toplevel_page_filter_plus',
			'filterplus_page_filter-plus-overview',
			'filterplus_page_filter-sets',
			'filterplus_page_filter-options',
			'filterplus_page_filter-plus-license'
		);

		return $admin_pages;
	}

	/**
	 * Get product tags 
	 *
	 * @param [type] $taxonomy
	 */
	public static function get_product_tags( $tag , $type = "" ) {
		if( !class_exists('WooCommerce')){
			return array();
		}
		$terms      = get_terms( array(
			'taxonomy'   => $tag,
			'hide_empty' => false,
		) );
		
		$result_terms = array();
		foreach ($terms as $key => $value) {
			if ($type == "assoc" ) {
				$result_terms[$value->term_id] = $value->name;
			}
			else if ($type == "label_value" ) {
				$result_terms[$key]['value'] = $value->term_id;
				$result_terms[$key]['label'] = $value->name;
			}
		}

		if ( $type == "" ) {
			$result_terms = $terms;
		} 
		
		return $result_terms;

	}

	public static function woo_attribute_list($type=""){
		$result = array();
		if( !class_exists('WooCommerce')){ return $result; }
		foreach ( wc_get_attribute_taxonomies()  as $key => $value) {
			if ($type == "assoc" ) {
				$result[$value->attribute_id] = $value->attribute_name;
			}
			else if ($type == "label_value" ) {
				$result[] = array( 'value' => $value->attribute_id, 'label' => $value->attribute_name );
			}
		}

		if ( $type == "" ) {
			$result = wc_get_attribute_taxonomies();
		}

		return $result;
	}

	/**
	 * String to array
	 *
	 * @param [type] $tags
	 * @return array
	 */
	public static function array_data( $data ){
		$tag_arr = array();
		if ( !empty( $data ) ) {
			$tag_arr = explode( ',' , $data );
		}

		return $tag_arr;
	}



	/**
	 * Get attributes 
	 *
	 * @param [type] $taxonomy
	 * @return array
	 */
	public static function get_attributes( $taxonomy = "" , $type="" ) {
		$data       = array();
		$terms      = self::get_product_tags( $taxonomy );
		$data['label'] = wc_attribute_label( $taxonomy );
		$data['terms'] = $terms;

		return $data;
	}

	public static function size_attribute() {	
		$attrs      =  self::get_attributes( 'pa_size' );
		$title      = ! empty( $size_label ) ? $size_label : esc_html__( 'Best Match Item', 'filter-plus' );
		$get_attr   = array();
		foreach ( $attrs['terms'] as $key => $value ) {
			if ( ! empty( $value->term_id ) ) {
				$get_attr[ $key ]  = $value->term_id;
			}
		}

		return array(
			'get_attr' 	=> $get_attr,
			'label' 	=> $title,
		);
	}

	/**
	 * Brand filter is a Pro feature.
	 *
	 * @return bool
	 */
	public static function is_brand_filter_available() {
		return (bool) apply_filters( 'filterplus_brand_filter_available', class_exists( 'FilterPlusPro' ) );
	}

	/**
	 * Detect the product brand taxonomy.
	 *
	 * WooCommerce core (9.6+) registers `product_brand`; popular brand plugins
	 * use their own slugs. First registered one wins. Filterable via
	 * `filterplus_brand_taxonomies` (candidate list) / `filterplus_brand_taxonomy`.
	 *
	 * @return string Taxonomy slug or '' when no brand taxonomy exists.
	 */
	public static function brand_taxonomy() {
		$candidates = apply_filters(
			'filterplus_brand_taxonomies',
			array( 'product_brand', 'pwb-brand', 'yith_product_brand', 'berocket_brand' )
		);

		$found = '';
		foreach ( (array) $candidates as $candidate ) {
			if ( taxonomy_exists( $candidate ) ) {
				$found = $candidate;
				break;
			}
		}

		return (string) apply_filters( 'filterplus_brand_taxonomy', $found );
	}

	/**
	 * Brand image url (supports WooCommerce, Perfect Brands and YITH meta keys).
	 *
	 * @param int    $term_id Term id.
	 * @param string $size    Image size.
	 *
	 * @return string
	 */
	public static function brand_image_url( $term_id, $size = 'medium' ) {
		$thumb_id = 0;
		foreach ( array( 'thumbnail_id', 'pwb_brand_image', 'thumbnail', 'brand_image_id' ) as $meta_key ) {
			$value = get_term_meta( $term_id, $meta_key, true );
			if ( ! empty( $value ) && is_numeric( $value ) ) {
				$thumb_id = (int) $value;
				break;
			}
		}

		$url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, $size ) : '';
		if ( empty( $url ) && function_exists( 'wc_placeholder_img_src' ) ) {
			$url = wc_placeholder_img_src( $size );
		}

		return (string) $url;
	}

	/**
	 * Get brands.
	 *
	 * @param string $type    '' (term rows), 'assoc' (id => name) or 'label_value'.
	 * @param array  $args    include (csv ids), hide_empty (yes/no), orderby.
	 *
	 * @return array
	 */
	public static function get_brands( $type = '', $args = array() ) {
		$taxonomy = self::brand_taxonomy();
		if ( '' === $taxonomy ) {
			return array();
		}

		$query = array(
			'taxonomy'   => $taxonomy,
			'number'     => 200,
			'hide_empty' => ! ( isset( $args['hide_empty'] ) && 'no' === $args['hide_empty'] ),
			'orderby'    => 'name',
			'order'      => 'ASC',
		);
		if ( ! empty( $args['orderby'] ) ) {
			switch ( $args['orderby'] ) {
				case 'name-desc':
					$query['order'] = 'DESC';
					break;
				case 'count':
					$query['orderby'] = 'count';
					$query['order']   = 'DESC';
					break;
			}
		}
		if ( ! empty( $args['include'] ) ) {
			$include = is_array( $args['include'] ) ? $args['include'] : explode( ',', $args['include'] );
			$include = array_filter( array_map( 'absint', $include ) );
			if ( ! empty( $include ) ) {
				$query['include'] = $include;
				$query['orderby'] = empty( $args['orderby'] ) ? 'include' : $query['orderby'];
			}
		}

		$terms = get_terms( $query );
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return array();
		}

		// On the front end WooCommerce replaces `count` with the catalog-visible
		// product count (hidden products excluded). `hide_empty` in get_terms()
		// only looks at the raw count, so also drop brands with no visible
		// products - otherwise a brand would show but always filter to 0 results.
		if ( $query['hide_empty'] ) {
			$terms = array_filter(
				$terms,
				function ( $term ) {
					return (int) $term->count > 0;
				}
			);
		}

		$result = array();
		foreach ( $terms as $term ) {
			if ( 'assoc' === $type ) {
				$result[ $term->term_id ] = $term->name;
			} elseif ( 'label_value' === $type ) {
				$result[] = array( 'value' => $term->term_id, 'label' => $term->name );
			} else {
				$result[] = array(
					'term_id'  => $term->term_id,
					'name'     => $term->name,
					'slug'     => $term->slug,
					'count'    => $term->count,
					'taxonomy' => $taxonomy,
				);
			}
		}

		return $result;
	}

	/**
	 * Get categories
	 *
	 */
	public static function get_categories( $categories = "" , $type = false , $args = array() ) {
		extract($args);
		$taxonomy = !empty($taxonomy) ? $taxonomy : 'product_cat';
		$hide_empty = true;
		if ( !empty( $args['hide_empty']) && $args['hide_empty'] == 'no' ) {
			$hide_empty = false;
		}

		$args_cat = array(
			'taxonomy'   => $taxonomy,
			'number'     => 100,
			'hide_empty' => $hide_empty,
		);
		if ( ! empty( $args['category_orderby'] ) ) {
			switch ( $args['category_orderby'] ) {
				case 'name':
					$args_cat['orderby'] = 'name';
					$args_cat['order']   = 'ASC';
					break;
				case 'name-desc':
					$args_cat['orderby'] = 'name';
					$args_cat['order']   = 'DESC';
					break;
				case 'count':
					$args_cat['orderby'] = 'count';
					$args_cat['order']   = 'DESC';
					break;
			}
		}
		if ( !empty($categories)) {
			$args_cat['include'] = explode(",",$categories);
		}
		if ( !empty($args['exclude_categories']) ) {
			$exclude_ids = array_map( 'intval', explode( ',', $args['exclude_categories'] ) );
			$existing_exclude = ! empty( $args_cat['exclude'] ) ? $args_cat['exclude'] : array();
			$args_cat['exclude'] = array_merge( $existing_exclude, $exclude_ids );
		}
		if ( $type == "" && empty($categories) ) {
			$category = get_term_by( 'slug' , 'uncategorized' , $taxonomy );
			$uncategorized 	= !empty($category) ? $category->term_id : null;
			$existing_exclude = ! empty( $args_cat['exclude'] ) ? (array) $args_cat['exclude'] : array();
			// phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_exclude -- Excluding uncategorized is necessary for proper category display
			$args_cat['exclude'] = array_merge( $existing_exclude, array_filter( array( $uncategorized ) ) );
		}

		$cat = get_categories( $args_cat );
		$result_cat = array();
		foreach ($cat as $key => $value) {
			$sub_cats = self::get_sub_categories($value->term_id,$taxonomy , $type );

			if ( ( $type == "assoc" || $type == "" || $type == false ) ) {
				// When specific categories are requested via include, return them regardless of parent status
				if ( !empty($categories) || ($value->parent == 0 && $value->slug !== 'uncategorized') ) {
					$result_cat[$key]['term_id'] = $value->term_id;
					$result_cat[$key]['name'] = $value->name;
					$result_cat[$key]['slug'] = $value->slug;
					$result_cat[$key]['count'] = $value->count;
					$result_cat[$key]['sub_categories'] = $sub_cats;
				}
			}
			else if ($type == "widget" ) {
				$result_cat[$value->term_id] 	= $value->name;
			}
			else if ($type == "label_value" ) {
				$result_cat[$key]['value'] 		= $value->term_id;
				$result_cat[$key]['label'] 		= $value->name;
				$result_cat[$key]['sub_categories'] = $sub_cats;
			}
		}
		return $result_cat;
	}

	public static function get_sub_categories($parent_id,$taxonomy,$type) {
		$result_cat = array();
		$args = array('orderby' => 'name', 'parent' => $parent_id , 'taxonomy' => $taxonomy );
		$subcategories = get_categories( $args );
		foreach ($subcategories as $key => &$value) {			
			if ( $type == "assoc" || $type == "" ) {
				$result_cat[$key][$value->term_id] 	= $value->name;
				$result_cat[$key]['term_id'] = $value->term_id;
				$result_cat[$key]['name'] = $value->name;
				$result_cat[$key]['slug'] = $value->slug;
				$result_cat[$key]['count'] = $value->count;
			} 
			else if ($type == "label_value" ) {
				$result_cat[$key]['value'] = $value->term_id;
				$result_cat[$key]['label'] = $value->name;
			} 
		}
		return $result_cat;
	}

	/**
	 * Get all custom post type
	 *
	 * @return array
	 */
	public static function custom_post_type($type='')  {
		$result_data = array();
		$args = array(
			'public'   => true,
			'_builtin' => false,
		);

		$operator        = 'and';
		$post_type_objs  = get_post_types( $args, 'objects', $operator );

		$post_types = array();
		foreach ( $post_type_objs as $obj ) {
			$post_types[ $obj->name ] = $obj->label;
		}

		if ( ! empty( $post_types ) ) {
			$first_index = array( '' => esc_html__( 'Select Custom Post Type', 'filter-plus' ) );
		} else {
			$first_index = array( '' => esc_html__( 'No Custom Post Type Found', 'filter-plus' ) );
		}
		$all_post_types = $first_index + $post_types;

		if ( $type == 'label_value' ) {
			foreach ( $all_post_types as $key => $value ) {
				$result_data[] = array( 'label' => $value, 'value' => $key );
			}
		} else {
			$result_data = $all_post_types;
		}

		return $result_data;
	}


	/**
	 * Product category and tag filtering
	 *
	 * @param [type] $param
	 * @param [type] $args
	 */
	public static function product_filter( $param , $args ) {
		if ( ! empty($param['cat_id']) ) {
			$cat_id = $param['cat_id'];
		}else{
			$cat_id = !empty($param['filter_param']['product_cat']) ? $param['filter_param']['product_cat'] : [];
		}

		// Category archive layout: always lock the query to the current archived
		// category server-side. Client-supplied cat_id (DOM pre-select) is not
		// trusted alone, since it can fail to match (race conditions, nested
		// sub-categories, stale cache) and would otherwise return products from
		// every category. This override wins regardless of what the client sent.
		if ( ! empty( $param['enable_category_layout'] ) && $param['enable_category_layout'] === 'yes' && ! empty( $param['current_cat_id'] ) ) {
			$cat_id = array( (int) $param['current_cat_id'] );
		}

		if ( !empty( $param['taxonomy']) && !empty( $cat_id ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for taxonomy filtering
			$args['tax_query'] = array(
				array(
					'taxonomy' => $param['taxonomy'],
					'field'    => 'id',
					'terms'    => (array) $cat_id,
				),
			);
		}

		//filter by attributes
		if ( ! empty( $param['taxonomies'] ) ) {
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for attribute filtering
			$args['tax_query'] = array('relation' => 'AND' );
			if ( ! empty( $param['cat_id'] ) ) {
				// Expand only PARENT cat_ids to include their direct children
				$cat_id_attr = $param['cat_id'];
				$cat_id_with_children_attr = array();
				foreach ( (array) $cat_id_attr as $term_id ) {
					$cat_id_with_children_attr[] = $term_id;
					// Only expand if this category has children
					$children = get_term_children( (int) $term_id, $param['taxonomy'] );
					if ( ! empty( $children ) && ! is_wp_error( $children ) ) {
						$cat_id_with_children_attr = array_merge( $cat_id_with_children_attr, $children );
					}
				}
				$product_cat = array(
					'taxonomy' => $param['taxonomy'],
					'field'    => 'id',
					'terms'    => $cat_id_with_children_attr,
				);
				array_push( $args['tax_query'] , $product_cat );
			}
			foreach ( $param['taxonomies'] as $key => $value ) {
				$taxonomy = array(
					'taxonomy' => $key,
					'field'    => 'id',
					'terms'    => $value,
				);
				array_push( $args['tax_query'] , $taxonomy );
			}
		}

		if ( ! empty( $param['exclude_cat_id'] ) && ! empty( $param['taxonomy'] ) ) {
			$exclude_ids = is_array( $param['exclude_cat_id'] )
				? array_map( 'intval', $param['exclude_cat_id'] )
				: array_map( 'intval', explode( ',', $param['exclude_cat_id'] ) );
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for category exclusion
			$not_in_clause = array(
				'taxonomy' => $param['taxonomy'],
				'field'    => 'id',
				'terms'    => $exclude_ids,
				'operator' => 'NOT IN',
			);
			if ( isset( $args['tax_query']['relation'] ) ) {
				// Already has AND relation (attribute filtering branch) — just append
				$args['tax_query'][] = $not_in_clause;
			} elseif ( ! empty( $args['tax_query'][0]['terms'] ) ) {
				// Has a meaningful non-empty IN clause (user picked a category) — combine with AND
				$args['tax_query'] = array( 'relation' => 'AND', $args['tax_query'][0], $not_in_clause );
			} else {
				// No meaningful existing clause (empty or missing terms) — NOT IN alone
				$args['tax_query'] = array( $not_in_clause );
			}
		}

		// Categories chosen in the filter settings limit the results to those categories
		// (sub-categories included). Category archive pages are already locked above.
		$is_category_layout = ! empty( $param['enable_category_layout'] ) && 'yes' === $param['enable_category_layout'] && ! empty( $param['current_cat_id'] );
		if ( ! empty( $param['include_cat_id'] ) && ! empty( $param['taxonomy'] ) && ! $is_category_layout ) {
			$include_ids = is_array( $param['include_cat_id'] ) ? $param['include_cat_id'] : explode( ',', $param['include_cat_id'] );
			$include_ids = array_values( array_filter( array_map( 'absint', $include_ids ) ) );
			if ( ! empty( $include_ids ) ) {
				$include_clause = array(
					'taxonomy' => $param['taxonomy'],
					'field'    => 'term_id',
					'terms'    => $include_ids,
				);
				if ( empty( $args['tax_query'] ) ) {
					// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for category filtering
					$args['tax_query'] = array( $include_clause );
				} elseif ( isset( $args['tax_query']['relation'] ) ) {
					$args['tax_query'][] = $include_clause;
				} else {
					$args['tax_query'] = array( 'relation' => 'AND', $args['tax_query'], $include_clause );
				}
			}
		}

		// filter by brand (multi select: product matches ANY selected brand)
		$brand_ids      = ! empty( $param['brand_id'] ) ? array_filter( array_map( 'absint', (array) $param['brand_id'] ) ) : array();
		$brand_taxonomy = self::brand_taxonomy();
		if ( ! empty( $brand_ids ) && '' !== $brand_taxonomy && self::is_brand_filter_available() ) {
			$brand_clause = array(
				'taxonomy' => $brand_taxonomy,
				'field'    => 'term_id',
				'terms'    => array_values( $brand_ids ),
				'operator' => 'IN',
			);
			if ( empty( $args['tax_query'] ) ) {
				// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required for brand filtering
				$args['tax_query'] = array( $brand_clause );
			} elseif ( isset( $args['tax_query']['relation'] ) ) {
				$args['tax_query'][] = $brand_clause;
			} else {
				$args['tax_query'] = array( 'relation' => 'AND', $args['tax_query'], $brand_clause );
			}
		}

		return $args;
	}

	/**
	 * Get products terms
	 *
	 * @param [type] $param
	 * @return array
	 */
	public static function get_single_product_tags($param) {
		if (empty($param['cat_id'])) {
			return array();
		}

		$args = array(
			'post_type'             => $param['filter_type'],
			'post_status'           => 'publish',
			'posts_per_page'        => '-1',
		);
		$args = self::product_filter( array('cat_id'=> $param['cat_id'] , 'taxonomy'=> $param['taxonomy'] ) , $args );
		$posts = get_posts( $args );
		$all_terms = array();
		if (!empty($posts)) {
			foreach ($posts as $key => $value) {
				if ( !empty( $param['filter_param']) ) {
					foreach ($param['filter_param'] as $key => $taxonomy) {
						$terms = wp_get_post_terms( $value->ID , $key );
						if ( !empty( $terms ) ) {
							foreach ($terms as $term) {
								$all_terms[$key][] = $term->term_id;
							}
						}
					}
				}
			}
		}

		$result        = self::get_product_term( $param['filter_param'] , $all_terms );

		return $result;
	}
	
	/**
	 * get product term
	 *
	 * @param [type] $id
	 * @param [type] $filter_param
	 * @return array
	 */
	public static function get_product_term( $filter_param , $all_terms ) {
		$disable_terms = array();
		foreach ($filter_param as $key => $value) {
			if (!empty($all_terms[$key])) {
				$disable_terms[$key] = array_values(array_diff($value,$all_terms[$key]));
			}
			else{
				$disable_terms[$key] = $filter_param[$key];
			}
		}

		return $disable_terms;
	}
	
	/**
	 * Currency with simple and position
	 *
	 * @param [type] $price
	 */
	public static function currency_position( $price ) {
        $price =  floatval($price);
        $currency_symbol = get_woocommerce_currency_symbol();
        $currency_pos    = get_option( 'woocommerce_currency_pos' );

        switch( $currency_pos ){
            case "left":
                $price_with_symbol = $currency_symbol . $price;
                break;
            case "right":
                $price_with_symbol = $price . $currency_symbol;
                break;
            case "left_space":
                $price_with_symbol = $currency_symbol . ' '. $price;
                break;
            case "right_space":
                $price_with_symbol = $price.' ' . $currency_symbol;
                break;

            default:
                $price_with_symbol = $currency_symbol . $price;
        }
        
        return $price_with_symbol;		
	}
	
	/**
	 * Get min max price off all products
	 *
	 * @return array
	 */
	public static function get_min_max_price() {
		$price  = array( 'min' => '' , 'max'=> '' );

		if( !class_exists('WooCommerce')){ return $price; }

		$min = PHP_FLOAT_MAX;
		$max = 0.00;
		 
		$all_ids = get_posts( array(
		   'post_type' => 'product',
		   'numberposts' => -1,
		   'post_status' => 'publish',
		   'fields' => 'ids',
		) );
		 
		foreach ( $all_ids as $id ) {
		   $product = wc_get_product( $id );
		   if ( $product->is_type( 'simple' ) ) {
			  $min = $product->get_price() < $min ? $product->get_price() : $min;
			  $max = $product->get_price() > $max ? $product->get_price() : $max;
		   } elseif ( $product->is_type( 'variable' ) ) {
			  $prices = $product->get_variation_prices();
			  $min = current( $prices['price'] ) < $min ? current( $prices['price'] ) : $min;
			  $max = end( $prices['price'] ) > $max ? end( $prices['price'] ) : $max;
		   } 
		}
		 
		$price  = array( 'min' => $min , 'max'=> $max );
		return $price;
	}

	/**
	 * Render html.
	 */
	public static function render( $content ) {
		if ( $content == "" ) {
			return "";
		}

		return $content;
	}

	/**
	 * Settings option
	 * @return array
	 */
	public static function get_settings_key() {
		$settings_key = array( 'woo_order_filter_product'=> 'no',
		'woo_order_filter_status'=> 'no','seo_elements'=> array(),
		'seo_elements_format'=> '' , 'nice_url'=> '', 'seo_slug_url'=> '',

		'refresh_url'=> '', 'primary_color'=> self::DEFAULT_PRIMARY_COLOR, 'secondary_color'=> '#ffffff',
		'show_layout_on_product_archive'=> 'no', 'product_archive_layout'=> '1'
		);

		return $settings_key;
	}

	/** Primary Color setting when not customized: every template keeps its own colors. */
	const DEFAULT_PRIMARY_COLOR = '#2d73e7';

	/**
	 * Admin settings
	 */
	public static function get_settings() {
		$settings = array();
		$get_settings 				   = get_option('filter_plus_settings', true );
		$settings_key 				   = self::get_settings_key();
		foreach ($settings_key as $key => $value) {
			$settings[$key] = !empty($get_settings[$key]) ? $get_settings[$key] : $value;
		}
		// White was the old "not set" value of the primary color.
		if ( '#ffffff' === $settings['primary_color'] ) {
			$settings['primary_color'] = self::DEFAULT_PRIMARY_COLOR;
		}
		
		return $settings;
	}

	/**
	 * check nonce
	 *
	 */
	public function verify_nonce($nonce_index,$nonce_value) {
		if ( is_null( $nonce_index ) || ! wp_verify_nonce( $nonce_value, $nonce_index ) ) {
			wp_send_json( array(
				'message'  	=> __( 'Security check failed', 'filter-plus' ),
				'code' 		=> 401
			) );
		}
	}

	/**
	 * Get author list
	 *
	 * @return array
	 */
	public function author_list($ids='',$type='') {
		$user_list = array();
		$user_ids = $ids == '' ? '' : explode(',',$ids);
		$args = [
			'include' => $user_ids,
			'fields'  => [ 'ID', 'display_name'],
		  ];
		// No explicit list: only people who actually wrote published posts (not every customer/subscriber).
		if ( empty( $user_ids ) ) {
			$args['has_published_posts'] = true;
		}
		$users = get_users($args);
		foreach ($users as $user) {
			$full_name = trim( get_user_meta($user->ID, 'first_name', true) .' '. get_user_meta($user->ID, 'last_name', true) );
			// Fall back to the display name so users without first/last name don't render as blank options.
			if ( '' === $full_name ) {
				$full_name = $user->display_name;
			}
			if ( $type == 'label_value' ) {
				$user_list[] = array('label'=> $full_name , 'value'=>$user->ID);
			} else {
				$user_list[$user->ID] = $full_name;
			}
			
		}

		return $user_list;
	}

	/**
	 * Admin pages array
	 *
	 */
	public static function rating_html($star,$template="1") {
		$rating = '
		<svg  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="15" height="15" viewBox="0 0 256 256" xml:space="preserve">
			<g style="stroke: none; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: none; fill-rule: nonzero; opacity: 1;" transform="translate(1.4065934065934016 1.4065934065934016) scale(2.81 2.81)" >
				<path class="rating" d="M 47.755 3.765 l 11.525 23.353 c 0.448 0.907 1.313 1.535 2.314 1.681 l 25.772 3.745 c 2.52 0.366 3.527 3.463 1.703 5.241 L 70.42 55.962 c -0.724 0.706 -1.055 1.723 -0.884 2.72 l 4.402 25.667 c 0.431 2.51 -2.204 4.424 -4.458 3.239 L 46.43 75.47 c -0.895 -0.471 -1.965 -0.471 -2.86 0 L 20.519 87.588 c -2.254 1.185 -4.889 -0.729 -4.458 -3.239 l 4.402 -25.667 c 0.171 -0.997 -0.16 -2.014 -0.884 -2.72 L 0.931 37.784 c -1.824 -1.778 -0.817 -4.875 1.703 -5.241 l 25.772 -3.745 c 1.001 -0.145 1.866 -0.774 2.314 -1.681 L 42.245 3.765 C 43.372 1.481 46.628 1.481 47.755 3.765 z" style="stroke: none; stroke-width: 1; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill-rule: nonzero; opacity: 1;" transform=" matrix(1 0 0 1 0 0) " stroke-linecap="round" />
			</g>
		</svg>
		';
		$rating_light = '
		<svg  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" width="15" height="15" viewBox="0 0 256 256" xml:space="preserve">
			<g style="stroke: none; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill: none; fill-rule: nonzero; opacity: 1;" transform="translate(1.4065934065934016 1.4065934065934016) scale(2.81 2.81)" >
				<path class="rating_light" d="M 47.755 3.765 l 11.525 23.353 c 0.448 0.907 1.313 1.535 2.314 1.681 l 25.772 3.745 c 2.52 0.366 3.527 3.463 1.703 5.241 L 70.42 55.962 c -0.724 0.706 -1.055 1.723 -0.884 2.72 l 4.402 25.667 c 0.431 2.51 -2.204 4.424 -4.458 3.239 L 46.43 75.47 c -0.895 -0.471 -1.965 -0.471 -2.86 0 L 20.519 87.588 c -2.254 1.185 -4.889 -0.729 -4.458 -3.239 l 4.402 -25.667 c 0.171 -0.997 -0.16 -2.014 -0.884 -2.72 L 0.931 37.784 c -1.824 -1.778 -0.817 -4.875 1.703 -5.241 l 25.772 -3.745 c 1.001 -0.145 1.866 -0.774 2.314 -1.681 L 42.245 3.765 C 43.372 1.481 46.628 1.481 47.755 3.765 z" style="stroke: none; stroke-width: 1; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill-rule: nonzero; opacity: 1;" transform=" matrix(1 0 0 1 0 0) " stroke-linecap="round" />
			</g>
		</svg>
		';

		// Text stars remain visible even when a theme hides or resets inline SVGs.
		$rating       = '<span class="fp-rating-star" aria-hidden="true">★</span>';
		$rating_light = '<span class="fp-rating-star fp-rating-star-muted" aria-hidden="true">☆</span>';

		$html = "<li data-star=".$star."><span class='rating_block rate_".$template."' aria-label='" . esc_attr( $star . ' out of 5 stars' ) . "'>";
		for($i=0; $i < 5; $i++) { 
			if ( $star == 5 ) {
				$html .= $rating;
			}
			if ( $star == 4 ) {
				if ( $i > 3 ) {
					$html .= $rating_light;
				}else{
					$html .= $rating;
				}
			}
			if ( $star == 3 ) {
				if ( $i > 2 ) {
					$html .= $rating_light;
				}else{
					$html .= $rating;
				}
			}
			if ( $star == 2 ) {
				if ( $i > 1 ) {
					$html .= $rating_light;
				}else{
					$html .= $rating;
				}
			}
			if ( $star == 1 ) {
				if ( $i > 0 ) {
					$html .= $rating_light;
				}else{
					$html .= $rating;
				}
			}
		}
		$html .= "</span>
		<span>".$star." Star</span>
		</li>";
		
		echo wp_kses_post( Helper::render( $html ) );
	}

	/**
	 * Get custom fields keys
	 *
	 * @return array
	 */
	public static function get_custom_fields_keys( $post_type = 'post' , $type='' ) {
		$all_keys  = array();

		$posts = get_posts(array('post_type'=> $post_type ));
		if (empty($posts)) {
			return $all_keys;
		}
		$meta_keys = get_post_meta($posts[0]->ID);

		foreach($meta_keys as $meta_key=>$meta_value) {
			if ( $type == '' ) {
				$all_keys[$meta_key] = $meta_key;
			}else{
				$all_keys[] = array('label'=>$meta_key,'value'=>$meta_key);
			}
		}

		return $all_keys;
	}

	/**
	 * Custom Field Condition
	 *
	 */
	public static function custom_field_condition() {
		return array('OR'=>esc_html__('OR','filter-plus'),'AND'=>esc_html__('AND','filter-plus'));
	}

	/**
	 * Custom Field Condition
	 *
	 */
	public static function pro_active_message($message='') {
		if ( !class_exists('FilterPlusPro')) {
			$pro_message = $message == '' ? esc_html__('Please Active FilterPlus Pro. It is Premium feature.','filter-plus') : $message;
			return $pro_message;
		}
		return true;
	}

	/** @var array Price limits of the filter being rendered; empty means "use the catalog price". */
	private static $price_limits = array( 'min' => '', 'max' => '' );

	/**
	 * Set the price limits of the filter being rendered (Pro).
	 *
	 * The price templates, including those of the Pro plugin, read them through get_price_range().
	 *
	 * @param mixed $min Minimum Price Range option.
	 * @param mixed $max Maximum Price Range option.
	 */
	public static function set_price_limits( $min = '', $max = '' ) {
		$is_pro = class_exists( 'FilterPlusPro' );

		self::$price_limits = array(
			'min' => $is_pro && absint( $min ) > 0 ? absint( $min ) : '',
			'max' => $is_pro && absint( $max ) > 0 ? absint( $max ) : '',
		);
	}

	/**
	 * Lowest and highest price of the price range filter.
	 *
	 * @return array
	 */
	public static function get_price_range() {
		$get_price = \FilterPlus\Utils\Helper::instance()->get_min_max_price();
		$min = self::$price_limits['min'] === '' ? $get_price['min'] : self::$price_limits['min'];
		$max = self::$price_limits['max'] === '' ? $get_price['max'] : self::$price_limits['max'];

		// Limits that leave nothing to slide between are ignored.
		if ( (float) $max <= (float) $min ) {
			$min = $get_price['min'];
			$max = $get_price['max'];
		}

		// Ensure minimum value is at least 1
		$min = max(1, intval($min));

		return array('min'=>$min,'max'=>$max);
	}

	/**
	 * Templates for widgets
	 *
	 * @return array
	 */
	public static function widgets_templates($limit = 5 )  {
		$pro = '';
		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$pro  = esc_html__( 'Pro', 'filter-plus' );
		}
		$templates = array( 1  => esc_html__( 'Template 1', 'filter-plus' ) );
		for ($i=1; $i <= $limit ; $i++) {
			$pro_tag = $i == 1 ? '' : ' '. $pro;
			/* translators: %d: template number */
			$templates[$i] = sprintf( esc_html__( 'Template %d', 'filter-plus' ), $i ) . $pro_tag;
		}

		return $templates;
	}

	/**
	 * Pagination Style
	 *
	 * @return array
	 */
	public static function pagination_style()  {
		return array('numbers'=>esc_html__('Numbers','filter-plus'),
		'loadmore'=>esc_html__('Load More','filter-plus'));
	}

	/**
	 * Filter position
	 *
	 * @return array
	 */
	public static function filter_position()  {
		return array('left'=>esc_html__('Left','filter-plus'),
			'right'=>esc_html__('Right','filter-plus'));
	}

	/**
	 * Registered WordPress/WooCommerce image sizes available for the product/post thumbnail.
	 *
	 * @param string $type 'label_value' returns [{label, value}, ...] for JS consumers; default returns value => label.
	 * @return array
	 */
	public static function product_image_sizes( $type = '' ) {
		$sizes      = array();
		$registered = wp_get_registered_image_subsizes();
		$preferred  = array( 'woocommerce_thumbnail', 'woocommerce_single', 'thumbnail', 'medium', 'medium_large', 'large' );

		foreach ( $preferred as $slug ) {
			if ( isset( $registered[ $slug ] ) ) {
				$sizes[ $slug ] = self::image_size_label( $slug, $registered[ $slug ] );
			}
		}
		foreach ( $registered as $slug => $data ) {
			if ( ! isset( $sizes[ $slug ] ) ) {
				$sizes[ $slug ] = self::image_size_label( $slug, $data );
			}
		}
		$sizes['full']   = esc_html__( 'Full Size', 'filter-plus' );
		$sizes['custom'] = esc_html__( 'Custom Size', 'filter-plus' );

		if ( $type == 'label_value' ) {
			$result = array();
			foreach ( $sizes as $value => $label ) {
				$result[] = array( 'label' => $label, 'value' => $value );
			}
			return $result;
		}

		return $sizes;
	}

	/**
	 * Human readable label for a registered image size.
	 *
	 * @param string $slug
	 * @param array  $data width/height
	 * @return string
	 */
	private static function image_size_label( $slug, $data ) {
		$name = ucwords( str_replace( array( '_', '-' ), ' ', $slug ) );
		if ( ! empty( $data['width'] ) && ! empty( $data['height'] ) ) {
			$name .= ' (' . intval( $data['width'] ) . 'x' . intval( $data['height'] ) . ')';
		}
		return $name;
	}

	/**
	 * Return a real, on-disk cropped/resized image for a custom width x height that
	 * has no registered WordPress image size. wp_get_attachment_image() cannot do
	 * this on its own — passed an arbitrary array( $w, $h ) it only matches an
	 * already-generated subsize or falls back to serving the full-size file with
	 * width/height HTML attributes (no real byte savings, wrong intrinsic size).
	 *
	 * The generated file is cached in the attachment's metadata (as a subsize named
	 * fp-custom-{w}x{h}) so it's only generated once per attachment/dimension pair.
	 *
	 * @param int   $attachment_id
	 * @param int   $width
	 * @param int   $height
	 * @param array $attr Extra HTML attributes (e.g. 'style', 'class' additions).
	 * @return string Full <img> tag, or '' on failure.
	 */
	public static function custom_sized_attachment_image( $attachment_id, $width, $height, $attr = array() ) {
		$attachment_id = intval( $attachment_id );
		$width  = max( 1, intval( $width ) );
		$height = max( 1, intval( $height ) );

		if ( ! $attachment_id || ! wp_attachment_is_image( $attachment_id ) ) {
			return '';
		}

		$size_name = 'fp-custom-' . $width . 'x' . $height;
		$metadata  = wp_get_attachment_metadata( $attachment_id );
		$file_url  = '';
		$out_w     = $width;
		$out_h     = $height;

		// Already generated for this attachment? Reuse it.
		if ( ! empty( $metadata['sizes'][ $size_name ]['file'] ) && ! empty( $metadata['file'] ) ) {
			$upload_dir = wp_get_upload_dir();
			$sub_dir    = trailingslashit( str_replace( wp_basename( $metadata['file'] ), '', $metadata['file'] ) );
			$file_url   = trailingslashit( $upload_dir['baseurl'] ) . $sub_dir . $metadata['sizes'][ $size_name ]['file'];
			$out_w      = $metadata['sizes'][ $size_name ]['width'];
			$out_h      = $metadata['sizes'][ $size_name ]['height'];
		}

		// Not generated yet — crop/resize it now and cache the result.
		if ( empty( $file_url ) ) {
			$original_file = get_attached_file( $attachment_id );
			if ( ! $original_file || ! file_exists( $original_file ) ) {
				return '';
			}

			$editor = wp_get_image_editor( $original_file );
			if ( is_wp_error( $editor ) ) {
				return '';
			}

			$editor->resize( $width, $height, true ); // true = hard crop, matches WP's own size behavior.
			$saved = $editor->save();
			if ( is_wp_error( $saved ) || empty( $saved['path'] ) ) {
				return '';
			}

			$upload_dir = wp_get_upload_dir();
			$file_url   = str_replace( wp_normalize_path( $upload_dir['basedir'] ), $upload_dir['baseurl'], wp_normalize_path( $saved['path'] ) );
			$out_w      = ! empty( $saved['width'] ) ? $saved['width'] : $width;
			$out_h      = ! empty( $saved['height'] ) ? $saved['height'] : $height;

			if ( ! empty( $metadata ) ) {
				$metadata['sizes'][ $size_name ] = array(
					'file'      => $saved['file'],
					'width'     => $out_w,
					'height'    => $out_h,
					'mime-type' => $saved['mime-type'],
				);
				wp_update_attachment_metadata( $attachment_id, $metadata );
			}
		}

		$alt = trim( wp_strip_all_tags( get_post_meta( $attachment_id, '_wp_attachment_image_alt', true ) ) );

		$default_attr = array(
			'src'    => $file_url,
			'class'  => "attachment-{$size_name} size-{$size_name} wp-post-image",
			'alt'    => $alt,
			'width'  => $out_w,
			'height' => $out_h,
			'loading'=> 'lazy',
		);
		$attr = wp_parse_args( $attr, $default_attr );

		$html = '<img';
		foreach ( $attr as $name => $value ) {
			if ( $value === '' || $value === null ) {
				continue;
			}
			$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( $value ) . '"';
		}
		$html .= ' />';

		return $html;
	}

	/**
	 * Product archive layout template options
	 *
	 * @return array
	 */
	public static function product_archive_layout_options()  {
		$options = array();
		for ( $i = 1; $i <= 9; $i++ ) {
			/* translators: %d: template number */
			$options[ $i ] = sprintf( esc_html__( 'Template %d', 'filter-plus' ), $i );
		}

		return $options;
	}

}
