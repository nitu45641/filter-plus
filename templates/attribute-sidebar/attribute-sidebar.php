<?php
/**
 * Attribute sidebar template for [filter_plus_sidebar].
 *
 * Override: copy to yourtheme/filter-plus/templates/attribute-sidebar/attribute-sidebar.php
 *
 * @var array $data See \FilterPlus\Core\Frontend\AttributeSidebar::render().
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- template file included in method scope

use FilterPlus\Core\Frontend\AttributeSidebar;

defined( 'ABSPATH' ) || exit;

$total  = (int) $data['products']->found_posts;
$active = 0;
foreach ( $data['groups'] as $group ) {
	$active += count( $group['picked'] );
}
?>
<div class="fps woocommerce alignwide" id="fps" style="<?php echo esc_attr( $data['style'] ); ?>">
	<form class="fps-side" id="fps-form" method="get" action="<?php echo esc_url( $data['action_url'] ); ?>" aria-label="<?php echo esc_attr( $data['title'] ? $data['title'] : __( 'Filters', 'filter-plus' ) ); ?>">
		<?php foreach ( $data['keep'] as $name => $value ) : ?>
			<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>">
		<?php endforeach; ?>
		<?php if ( $data['title'] ) : ?>
			<h2 class="fps-title"><?php echo esc_html( $data['title'] ); ?></h2>
		<?php endif; ?>

		<?php foreach ( $data['groups'] as $slug => $group ) : ?>
			<fieldset class="fps-group fps-<?php echo esc_attr( $group['type'] ); ?>">
				<legend><?php echo esc_html( $group['label'] ); ?></legend>
				<div class="fps-options">
					<?php
					foreach ( $group['terms'] as $term ) :
						/* translators: 1: option name, 2: number of products */
						$hint = sprintf( _n( '%1$s, %2$d product', '%1$s, %2$d products', $term['count'], 'filter-plus' ), $term['name'], $term['count'] );
						?>
						<label class="<?php echo $term['color'] ? 'has-color' : ''; ?>" title="<?php echo esc_attr( $term['name'] ); ?>">
							<input type="<?php echo esc_attr( $data['input'] ); ?>" id="<?php echo esc_attr( 'fps-' . $slug . '-' . $term['id'] ); ?>"
								name="<?php echo esc_attr( 'fps_' . $slug ); ?>[]" value="<?php echo esc_attr( $term['slug'] ); ?>"
								data-attribute="<?php echo esc_attr( $slug ); ?>" aria-label="<?php echo esc_attr( $hint ); ?>"
								<?php checked( $term['checked'] ); ?> <?php disabled( ! $term['count'] && ! $term['checked'] ); ?>>
							<?php if ( $term['color'] ) : ?>
								<i style="<?php echo esc_attr( 'background-color:' . $term['color'] ); ?>"></i>
							<?php endif; ?>
							<span><?php echo esc_html( $term['name'] ); ?></span>
							<?php if ( 'checkbox' === $group['type'] ) : ?>
								<small><?php echo esc_html( number_format_i18n( $term['count'] ) ); ?></small>
							<?php endif; ?>
						</label>
					<?php endforeach; ?>
				</div>
			</fieldset>
		<?php endforeach; ?>
		<button type="submit" class="fps-apply button"><?php esc_html_e( 'Apply filters', 'filter-plus' ); ?></button>
	</form>

	<div class="fps-main">
		<div class="fps-bar">
			<button type="button" class="fps-toggle" aria-expanded="false" aria-controls="fps-form">
				<?php esc_html_e( 'Filter', 'filter-plus' ); ?>
				<?php if ( $active ) : ?>
					<b><?php echo esc_html( number_format_i18n( $active ) ); ?></b>
				<?php endif; ?>
			</button>
			<strong class="fps-total" role="status">
				<?php
				/* translators: %s: number of products */
				echo esc_html( sprintf( _n( '%s product', '%s products', $total, 'filter-plus' ), number_format_i18n( $total ) ) );
				?>
			</strong>
			<select name="orderby" form="fps-form" class="fps-sort" id="fps-sort" aria-label="<?php esc_attr_e( 'Sort products', 'filter-plus' ); ?>">
				<?php foreach ( AttributeSidebar::sort_options() as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $data['orderby'], $value ); ?>><?php echo esc_html( $label ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<?php if ( $active ) : ?>
			<div class="fps-chips">
				<?php
				foreach ( $data['groups'] as $group ) :
					foreach ( $group['terms'] as $term ) :
						if ( ! $term['checked'] ) {
							continue;
						}
						/* translators: %s: option name */
						$remove = sprintf( __( 'Remove %s', 'filter-plus' ), $term['name'] );
						?>
						<a href="<?php echo esc_url( $term['url'] ); ?>" class="fps-chip" data-fps-link rel="nofollow" aria-label="<?php echo esc_attr( $remove ); ?>"><?php echo esc_html( $term['name'] ); ?> <span aria-hidden="true">&times;</span></a>
						<?php
					endforeach;
				endforeach;
				?>
				<a href="<?php echo esc_url( $data['clear_url'] ); ?>" class="fps-clear" data-fps-link><?php esc_html_e( 'Clear all', 'filter-plus' ); ?></a>
			</div>
		<?php endif; ?>

		<?php
		if ( $data['products']->have_posts() ) {
			wc_setup_loop( array( 'columns' => $data['columns'], 'name' => 'filter_plus_sidebar' ) );
			woocommerce_product_loop_start();
			while ( $data['products']->have_posts() ) {
				$data['products']->the_post();
				do_action( 'woocommerce_shop_loop' );
				wc_get_template_part( 'content', 'product' );
			}
			woocommerce_product_loop_end();
			wc_reset_loop();
		} else {
			?>
			<p class="fps-empty"><?php esc_html_e( 'No products match. Remove a filter to see more.', 'filter-plus' ); ?></p>
			<?php
		}

		$pages = paginate_links(
			array(
				'base'      => AttributeSidebar::pagination_base(),
				'format'    => '',
				'add_args'  => false,
				'current'   => $data['paged'],
				'total'     => $data['products']->max_num_pages,
				'prev_text' => esc_html__( 'Previous', 'filter-plus' ),
				'next_text' => esc_html__( 'Next', 'filter-plus' ),
			)
		);
		if ( $pages ) {
			?>
			<nav class="fps-pages" aria-label="<?php esc_attr_e( 'Product pages', 'filter-plus' ); ?>"><?php echo wp_kses_post( $pages ); ?></nav>
			<?php
		}
		?>
	</div>
</div>
