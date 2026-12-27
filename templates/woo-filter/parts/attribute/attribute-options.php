<?php
/**
 * Attribute filter - checkbox (multi select), radio and dropdown (single select).
 *
 * Shared by every Woo template. The default "Button" layout stays in each
 * template's own filter-layout-attr-grid.php.
 *
 * Available: $filterplus_attributes, $filterplus_attr_layout (2|3|4), $attribute_label, $template.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

$filterplus_attr_inputs = array( '2' => 'checkbox', '3' => 'radio', '4' => 'dropdown' );
$filterplus_attr_input  = $filterplus_attr_inputs[ $filterplus_attr_layout ] ?? 'checkbox';

foreach ( $filterplus_attributes as $filterplus_item ) :
	$filterplus_attr_object = wc_get_attribute( $filterplus_item );
	if ( empty( $filterplus_attr_object ) ) {
		continue;
	}
	$filterplus_attr = \FilterPlus\Utils\Helper::get_attributes( $filterplus_attr_object->slug );
	if ( empty( $filterplus_attr['terms'] ) || is_wp_error( $filterplus_attr['terms'] ) ) {
		continue;
	}
	$filterplus_label = ! empty( $attribute_label ) ? $attribute_label : $filterplus_attr['label'];
	?>
	<div class="sidebar-row fp-attr-wrap fp-attr-<?php echo esc_attr( $filterplus_attr_input ); ?>">
		<?php include \FilterPlus::locate_template( 'parts/filter-param-header.php' ); ?>
		<div class="panel">
			<div class="param-box fp-attr-list" data-attribute="<?php echo esc_attr( $filterplus_attr_object->slug ); ?>">
				<?php if ( 'dropdown' === $filterplus_attr_input ) : ?>
					<select class="fp-attr-select" aria-label="<?php echo esc_attr( $filterplus_label ); ?>">
						<option value=""><?php esc_html_e( 'Any', 'filter-plus' ); ?></option>
						<?php foreach ( $filterplus_attr['terms'] as $filterplus_term ) : ?>
							<option class="fp-attr-item"
								value="<?php echo esc_attr( $filterplus_term->term_id ); ?>"
								data-taxonomy="<?php echo esc_attr( $filterplus_term->taxonomy ); ?>"
								data-term_id="<?php echo esc_attr( $filterplus_term->term_id ); ?>"
								data-slug="<?php echo esc_attr( $filterplus_term->slug ); ?>"
							><?php echo esc_html( $filterplus_term->name ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<?php foreach ( $filterplus_attr['terms'] as $filterplus_term ) : ?>
						<div class="fp-attr-item"
							data-taxonomy="<?php echo esc_attr( $filterplus_term->taxonomy ); ?>"
							data-term_id="<?php echo esc_attr( $filterplus_term->term_id ); ?>"
							data-slug="<?php echo esc_attr( $filterplus_term->slug ); ?>"
						>
							<label>
								<input type="<?php echo esc_attr( $filterplus_attr_input ); ?>"
									class="fp-attr-input"
									name="<?php echo esc_attr( 'fp_attr_' . $filterplus_term->taxonomy ); ?>"
									value="<?php echo esc_attr( $filterplus_term->term_id ); ?>"
								/>
								<span class="fp-attr-name"><?php echo esc_html( $filterplus_term->name ); ?></span>
							</label>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
			<span class="fp-attr-reset reset d-none reset-<?php echo esc_attr( $template ); ?>"><?php esc_html_e( 'Reset', 'filter-plus' ); ?></span>
		</div>
	</div>
<?php endforeach; ?>
