<?php

namespace FilterPlus\Core\Frontend;

use FilterPlus\Utils\Singleton;

defined( 'ABSPATH' ) || exit;

/**
 * Attribute sidebar: [filter_plus_sidebar]
 *
 * A product grid with an attribute filter beside it. Shoppers pick one value per
 * attribute, or several with Filter Plus Pro (matches ANY of them); different
 * attributes must all match. The state lives in the URL using WooCommerce's own parameter names
 * (filter_color=red,blue&query_type_color=or), so results can be shared and
 * bookmarked, and the form still works without JavaScript.
 *
 * @since 1.1.52
 */
class AttributeSidebar {

	use Singleton;

	const PAGE_VAR = 'fps_page';

	/**
	 * Register shortcode and assets.
	 *
	 * @return void
	 */
	public function init() {
		add_shortcode( 'filter_plus_sidebar', array( $this, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'assets' ) );
	}

	/**
	 * Register assets; print them in the head when the page is known to need them.
	 *
	 * @return void
	 */
	public function assets() {
		wp_register_style( 'filter-plus-sidebar', \FilterPlus::assets_url() . 'css/attribute-sidebar.css', array(), \FilterPlus::asset_version( 'css/attribute-sidebar.css' ) );
		wp_register_script( 'filter-plus-sidebar', \FilterPlus::assets_url() . 'js/attribute-sidebar.js', array(), \FilterPlus::asset_version( 'js/attribute-sidebar.js' ), true );

		$post = get_post();
		if ( is_singular() && $post && has_shortcode( $post->post_content, 'filter_plus_sidebar' ) ) {
			wp_enqueue_style( 'filter-plus-sidebar' );
		}
	}

