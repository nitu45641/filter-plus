<?php

namespace FilterPlus\Core;

use FilterPlus\Utils\Singleton;
use FilterPlus\Core\Widgets\Elementor\Manifest as Elementor_Manifest;
/**
 * Base Class
 *
 * @since 1.0.0
 */
class Core {

    use Singleton;

    /**
     * Initialize all modules.
     *
     * @since 1.0.0
     *
     * @return void
     */
    public function init() {
      // Filter Set CPT (saved shortcode presets) - needed on every request, not admin-only.
      add_action( 'init', array( '\FilterPlus\Core\Admin\FilterSets\Helper', 'register_post_type' ) );
      // Remember which option each old list position meant, before any option is added or deleted.
      add_action( 'init', array( '\FilterPlus\Core\Admin\FilterOptions\Helper', 'legacy_option_ids' ) );

      if ( is_admin() ) {

        \FilterPlus\Core\Lib\Banner::instance()->init();
        // Load admin menus
        \FilterPlus\Core\Admin\Menus::instance()->init();
        // Import / export Filter Options and Filter Sets (JSON)
        \FilterPlus\Core\Admin\ImportExport::instance()->init();
        // Ajax submit
        if ( defined( 'DOING_AJAX' ) && DOING_AJAX ) {
          \FilterPlus\Core\Admin\Settings\Action::instance()->init();
          \FilterPlus\Core\Admin\FilterSets\Action::instance()->init();
        }
      }

      \FilterPlus\Core\Frontend\Shortcodes::instance()->init();
      // Attribute sidebar with multi-select filters: [filter_plus_sidebar]
      \FilterPlus\Core\Frontend\AttributeSidebar::instance()->init();

      // Filter Set live preview: renders the real shortcode on a bare front-end page for the admin iframe.
      \FilterPlus\Core\Admin\FilterSets\Preview::instance()->init();

      // Product archive layout: replace the default WooCommerce shop/category/tag archive with the filter template (Pro only).
      add_filter( 'template_include', array( $this, 'product_archive_template' ), 98 );

      // Category layout: replace WooCommerce category archive with the filter template (Pro only).
      add_filter( 'template_include', array( $this, 'category_page_template' ), 99 );

      //register gutenberg blocks.
      if ( file_exists( \FilterPlus::plugin_dir() . 'core/widgets/gutenburg-block/init.php' ) ) {
      	include_once \FilterPlus::plugin_dir() . 'core/widgets/gutenburg-block/init.php';
      }
      // Discountify Compatibility Added
      \FilterPlus\Core\Compatibility\Hooks::instance()->init();

      // load elementor
      add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'element_js' ) );
      add_action( 'elementor/editor/after_enqueue_styles', array( $this, 'elementor_editor_styles' ) );
      Elementor_Manifest::instance()->init();
    }

    /**
     * Override the default WooCommerce product archive (shop, category, tag) with the filter template.
     */
    public function product_archive_template( $template ) {
        if ( ! function_exists( 'is_shop' ) || ! ( is_shop() || is_product_category() || is_product_tag() ) ) {
            return $template;
        }
        if ( ! class_exists( 'FilterPlusPro' ) ) {
            return $template;
        }
        $settings = \FilterPlus\Utils\Helper::get_settings();
        if ( empty( $settings['show_layout_on_product_archive'] ) || $settings['show_layout_on_product_archive'] !== 'yes' ) {
            return $template;
        }
        $custom = \FilterPlus::plugin_dir() . 'templates/woo-filter/archive-layout.php';
        return file_exists( $custom ) ? $custom : $template;
    }

    /**
     * Override the WooCommerce category archive template with the filter template.
     */
    public function category_page_template( $template ) {
        if ( ! function_exists( 'is_product_category' ) || ! is_product_category() ) {
            return $template;
        }
        if ( ! class_exists( 'FilterPlusPro' ) ) {
            return $template;
        }
        $settings = get_option( 'filter_plus_category_settings', array() );
        if ( empty( $settings['enable_category_layout'] ) || $settings['enable_category_layout'] !== 'yes' ) {
            return $template;
        }
        // Only override for categories explicitly configured in the filter.
        if ( empty( $settings['categories'] ) ) {
            return $template;
        }
        $term         = get_queried_object();
        $term_id      = isset( $term->term_id ) ? (int) $term->term_id : 0;
        $allowed_cats = array_map( 'intval', explode( ',', $settings['categories'] ) );
        if ( ! in_array( $term_id, $allowed_cats, true ) ) {
            return $template;
        }
        $custom = \FilterPlus::plugin_dir() . 'templates/woo-filter/category-layout.php';
        return file_exists( $custom ) ? $custom : $template;
    }

    public function element_js() {

    }

    /**
     * Style the Woo filter subgroup labels in Elementor's editor panel.
     */
    public function elementor_editor_styles() {
        wp_register_style( 'filter-plus-elementor-editor', false, array(), \FilterPlus::get_version() );
        wp_enqueue_style( 'filter-plus-elementor-editor' );
        wp_add_inline_style(
            'filter-plus-elementor-editor',
            '.elementor-control.filterplus-style-group-heading .elementor-control-title{' .
            'font-size:15px;font-weight:700;color:#e3106e;}'
        );
    }

    /**
	 * Enqueue Elementor Assets
	 *
	 * @return void
	 */
	public function elementor_js() {
		wp_enqueue_script( 'etn-elementor-inputs', \FilterPlus::assets_url() . 'js/elementor.js', array( 'elementor-frontend' ), \Wpeventin::version(), true );
	}

}

