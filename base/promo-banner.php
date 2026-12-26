<?php

namespace FilterPlus\Base;

defined( 'ABSPATH' ) || exit;

use FilterPlus\Utils\Singleton;

/**
 * SocialHub promo banner on Filter Plus admin pages. Dismissible for DISMISS_DAYS days.
 */
class PromoBanner {

	use Singleton;

	const SHAREHUB_META_KEY = 'filterplus_sharehub_banner_dismissed';
	const DISMISS_DAYS      = 7;
	const SHAREHUB_URL      = 'https://wpbens.com/plugins/socialhub/';
	const SHAREHUB_FILE     = 'sharehub/sharehub.php';

	/**
	 * Initialize
	 */
	public function init() {
		add_action( 'admin_notices', array( $this, 'render' ) );
		add_action( 'wp_ajax_filterplus_dismiss_discount_banner', array( $this, 'dismiss' ) );
	}

	/**
	 * Is current screen a Filter Plus admin page
	 */
	private function is_filterplus_page() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

		return 0 === strpos( $page, 'filter_plus' )
			|| 0 === strpos( $page, 'filter-plus' )
			|| in_array( $page, array( 'filter-options', 'filter-sets' ), true );
	}

	/**
	 * Was a banner dismissed within the last DISMISS_DAYS days.
	 *
	 * @param string $meta_key User meta key.
	 */
	private function is_dismissed( $meta_key ) {
		$dismissed = (int) get_user_meta( get_current_user_id(), $meta_key, true );

		return $dismissed && ( time() - $dismissed ) <= ( self::DISMISS_DAYS * DAY_IN_SECONDS );
	}

	/**
	 * Base checks shared by every banner.
	 */
	private function can_show() {
		return current_user_can( 'manage_options' ) && $this->is_filterplus_page();
	}

	/**
	 * ShareHub banner: shown until the user dismisses it.
	 */
	private function show_sharehub() {
		return ! $this->is_dismissed( self::SHAREHUB_META_KEY );
	}

	/**
	 * ShareHub call to action: open it when running, activate it when installed,
	 * otherwise the product page.
	 */
	private function sharehub_cta() {
		if ( defined( 'SHAREHUB_VERSION' ) ) {
			return array(
				'url'    => admin_url( 'admin.php?page=sharehub' ),
				'label'  => __( 'Open SocialHub', 'filter-plus' ),
				'target' => '_self',
			);
		}

		if ( file_exists( WP_PLUGIN_DIR . '/' . self::SHAREHUB_FILE ) && current_user_can( 'activate_plugins' ) ) {
			return array(
				'url'    => wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( self::SHAREHUB_FILE ) ), 'activate-plugin_' . self::SHAREHUB_FILE ),
				'label'  => __( 'Activate SocialHub', 'filter-plus' ),
				'target' => '_self',
			);
		}

		return array(
			'url'    => self::SHAREHUB_URL,
			'label'  => __( 'Get SocialHub', 'filter-plus' ),
			'target' => '_blank',
		);
	}

	/**
	 * Render banner
	 */
	public function render() {
		if ( ! $this->can_show() || ! $this->show_sharehub() ) {
			return;
		}

		$cta   = $this->sharehub_cta();
		$nonce = wp_create_nonce( 'filterplus_dismiss_discount_banner' );
		?>
		<div class="filterplus-promo filterplus-promo--sharehub" data-banner="sharehub" data-nonce="<?php echo esc_attr( $nonce ); ?>">
			<img class="filterplus-promo__logo" src="<?php echo esc_url( \FilterPlus::assets_url() . 'images/sharehub-logo.svg' ); ?>" width="44" height="44" alt="" />
			<div class="filterplus-promo__content">
				<strong><?php echo esc_html__( 'SocialHub — Auto Post to Social Media', 'filter-plus' ); ?> <em class="filterplus-promo__tag"><?php echo esc_html__( 'New', 'filter-plus' ); ?></em></strong>
				<span><?php echo esc_html__( 'Automatically share WordPress posts and WooCommerce products to Bluesky, Mastodon and Telegram, straight from your site. No third-party account needed.', 'filter-plus' ); ?></span>
			</div>
			<a class="filterplus-promo__btn" href="<?php echo esc_url( $cta['url'] ); ?>" target="<?php echo esc_attr( $cta['target'] ); ?>"<?php echo '_blank' === $cta['target'] ? ' rel="noopener noreferrer"' : ''; ?>>
				<?php echo esc_html( $cta['label'] ); ?>
			</a>
			<button type="button" class="filterplus-promo__close" aria-label="<?php esc_attr_e( 'Dismiss', 'filter-plus' ); ?>">&times;</button>
		</div>
		<style>
			.filterplus-promo{position:relative;display:flex;align-items:center;gap:16px;margin:0;padding:16px 44px 16px 20px;background:linear-gradient(120deg,#0284c7 0%,#2563eb 55%,#4f46e5 100%);box-shadow:0 6px 20px rgba(37,99,235,.25);color:rgba(255,255,255,.88)}
			.filterplus-promo__logo{flex-shrink:0;width:44px;height:44px;border-radius:12px;box-shadow:0 0 0 2px rgba(255,255,255,.6),0 4px 12px rgba(0,0,0,.2)}
			.filterplus-promo__content{flex:1;min-width:0;display:flex;flex-direction:column;gap:4px;font-size:13px;line-height:1.5}
			.filterplus-promo__content strong{font-size:16px;line-height:1.3;color:#fff}
			.filterplus-promo__tag{margin-left:6px;padding:2px 8px;border-radius:999px;background:#facc15;color:#1e1b4b;font-size:11px;font-style:normal;font-weight:800;vertical-align:middle}
			.filterplus-promo__btn{flex-shrink:0;background:#fff;color:#1d4ed8;text-decoration:none;font-weight:700;font-size:13px;padding:10px 20px;border-radius:6px;white-space:nowrap;transition:transform .15s,box-shadow .15s}
			.filterplus-promo__btn:hover{color:#1e40af;transform:translateY(-1px);box-shadow:0 6px 14px rgba(0,0,0,.2)}
			.filterplus-promo__btn:focus-visible,.filterplus-promo__close:focus-visible{outline:2px solid #fff;outline-offset:2px;box-shadow:none}
			.filterplus-promo__close{position:absolute;top:8px;right:10px;width:26px;height:26px;padding:0;border:0;border-radius:50%;background:transparent;color:#fff;font-size:20px;line-height:1;cursor:pointer;opacity:.75}
			.filterplus-promo__close:hover{opacity:1}
			@media (max-width:782px){.filterplus-promo{flex-wrap:wrap}}
		</style>
		<script>
			jQuery(function($){
				$(document).on('click', '.filterplus-promo__close', function(){
					var $b = $(this).closest('.filterplus-promo');
					$.post(ajaxurl, { action: 'filterplus_dismiss_discount_banner', nonce: $b.data('nonce'), banner: $b.data('banner') });
					$b.fadeOut(200, function(){ $b.remove(); });
				});
			});
		</script>
		<?php
	}

	/**
	 * AJAX dismiss
	 */
	public function dismiss() {
		check_ajax_referer( 'filterplus_dismiss_discount_banner', 'nonce' );

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error();
		}

		update_user_meta( get_current_user_id(), self::SHAREHUB_META_KEY, time() );
		wp_send_json_success();
	}
}