	/**
	 * Whether shoppers may pick several values per attribute (Pro).
	 *
	 * @return bool
	 */
	public static function is_multiple() {
		return class_exists( 'FilterPlusPro' );
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public function render( $atts ) {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return '';
		}

		$atts = shortcode_atts(
			array(
				'attributes' => 'color,size',
				'swatches'   => 'color,colour',
				'buttons'    => 'size',
				'category'   => '',
				'limit'      => 12,
				'columns'    => 3,
				'accent'     => '#d4351c',
				'corners'    => 8,
				'title'      => __( 'Filters', 'filter-plus' ),
			),
			$atts,
			'filter_plus_sidebar'
		);

		$groups = $this->groups( $atts );
		if ( ! $groups ) {
			return current_user_can( 'manage_woocommerce' )
				? '<p>' . esc_html__( 'Attribute sidebar: none of the chosen product attributes exist. Check the "attributes" option.', 'filter-plus' ) . '</p>'
				: '';
		}

		wp_enqueue_style( 'filter-plus-sidebar' );
		wp_enqueue_script( 'filter-plus-sidebar' );

		$base     = $this->base_tax_query( $atts['category'] );
		$columns  = min( 6, max( 1, absint( $atts['columns'] ) ) );
		$orderby  = $this->orderby();
		// WooCommerce takes field and direction apart: "price-desc" => price, DESC.
		$sort     = explode( '-', $orderby, 2 );
		$ordering = WC()->query->get_catalog_ordering_args( $sort[0], isset( $sort[1] ) ? strtoupper( $sort[1] ) : '' );
		$paged    = isset( $_GET[ self::PAGE_VAR ] ) ? max( 1, absint( $_GET[ self::PAGE_VAR ] ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only filter

		$query_args = array(
			'post_type'           => 'product',
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'posts_per_page'      => min( 100, max( 1, absint( $atts['limit'] ) ) ),
			'paged'               => $paged,
			'orderby'             => $ordering['orderby'],
			'order'               => $ordering['order'],
			'tax_query'           => $this->tax_query( $base, $groups ), // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- filtering by attribute is the feature
		);
		if ( ! empty( $ordering['meta_key'] ) ) {
			$query_args['meta_key'] = $ordering['meta_key']; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- set by WooCommerce for sorting
		}
		$products = new \WP_Query( apply_filters( 'filterplus_sidebar_query_args', $query_args, $atts ) );
		// Price/popularity sorting hooks into every query until removed.
		WC()->query->remove_ordering_args();

		foreach ( $groups as $key => $group ) {
			$counts = $this->counts( $this->tax_query( $base, $groups, $key ), $group['taxonomy'] );
			foreach ( $group['terms'] as $i => $term ) {
				$count = isset( $counts[ $term['id'] ] ) ? $counts[ $term['id'] ] : 0;
				$groups[ $key ]['terms'][ $i ]['count'] = $count;
				$groups[ $key ]['terms'][ $i ]['url']   = $this->toggle_url( $groups, $key, $term['slug'] );
			}
		}

		$accent = sanitize_hex_color( $atts['accent'] );
		$accent = $accent ? $accent : '#d4351c';
		$style  = sprintf(
			'--fps-accent:%s;--fps-on-accent:%s;--fps-radius:%dpx',
			$accent,
			wc_light_or_dark( $accent, '#1b1b1f', '#ffffff' ),
			min( 40, absint( $atts['corners'] ) )
		);
		$data   = array(
			'groups'     => $groups,
			'products'   => $products,
			'columns'    => $columns,
			'paged'      => $paged,
			'orderby'    => $orderby,
			'title'      => $atts['title'],
			'input'      => self::is_multiple() ? 'checkbox' : 'radio',
			'style'      => $style,
			'clear_url'  => $this->page_url(),
			'action_url' => strtok( $this->page_url(), '?' ),
			'keep'       => $this->kept_params(),
		);

		ob_start();
		$this->load( $data );
		wp_reset_postdata();
		return ob_get_clean();
	}

	/**
	 * Include the template (themes may override it in filter-plus/templates/).
	 *
	 * @param array $data Template data.
	 * @return void
	 */
	private function load( $data ) {
		include \FilterPlus::locate_template( 'attribute-sidebar/attribute-sidebar.php' );
	}

	/**
	 * Attributes to show, with their terms and what the shopper has picked.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return array
	 */
	private function groups( $atts ) {
		$groups   = array();
		$swatches = $this->slugs( $atts['swatches'] );
		$buttons  = $this->slugs( $atts['buttons'] );

		foreach ( $this->slugs( $atts['attributes'] ) as $slug ) {
			$taxonomy = wc_attribute_taxonomy_name( $slug );
			if ( ! taxonomy_exists( $taxonomy ) ) {
				continue;
			}
			// Unused terms are hidden; WooCommerce applies the attribute's own sort order.
			$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => true ) );
			if ( is_wp_error( $terms ) || ! $terms ) {
				continue;
			}
			$type   = in_array( $slug, $swatches, true ) ? 'swatch' : ( in_array( $slug, $buttons, true ) ? 'button' : 'checkbox' );
			// Only values that exist, so a stale link never empties the page.
			$picked = array_values( array_intersect( $this->picked( $slug ), wp_list_pluck( $terms, 'slug' ) ) );
			if ( ! self::is_multiple() ) {
				$picked = array_slice( $picked, 0, 1 );
			}
			$list   = array();
			foreach ( $terms as $term ) {
				$list[] = array(
					'id'      => $term->term_id,
					'slug'    => $term->slug,
					'name'    => $term->name,
					'checked' => in_array( $term->slug, $picked, true ),
					'color'   => 'swatch' === $type ? $this->color( $term ) : '',
				);
			}
			$groups[ $slug ] = array(
				'taxonomy' => $taxonomy,
				'label'    => wc_attribute_label( $taxonomy ),
				'type'     => $type,
				'terms'    => $list,
				'picked'   => $picked,
			);
		}

		return $groups;
	}

	/**
	 * Comma separated attribute slugs, with or without the pa_ prefix.
	 *
	 * @param string $list List.
	 * @return array
	 */
	private function slugs( $list ) {
		$slugs = array();
		foreach ( explode( ',', (string) $list ) as $slug ) {
			$slug = wc_sanitize_taxonomy_name( preg_replace( '/^pa_/', '', trim( $slug ) ) );
			if ( '' !== $slug ) {
				$slugs[] = $slug;
			}
		}
		return array_unique( $slugs );
	}

