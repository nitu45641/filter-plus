<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<header class="menu">
	<a href="<?php echo esc_url( 'https://wpbens.com/filter-plus/' ); ?>" target="_blank">
		<div class="logo">
			<img src = "<?php echo esc_url( FilterPlus::assets_url() . 'images/filter-plus-logo.svg' ); ?>"
				alt="filter-plus-logo" 
                width="45px"
			/>
			<span class='version'><?php echo esc_html( 'v ' . FilterPlus::get_version() ); ?></span>
		</div>
	</a>
	<?php
		$filterplus_menus = array(
			array(
				'name' => esc_html__('Filter Options','filter-plus'),
				'url' => admin_url() . 'admin.php?page=filter-options',
				'slug' => 'filter-options',
				'target' => '_self',
			),
			array(
				'name' => esc_html__('Filter Sets','filter-plus'),
				'url' => admin_url() . 'admin.php?page=filter-sets',
				'slug' => 'filter-sets',
				'target' => '_self',
			),
			array(
				'name' => esc_html__('Settings','filter-plus' ),
				'url' => admin_url() . 'admin.php?page=filter-plus-settings',
				'slug' => 'filter-plus-settings',
				'target' => '_self',
			),
			array(
				'name' => esc_html__( 'Resources', 'filter-plus' ),
				'children' => array(
					array(
						'name' => esc_html__( 'Documentation', 'filter-plus' ),
						'desc' => esc_html__( 'Setup guides and how-tos', 'filter-plus' ),
						'icon' => 'dashicons-book-alt',
						'url' => 'https://wpbens.com/docs/filter-plus/',
					),
					array(
						'name' => esc_html__( 'Support', 'filter-plus' ),
						'desc' => esc_html__( 'Get help from our team', 'filter-plus' ),
						'icon' => 'dashicons-sos',
						'url' => 'https://wpbens.com/support/',
					),
				),
			),
		);

		if ( ! class_exists( 'FilterPlusPro' ) ) {
			$filterplus_menus[] = array(
				'name' => esc_html__( 'Upgrade to Pro','filter-plus' ),
				'url' => 'https://wpbens.com/filter-plus/',
				'target' => '_blank',
				'class' => 'upgrade_pro',
			);
		}
		?>
	<div class="navigation">
		<?php
			$filterplus_filter_menus = array( 'filter-sets', 'filter-plus-settings' );
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Menu highlighting doesn't require nonce verification
			$filterplus_current_page = ! empty( $_GET['page'] ) ? sanitize_text_field( wp_unslash( $_GET['page'] ) ) : '';
		foreach ( $filterplus_menus as $filterplus_key => $filterplus_value ) {
			if ( ! empty( $filterplus_value['children'] ) ) {
				?>
				<li class="has-submenu">
					<button type="button" class="submenu-toggle" aria-haspopup="true">
						<?php echo esc_html( $filterplus_value['name'] ); ?>
						<span class="submenu-arrow" aria-hidden="true"></span>
					</button>
					<ul class="submenu">
						<?php foreach ( $filterplus_value['children'] as $filterplus_child ) { ?>
							<li>
								<a href="<?php echo esc_url( $filterplus_child['url'] ); ?>" target="_blank" rel="noopener">
									<span class="submenu-icon dashicons <?php echo esc_attr( $filterplus_child['icon'] ); ?>" aria-hidden="true"></span>
									<span class="submenu-text">
										<span class="submenu-title"><?php echo esc_html( $filterplus_child['name'] ); ?></span>
										<span class="submenu-desc"><?php echo esc_html( $filterplus_child['desc'] ); ?></span>
									</span>
								</a>
							</li>
						<?php } ?>
					</ul>
				</li>
				<?php
				continue;
			}
			$filterplus_active = ( ! empty( $filterplus_value['slug'] ) && $filterplus_value['slug'] == $filterplus_current_page ) ? 'active' : '';
			$filterplus_class = ! empty( $filterplus_value['class'] ) ? $filterplus_value['class'] : '';
			?>
				<li>
					<a class="<?php echo esc_attr( $filterplus_class ) . ' ' . esc_attr( $filterplus_active ); ?>" href="<?php echo esc_url( $filterplus_value['url'] ); ?>"
					 target="<?php echo esc_attr( $filterplus_value['target'] ); ?>">
						<?php echo esc_html($filterplus_value['name']);?>
					</a>
				</li>
				<?php
		}
		?>
	</div>
</header>