	/**
	 * Values picked for one attribute: filter_color=red,blue (links and script)
	 * or fps_color[]=red (plain form submit without JavaScript).
	 *
	 * @param string $slug Attribute slug.
	 * @return array
	 */
	private function picked( $slug ) {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput -- public, read-only filter; every value goes through sanitize_title() below
		$values = array();
		if ( isset( $_GET[ 'filter_' . $slug ] ) && is_string( $_GET[ 'filter_' . $slug ] ) ) {
			$values = explode( ',', wp_unslash( $_GET[ 'filter_' . $slug ] ) );
		}
		if ( isset( $_GET[ 'fps_' . $slug ] ) && is_array( $_GET[ 'fps_' . $slug ] ) ) {
			$values = array_merge( $values, array_filter( wp_unslash( $_GET[ 'fps_' . $slug ] ), 'is_string' ) );
		}
		// phpcs:enable
		return array_values( array_unique( array_filter( array_map( 'sanitize_title', $values ) ) ) );
	}

	/**
	 * Clauses that always apply: catalog visibility and category.
	 *
	 * @param string $category Category slugs; empty uses the category page being viewed.
	 * @return array
	 */
	private function base_tax_query( $category ) {
		$query    = array( 'relation' => 'AND' );
		$term_ids = wc_get_product_visibility_term_ids();
		$hidden   = array_filter(
			array(
				$term_ids['exclude-from-catalog'],
				'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ? $term_ids['outofstock'] : 0,
			)
		);
		if ( $hidden ) {
			$query[] = array(
				'taxonomy' => 'product_visibility',
				'field'    => 'term_taxonomy_id',
				'terms'    => $hidden,
				'operator' => 'NOT IN',
			);
		}

		$slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) $category ) ) );
		if ( ! $slugs && is_product_category() ) {
			$slugs = array( get_queried_object()->slug );
		}
		if ( $slugs ) {
			$query[] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'slug',
				'terms'    => $slugs,
			);
		}

		return $query;
	}

	/**
	 * Base clauses plus the picked attributes.
	 *
	 * @param array  $query  Base clauses.
	 * @param array  $groups Attribute groups.
	 * @param string $skip   Attribute to leave out (its own counts ignore its own picks).
	 * @return array
	 */
	private function tax_query( $query, $groups, $skip = '' ) {
		foreach ( $groups as $slug => $group ) {
			if ( (string) $slug !== (string) $skip && $group['picked'] ) {
				$query[] = array(
					'taxonomy' => $group['taxonomy'],
					'field'    => 'slug',
					'terms'    => $group['picked'],
				);
			}
		}
		return $query;
	}

	/**
	 * Products per term under the given clauses, in one query.
	 *
	 * @param array  $tax_query Clauses.
	 * @param string $taxonomy  Taxonomy to count.
	 * @return array term_id => count
	 */
	private function counts( $tax_query, $taxonomy ) {
		global $wpdb;

		$tax = new \WP_Tax_Query( $tax_query );
		$sql = $tax->get_sql( $wpdb->posts, 'ID' );
		// phpcs:disable WordPress.DB -- $sql comes from WP_Tax_Query, which escapes its own values
		$rows = $wpdb->get_results(
			"SELECT fps_tt.term_id, COUNT( DISTINCT {$wpdb->posts}.ID ) AS total
			FROM {$wpdb->posts}
			INNER JOIN {$wpdb->term_relationships} AS fps_tr ON fps_tr.object_id = {$wpdb->posts}.ID
			INNER JOIN {$wpdb->term_taxonomy} AS fps_tt ON fps_tt.term_taxonomy_id = fps_tr.term_taxonomy_id
			{$sql['join']}
			WHERE {$wpdb->posts}.post_type = 'product' AND {$wpdb->posts}.post_status = 'publish'
			{$sql['where']}
			AND " . $wpdb->prepare( 'fps_tt.taxonomy = %s', $taxonomy ) . '
			GROUP BY fps_tt.term_id'
		);
		// phpcs:enable
		return array_map( 'intval', wp_list_pluck( $rows, 'total', 'term_id' ) );
	}

	/**
	 * Swatch color: a hex code in the term description, else a term name that is
	 * a CSS color. Empty when neither, and the option is shown as a text button.
	 *
	 * @param \WP_Term $term Term.
	 * @return string
	 */
	private function color( $term ) {
		$color = sanitize_hex_color( trim( $term->description ) );
		if ( ! $color ) {
			$name  = strtolower( preg_replace( '/[\s_-]+/', '', $term->name ) );
			$names = 'black white red blue green yellow orange purple pink brown gray grey navy teal olive maroon silver gold beige ivory khaki coral salmon crimson tomato turquoise cyan aqua magenta fuchsia lime indigo violet lavender plum orchid tan chocolate sienna peru wheat linen snow azure mint skyblue royalblue steelblue slategray darkblue darkgreen darkred darkgray lightblue lightgreen lightgray lightpink hotpink deeppink forestgreen seagreen firebrick goldenrod midnightblue';
			$color = in_array( $name, explode( ' ', $names ), true ) ? $name : '';
			$color = 'mint' === $color ? '#98ffcc' : $color;
		}
		$color = (string) apply_filters( 'filterplus_sidebar_swatch_color', $color, $term );
		return preg_match( '/^(#[0-9a-f]{3,8}|[a-z]+)$/i', $color ) ? $color : '';
	}

	/**
	 * Requested sort order, else the store default.
	 *
	 * @return string
	 */
	private function orderby() {
		$requested = isset( $_GET['orderby'] ) && is_string( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only
		return array_key_exists( $requested, self::sort_options() )
			? $requested
			: apply_filters( 'woocommerce_default_catalog_orderby', get_option( 'woocommerce_default_catalog_orderby', 'menu_order' ) );
	}

	/**
	 * Sort options, the same as the WooCommerce shop page.
	 *
	 * @return array
	 */
	public static function sort_options() {
		return apply_filters(
			'woocommerce_catalog_orderby',
			array(
				'menu_order' => __( 'Default sorting', 'filter-plus' ),
				'popularity' => __( 'Sort by popularity', 'filter-plus' ),
				'rating'     => __( 'Sort by average rating', 'filter-plus' ),
				'date'       => __( 'Sort by latest', 'filter-plus' ),
				'price'      => __( 'Sort by price: low to high', 'filter-plus' ),
				'price-desc' => __( 'Sort by price: high to low', 'filter-plus' ),
			)
		);
	}

	/**
	 * Current URL without any filter or page number.
	 *
	 * @return string
	 */
	private function page_url() {
		$drop = array( self::PAGE_VAR );
		foreach ( array_keys( $_GET ) as $key ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- keys only
			if ( preg_match( '/^(filter_|query_type_|fps_)/', (string) $key ) ) {
				$drop[] = $key;
			}
		}
		return remove_query_arg( $drop );
	}

	/**
	 * Unrelated query values the plain form must carry along (e.g. ?page_id=5).
	 *
	 * @return array
	 */
	private function kept_params() {
		$keep = array();
		foreach ( $_GET as $key => $value ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public, read-only
			if ( is_string( $value ) && 'orderby' !== $key && ! preg_match( '/^(filter_|query_type_|fps_)/', (string) $key ) ) {
				$keep[ $key ] = wp_unslash( $value );
			}
		}
		return $keep;
	}

	/**
	 * Link that removes or adds one value.
	 *
	 * @param array  $groups Attribute groups.
	 * @param string $key    Attribute slug.
	 * @param string $slug   Term slug.
	 * @return string
	 */
	private function toggle_url( $groups, $key, $slug ) {
		$args = array();
		foreach ( $groups as $name => $group ) {
			$picked = $group['picked'];
			if ( $name === $key ) {
				$picked = in_array( $slug, $picked, true ) ? array_diff( $picked, array( $slug ) ) : array_merge( self::is_multiple() ? $picked : array(), array( $slug ) );
			}
			if ( $picked ) {
				$args[ 'filter_' . $name ]     = implode( ',', $picked );
				$args[ 'query_type_' . $name ] = 'or';
			}
		}
		return add_query_arg( $args, $this->page_url() );
	}

	/**
	 * Link to a results page that keeps the current filters.
	 *
	 * @return string URL with %#% where the page number goes.
	 */
	public static function pagination_base() {
		return str_replace( '99999', '%#%', add_query_arg( self::PAGE_VAR, '99999' ) );
	}
}
