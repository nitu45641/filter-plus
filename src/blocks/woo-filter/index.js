import { registerBlockType } from '@wordpress/blocks';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl, ToggleControl, CheckboxControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';
import Select2Control from "../../components/Select2Control";
import SortableOrderControl from "../../components/SortableOrderControl";

registerBlockType('filter-plus/woo-filter', {
    title: __('Woo Product Filter', 'filter-plus'),
    icon: 'filter',
    category: 'filter-plus-blocks',
    attributes: {
        template: {
            type: 'string',
            default: '1'
        },
        title: {
            type: 'string',
            default: __('Filters', 'filter-plus')
        },
        no_of_items: {
            type: 'number',
            default: 9
        },
        filter_position: {
            type: 'string',
            default: 'left'
        },
        pagination_style: {
            type: 'string',
            default: 'numbers'
        },
        category_template: {
            type: 'string',
            default: '1'
        },
        category_label: {
            type: 'string',
            default: ''
        },
        category_orderby: {
            type: 'string',
            default: ''
        },
        filter_order: {
            type: 'array',
            default: []
        },
        grid_columns_desktop: {
            type: 'string',
            default: ''
        },
        grid_columns_tablet: {
            type: 'string',
            default: ''
        },
        grid_columns_mobile: {
            type: 'string',
            default: ''
        },
        categories: {
            type: 'array',
            default: []
        },
        exclude_categories: {
            type: 'array',
            default: []
        },
        hide_empty_cat: {
            type: 'boolean',
            default: true
        },
        sub_categories: {
            type: 'boolean',
            default: true
        },
        wrap_sub_categories: {
            type: 'boolean',
            default: true
        },
        product_count: {
            type: 'boolean',
            default: true
        },
        colors: {
            type: 'boolean',
            default: true
        },
        color_template: {
            type: 'string',
            default: '1'
        },
        color_label: {
            type: 'string',
            default: ''
        },
        size: {
            type: 'boolean',
            default: true
        },
        size_label: {
            type: 'string',
            default: ''
        },
        show_tags: {
            type: 'boolean',
            default: true
        },
        tag_label: {
            type: 'string',
            default: ''
        },
        tags: {
            type: 'array',
            default: []
        },
        show_brands: {
            type: 'boolean',
            default: false
        },
        brand_template: {
            type: 'string',
            default: '1'
        },
        brand_label: {
            type: 'string',
            default: ''
        },
        brands: {
            type: 'array',
            default: []
        },
        brand_orderby: {
            type: 'string',
            default: ''
        },
        hide_empty_brand: {
            type: 'boolean',
            default: true
        },
        brand_count: {
            type: 'boolean',
            default: true
        },
        show_attributes: {
            type: 'boolean',
            default: true
        },
        attribute_label: {
            type: 'string',
            default: ''
        },
        attribute_template: {
            type: 'string',
            default: '1'
        },
        attributes: {
            type: 'array',
            default: []
        },
        show_price_range: {
            type: 'boolean',
            default: true
        },
        price_range_label: {
            type: 'string',
            default: ''
        },
        price_range_template: {
            type: 'string',
            default: '1'
        },
        min_price_range: {
            type: 'string',
            default: ''
        },
        max_price_range: {
            type: 'string',
            default: ''
        },
        show_reviews: {
            type: 'boolean',
            default: true
        },
        review_template: {
            type: 'string',
            default: '1'
        },
        review_label: {
            type: 'string',
            default: ''
        },
        stock: {
            type: 'boolean',
            default: true
        },
        stock_label: {
            type: 'string',
            default: ''
        },
        stock_template: {
            type: 'string',
            default: '1'
        },
        on_sale: {
            type: 'boolean',
            default: true
        },
        on_sale_label: {
            type: 'string',
            default: ''
        },
        on_sale_template: {
            type: 'string',
            default: '1'
        },
        hide_prod_title: {
            type: 'boolean',
            default: true
        },
        hide_prod_desc: {
            type: 'boolean',
            default: true
        },
        hide_prod_price: {
            type: 'boolean',
            default: true
        },
        hide_prod_add_cart: {
            type: 'boolean',
            default: true
        },
        add_to_cart_text: {
            type: 'string',
            default: ''
        },
        product_image_size: {
            type: 'string',
            default: 'woocommerce_thumbnail'
        },
        image_width: {
            type: 'number',
            default: 0
        },
        image_height: {
            type: 'number',
            default: 0
        },
        rollover_image: {
            type: 'boolean',
            default: false
        },
        rollover_image_number: {
            type: 'number',
            default: 1
        },
        rollover_effect: {
            type: 'string',
            default: 'fade'
        },
        gallery_slider: {
            type: 'boolean',
            default: false
        },
        wishlist: {
            type: 'boolean',
            default: false
        },
        show_product_attributes: {
            type: 'boolean',
            default: false
        },
        product_attributes: {
            type: 'array',
            default: []
        },
        hide_prod_rating: {
            type: 'boolean',
            default: true
        },
        sorting: {
            type: 'boolean',
            default: true
        },
        product_categories: {
            type: 'boolean',
            default: true
        },
        product_tags: {
            type: 'boolean',
            default: true
        },
        show_sale_badge: {
            type: 'boolean',
            default: true
        },
        masonry_style: {
            type: 'boolean',
            default: false
        },
        apply_button_mode: {
            type: 'boolean',
            default: false
        },
        apply_button_label: {
            type: 'string',
            default: ''
        },
        reset_button_label: {
            type: 'string',
            default: ''
        }
    },

    edit({ attributes, setAttributes }) {
        const blockProps = useBlockProps();

        const isPro = () => {
            return window.filterPlus?.is_pro_active == 1 ? __('(Pro)', 'filter-plus') : '';
        };

        const isDisabled = () => {
            return window.filterPlus?.is_pro_active == 0 ? false : true;
        };

        const getTemplateOptions = () => {
            const disabled = isDisabled();
            let options = [
                { value: '1', label: __('Template-1', 'filter-plus') }
            ];
            for (let i = 2; i <= 9; i++) {
                options.push({
                    value: i.toString(),
                    label: __('Template-' + i, 'filter-plus') + ' ' + isPro(),
                    disabled
                });
            }
            return options;
        };

        const getCategoryTemplateOptions = () => {
            const pro   = isPro();
            const disabled = isDisabled();
            return [
                { value: '1', label: __('List', 'filter-plus') },
                { value: '2', label: __('Checkbox', 'filter-plus') + (pro ? ' ' + pro : ''), disabled },
                { value: '3', label: __('Dropdown', 'filter-plus') + (pro ? ' ' + pro : ''), disabled },
                { value: '4', label: __('Radio', 'filter-plus')    + (pro ? ' ' + pro : ''), disabled },
                { value: '5', label: __('Image', 'filter-plus')    + (pro ? ' ' + pro : ''), disabled },
                { value: '6', label: __('Text', 'filter-plus')     + (pro ? ' ' + pro : ''), disabled },
            ];
        };

        return (
            <>
                <InspectorControls>
                    <PanelBody title={__('Filter Options', 'filter-plus')}>
                        <ToggleControl
                            label={__('Masonry Style', 'filter-plus')}
                            checked={attributes.masonry_style}
                            onChange={(value) => setAttributes({ masonry_style: value })}
                        />

                        <ToggleControl
                            label={__('Apply Button Mode', 'filter-plus')}
                            checked={attributes.apply_button_mode}
                            onChange={(value) => setAttributes({ apply_button_mode: value })}
                        />

                        {attributes.apply_button_mode && (
                            <>
                                <TextControl
                                    label={__('Apply Button Label', 'filter-plus')}
                                    value={attributes.apply_button_label}
                                    onChange={(value) => setAttributes({ apply_button_label: value })}
                                    placeholder={__('Apply', 'filter-plus')}
                                />

                                <TextControl
                                    label={__('Reset Button Label', 'filter-plus')}
                                    value={attributes.reset_button_label}
                                    onChange={(value) => setAttributes({ reset_button_label: value })}
                                    placeholder={__('Reset', 'filter-plus')}
                                />
                            </>
                        )}

                        <SelectControl
                            label={__('Select Template', 'filter-plus')}
                            value={attributes.template}
                            options={getTemplateOptions()}
                            onChange={(value) => setAttributes({ template: value })}
                        />

                        <TextControl
                            label={__('Title', 'filter-plus')}
                            value={attributes.title}
                            onChange={(value) => setAttributes({ title: value })}
                            placeholder={__('Place Title', 'filter-plus')}
                        />

                        <TextControl
                            label={__('No of Items Per Page', 'filter-plus')}
                            type="number"
                            value={attributes.no_of_items}
                            onChange={(value) => setAttributes({ no_of_items: parseInt(value) })}
                            placeholder={__('Place No of Items Per Page', 'filter-plus')}
                        />

                        <SelectControl
                            label={__('Filter Position', 'filter-plus')}
                            value={attributes.filter_position}
                            options={[
                                { value: 'left', label: __('Left', 'filter-plus') },
                                { value: 'right', label: __('Right', 'filter-plus') },
                                { value: 'top', label: __('Top', 'filter-plus') }
                            ]}
                            onChange={(value) => setAttributes({ filter_position: value })}
                        />

                        <SelectControl
                            label={__('Pagination Style', 'filter-plus')}
                            value={attributes.pagination_style}
                            options={[
                                { value: 'numbers', label: __('Numbers', 'filter-plus') },
                                { value: 'load_more', label: __('Load More', 'filter-plus') },
                                { value: 'infinite', label: __('Infinite Scroll', 'filter-plus') }
                            ]}
                            onChange={(value) => setAttributes({ pagination_style: value })}
                        />

                        <SortableOrderControl
                            label={__('Filter Order', 'filter-plus') + (isDisabled() ? ' (Pro)' : '')}
                            value={attributes.filter_order}
                            options={[
                                { value: 'search', label: __('Search', 'filter-plus') },
                                { value: 'category', label: __('Categories', 'filter-plus') },
                                { value: 'brand', label: __('Brands', 'filter-plus') },
                                { value: 'color', label: __('Colors', 'filter-plus') },
                                { value: 'size', label: __('Size', 'filter-plus') },
                                { value: 'tags', label: __('Tags', 'filter-plus') },
                                { value: 'attributes', label: __('Attributes', 'filter-plus') },
                                { value: 'price', label: __('Price', 'filter-plus') },
                                { value: 'reviews', label: __('Reviews', 'filter-plus') },
                                { value: 'stock', label: __('Stock', 'filter-plus') },
                                { value: 'on_sale', label: __('On Sale', 'filter-plus') }
                            ]}
                            onChange={(value) => setAttributes({ filter_order: value })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to reorder filter sections.', 'filter-plus') : __('Drag rows (or use the arrows) to set the order of the sidebar filters.', 'filter-plus')}
                        />

                        <SelectControl
                            label={__('Select Category Filter Template', 'filter-plus')}
                            value={attributes.category_template}
                            options={getCategoryTemplateOptions()}
                            onChange={(value) => setAttributes({ category_template: value })}
                        />

                        <TextControl
                            label={__('Category Label', 'filter-plus')}
                            value={attributes.category_label}
                            onChange={(value) => setAttributes({ category_label: value })}
                            placeholder={__('Place Category Label Here', 'filter-plus')}
                        />

                        <div style={{ marginBottom: '16px' }}>
                            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' }}>
                                <label style={{ fontWeight: '500', margin: 0 }}>
                                    {__('Include Categories', 'filter-plus')}
                                </label>
                                {attributes.categories.length > 0 && (
                                    <button
                                        type="button"
                                        className="button button-small"
                                        onClick={() => setAttributes({ categories: [] })}
                                        style={{ fontSize: '11px', padding: '2px 8px', height: 'auto' }}
                                    >
                                        {__('Clear All', 'filter-plus')}
                                    </button>
                                )}
                            </div>
                            <div style={{ maxHeight: '200px', overflowY: 'auto', border: '1px solid #ddd', padding: '8px', borderRadius: '4px', backgroundColor: '#fff' }}>
                                {(window.filterPlus?.woo_categories || []).map((cat) => {
                                    const catValue = String(cat.value);
                                    const normalizedCategories = attributes.categories.map(c => String(c));
                                    const isChecked = normalizedCategories.includes(catValue);

                                    return (
                                        <CheckboxControl
                                            key={cat.value}
                                            label={cat.label}
                                            checked={isChecked}
                                            onChange={(checked) => {
                                                let normalizedCurrent = attributes.categories.map(c => String(c));
                                                let newCategories;

                                                if (checked) {
                                                    if (!normalizedCurrent.includes(catValue)) {
                                                        newCategories = [...normalizedCurrent, catValue];
                                                    } else {
                                                        newCategories = normalizedCurrent;
                                                    }
                                                } else {
                                                    newCategories = normalizedCurrent.filter(c => c !== catValue);
                                                }
                                                setAttributes({ categories: newCategories });
                                            }}
                                        />
                                    );
                                })}
                            </div>
                            {attributes.categories.length > 0 && (
                                <div style={{ marginTop: '8px', fontSize: '12px', color: '#666' }}>
                                    Selected: {attributes.categories.length} categor{attributes.categories.length === 1 ? 'y' : 'ies'}
                                </div>
                            )}
                        </div>

                        <SelectControl
                            label={__('Category Sort By', 'filter-plus') + (isDisabled() ? ' (Pro)' : '')}
                            value={attributes.category_orderby}
                            options={[
                                { value: '', label: __('Default', 'filter-plus') },
                                { value: 'name', label: __('A-Z (Name)', 'filter-plus') },
                                { value: 'name-desc', label: __('Z-A (Name)', 'filter-plus') },
                                { value: 'count', label: __('Product Count', 'filter-plus') }
                            ]}
                            onChange={(value) => setAttributes({ category_orderby: value })}
                            disabled={isDisabled()}
                        />

                        { window.filterPlus?.is_pro_active === 1 ? (
                            <div style={{ marginBottom: '16px', padding: '8px', background: '#f0f0f1', borderRadius: '4px' }}>
                                <label style={{ fontWeight: '500', margin: 0, display: 'block', marginBottom: '4px' }}>
                                    {__('Exclude Categories', 'filter-plus')}
                                    <span style={{ marginLeft: '6px', fontSize: '11px', color: '#fff', background: '#8c7ae6', borderRadius: '3px', padding: '1px 5px' }}>Pro</span>
                                </label>
                                <a href="https://wpbens.com/filter-plus/" target="_blank" style={{ fontSize: '12px' }}>
                                    {__('Upgrade to Pro to use this feature.', 'filter-plus')}
                                </a>
                            </div>
                        ) : (
                            <div style={{ marginBottom: '16px' }}>
                                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '8px' }}>
                                    <label style={{ fontWeight: '500', margin: 0 }}>
                                        {__('Exclude Categories', 'filter-plus')}
                                    </label>
                                    {attributes.exclude_categories.length > 0 && (
                                        <button
                                            type="button"
                                            className="button button-small"
                                            onClick={() => setAttributes({ exclude_categories: [] })}
                                            style={{ fontSize: '11px', padding: '2px 8px', height: 'auto' }}
                                        >
                                            {__('Clear All', 'filter-plus')}
                                        </button>
                                    )}
                                </div>
                                <div style={{ maxHeight: '200px', overflowY: 'auto', border: '1px solid #ddd', padding: '8px', borderRadius: '4px', backgroundColor: '#fff' }}>
                                    {(window.filterPlus?.woo_categories || []).map((cat) => {
                                        const catValue = String(cat.value);
                                        const normalizedExclude = attributes.exclude_categories.map(c => String(c));
                                        const isChecked = normalizedExclude.includes(catValue);

                                        return (
                                            <CheckboxControl
                                                key={cat.value}
                                                label={cat.label}
                                                checked={isChecked}
                                                onChange={(checked) => {
                                                    let normalizedCurrent = attributes.exclude_categories.map(c => String(c));
                                                    let newExclude;
                                                    if (checked) {
                                                        newExclude = normalizedCurrent.includes(catValue) ? normalizedCurrent : [...normalizedCurrent, catValue];
                                                    } else {
                                                        newExclude = normalizedCurrent.filter(c => c !== catValue);
                                                    }
                                                    setAttributes({ exclude_categories: newExclude });
                                                }}
                                            />
                                        );
                                    })}
                                </div>
                                {attributes.exclude_categories.length > 0 && (
                                    <div style={{ marginTop: '8px', fontSize: '12px', color: '#666' }}>
                                        Excluded: {attributes.exclude_categories.length} categor{attributes.exclude_categories.length === 1 ? 'y' : 'ies'}
                                    </div>
                                )}
                            </div>
                        )}

                        <ToggleControl
                            label={__('Hide Empty Category', 'filter-plus')}
                            checked={attributes.hide_empty_cat}
                            onChange={(value) => setAttributes({ hide_empty_cat: value })}
                        />

                        <ToggleControl
                            label={__('Show Sub Categories', 'filter-plus')}
                            checked={attributes.sub_categories}
                            onChange={(value) => setAttributes({ sub_categories: value })}
                        />

                        {attributes.sub_categories && (
                            <ToggleControl
                                label={__('Wrap Sub Categories', 'filter-plus')}
                                checked={attributes.wrap_sub_categories}
                                onChange={(value) => setAttributes({ wrap_sub_categories: value })}
                            />
                        )}

                        <ToggleControl
                            label={__('Show Product Count', 'filter-plus')}
                            checked={attributes.product_count}
                            onChange={(value) => setAttributes({ product_count: value })}
                        />

                        <ToggleControl
                            label={__('Show Color', 'filter-plus')}
                            checked={attributes.colors}
                            onChange={(value) => setAttributes({ colors: value })}
                        />

                        {attributes.colors && (
                            <>
                                <SelectControl
                                    label={__('Select Color Filter Template', 'filter-plus')}
                                    value={attributes.color_template}
                                    options={[
                                        { value: '1', label: __('Template 1', 'filter-plus') },
                                        { value: '2', label: __('Template 2', 'filter-plus') },
                                        { value: '3', label: __('Template 3', 'filter-plus') }
                                    ]}
                                    onChange={(value) => setAttributes({ color_template: value })}
                                />

                                <TextControl
                                    label={__('Color Label', 'filter-plus')}
                                    value={attributes.color_label}
                                    onChange={(value) => setAttributes({ color_label: value })}
                                    placeholder={__('Place Color Label Here', 'filter-plus')}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Show Size', 'filter-plus')}
                            checked={attributes.size}
                            onChange={(value) => setAttributes({ size: value })}
                        />

                        {attributes.size && (
                            <TextControl
                                label={__('Size Label', 'filter-plus')}
                                value={attributes.size_label}
                                onChange={(value) => setAttributes({ size_label: value })}
                                placeholder={__('Place Size Label Here', 'filter-plus')}
                            />
                        )}

                        <ToggleControl
                            label={__('Show Tags', 'filter-plus')}
                            checked={attributes.show_tags}
                            onChange={(value) => setAttributes({ show_tags: value })}
                        />

                        {attributes.show_tags && (
                            <>
                                <TextControl
                                    label={__('Tag Label', 'filter-plus')}
                                    value={attributes.tag_label}
                                    onChange={(value) => setAttributes({ tag_label: value })}
                                    placeholder={__('Place Tag Label Here', 'filter-plus')}
                                />

                                <Select2Control
                                    label={__('Tags', 'filter-plus')}
                                    value={attributes.tags}
                                    options={window.filterPlus?.tags || []}
                                    onChange={(value) => setAttributes({ tags: value })}
                                />
                            </>
                        )}

                        { window.filterPlus?.is_pro_active === 1 ? (
                            <div style={{ marginBottom: '16px', padding: '8px', background: '#f0f0f1', borderRadius: '4px' }}>
                                <label style={{ fontWeight: '500', margin: 0, display: 'block', marginBottom: '4px' }}>
                                    {__('Brand Filter', 'filter-plus')}
                                    <span style={{ marginLeft: '6px', fontSize: '11px', color: '#fff', background: '#8c7ae6', borderRadius: '3px', padding: '1px 5px' }}>Pro</span>
                                </label>
                                <a href="https://wpbens.com/filter-plus/" target="_blank" rel="noopener noreferrer" style={{ fontSize: '12px' }}>
                                    {__('Upgrade to Pro to use this feature.', 'filter-plus')}
                                </a>
                            </div>
                        ) : (
                            <>
                                <ToggleControl
                                    label={__('Show Brands', 'filter-plus')}
                                    checked={attributes.show_brands}
                                    onChange={(value) => setAttributes({ show_brands: value })}
                                    help={window.filterPlus?.has_brand_taxonomy ? '' : __('No brand taxonomy found. Enable WooCommerce Brands or a brand plugin.', 'filter-plus')}
                                />

                                {attributes.show_brands && (
                                    <>
                                        <SelectControl
                                            label={__('Brand Filter Template', 'filter-plus')}
                                            value={attributes.brand_template}
                                            options={window.filterPlus?.brand_templates || []}
                                            onChange={(value) => setAttributes({ brand_template: value })}
                                        />

                                        <TextControl
                                            label={__('Brand Label', 'filter-plus')}
                                            value={attributes.brand_label}
                                            onChange={(value) => setAttributes({ brand_label: value })}
                                            placeholder={__('Brands', 'filter-plus')}
                                        />

                                        <Select2Control
                                            label={__('Include Brands', 'filter-plus')}
                                            help={(window.filterPlus?.brands || []).length ? __('Leave empty to show all brands.', 'filter-plus') : __('No brands found. Add brands under Products > Brands.', 'filter-plus')}
                                            value={attributes.brands}
                                            options={window.filterPlus?.brands || []}
                                            onChange={(value) => setAttributes({ brands: value })}
                                        />

                                        <SelectControl
                                            label={__('Brand Sort By', 'filter-plus')}
                                            value={attributes.brand_orderby}
                                            options={[
                                                { value: '', label: __('A-Z (Name)', 'filter-plus') },
                                                { value: 'name-desc', label: __('Z-A (Name)', 'filter-plus') },
                                                { value: 'count', label: __('Product Count', 'filter-plus') },
                                            ]}
                                            onChange={(value) => setAttributes({ brand_orderby: value })}
                                        />

                                        <ToggleControl
                                            label={__('Hide Empty Brands', 'filter-plus')}
                                            checked={attributes.hide_empty_brand}
                                            onChange={(value) => setAttributes({ hide_empty_brand: value })}
                                        />

                                        <ToggleControl
                                            label={__('Show Brand Product Count', 'filter-plus')}
                                            checked={attributes.brand_count}
                                            onChange={(value) => setAttributes({ brand_count: value })}
                                        />
                                    </>
                                )}
                            </>
                        )}

                        <ToggleControl
                            label={__('Show Attributes', 'filter-plus')}
                            checked={attributes.show_attributes}
                            onChange={(value) => setAttributes({ show_attributes: value })}
                        />

                        {attributes.show_attributes && (
                            <>
                                <TextControl
                                    label={__('Attribute Label', 'filter-plus')}
                                    value={attributes.attribute_label}
                                    onChange={(value) => setAttributes({ attribute_label: value })}
                                    placeholder={__('Place Attribute Label Here', 'filter-plus')}
                                />

                                <SelectControl
                                    label={__('Attribute Filter Template', 'filter-plus')}
                                    value={attributes.attribute_template}
                                    options={(window.filterPlus?.attribute_templates || []).map((option) => ({ ...option, disabled: isDisabled() && option.value !== '1' }))}
                                    onChange={(value) => setAttributes({ attribute_template: value })}
                                />

                                <Select2Control
                                    label={__('Attributes', 'filter-plus')}
                                    value={attributes.attributes}
                                    options={window.filterPlus?.attributes || []}
                                    onChange={(value) => setAttributes({ attributes: value })}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Show Price Range', 'filter-plus')}
                            checked={attributes.show_price_range}
                            onChange={(value) => setAttributes({ show_price_range: value })}
                        />

                        {attributes.show_price_range && (
                            <>
                                <TextControl
                                    label={__('Price Range Label', 'filter-plus')}
                                    value={attributes.price_range_label}
                                    onChange={(value) => setAttributes({ price_range_label: value })}
                                    placeholder={__('Place Price Range Label Here', 'filter-plus')}
                                />

                                <SelectControl
                                    label={__('Price Range Template', 'filter-plus')}
                                    value={attributes.price_range_template}
                                    options={(window.filterPlus?.price_range_templates || []).map((option) => ({ ...option, disabled: isDisabled() && option.value !== '1' }))}
                                    onChange={(value) => setAttributes({ price_range_template: value })}
                                />

                                <TextControl
                                    label={__('Minimum Price Range', 'filter-plus') + ' ' + isPro()}
                                    type="number"
                                    min={1}
                                    value={attributes.min_price_range}
                                    onChange={(value) => setAttributes({ min_price_range: value })}
                                    placeholder={__('Lowest product price', 'filter-plus')}
                                    disabled={isDisabled()}
                                />

                                <TextControl
                                    label={__('Maximum Price Range', 'filter-plus') + ' ' + isPro()}
                                    type="number"
                                    min={1}
                                    value={attributes.max_price_range}
                                    onChange={(value) => setAttributes({ max_price_range: value })}
                                    placeholder={__('Highest product price', 'filter-plus')}
                                    disabled={isDisabled()}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Show Reviews', 'filter-plus')}
                            checked={attributes.show_reviews}
                            onChange={(value) => setAttributes({ show_reviews: value })}
                        />

                        {attributes.show_reviews && (
                            <>
                                <SelectControl
                                    label={__('Select Review Filter Template', 'filter-plus')}
                                    value={attributes.review_template}
                                    options={[
                                        { value: '1', label: __('Template 1', 'filter-plus') },
                                        { value: '2', label: __('Template 2', 'filter-plus') },
                                        { value: '3', label: __('Template 3', 'filter-plus') },
                                    ]}
                                    onChange={(value) => setAttributes({ review_template: value })}
                                />

                                <TextControl
                                    label={__('Review Label', 'filter-plus')}
                                    value={attributes.review_label}
                                    onChange={(value) => setAttributes({ review_label: value })}
                                    placeholder={__('Place Review Label Here', 'filter-plus')}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Filter By Stock', 'filter-plus')}
                            checked={attributes.stock}
                            onChange={(value) => setAttributes({ stock: value })}
                        />

                        {attributes.stock && (
                            <>
                                <SelectControl
                                    label={__('Stock Filter Layout', 'filter-plus')}
                                    value={attributes.stock_template}
                                    options={[1, ...(window.filterPlus?.is_pro_active === 0 ? [2, 3, 4] : [])].map((n) => ({ value: String(n), label: `${n === 4 ? __('List', 'filter-plus') : `${__('Layout', 'filter-plus')} ${n}`}${n > 1 ? ` (${__('Pro', 'filter-plus')})` : ''}` }))}
                                    onChange={(value) => setAttributes({ stock_template: value })}
                                />
                                <TextControl
                                    label={__('Stock Label', 'filter-plus')}
                                    value={attributes.stock_label}
                                    onChange={(value) => setAttributes({ stock_label: value })}
                                    placeholder={__('Place Stock Label Here', 'filter-plus')}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Sales', 'filter-plus')}
                            checked={attributes.on_sale}
                            onChange={(value) => setAttributes({ on_sale: value })}
                        />

                        {attributes.on_sale && (
                            <>
                                <SelectControl
                                    label={__('On Sale Filter Layout', 'filter-plus')}
                                    value={attributes.on_sale_template}
                                    options={[1, ...(window.filterPlus?.is_pro_active === 0 ? [2, 3, 4] : [])].map((n) => ({ value: String(n), label: `${n === 4 ? __('List', 'filter-plus') : `${__('Layout', 'filter-plus')} ${n}`}${n > 1 ? ` (${__('Pro', 'filter-plus')})` : ''}` }))}
                                    onChange={(value) => setAttributes({ on_sale_template: value })}
                                />
                                <TextControl
                                    label={__('On Sale Label', 'filter-plus')}
                                    value={attributes.on_sale_label}
                                    onChange={(value) => setAttributes({ on_sale_label: value })}
                                    placeholder={__('Place On Sale Label Here', 'filter-plus')}
                                />
                            </>
                        )}
                    </PanelBody>

                    <PanelBody title={__('Product Grid', 'filter-plus')} initialOpen={false}>
                        <TextControl
                            label={__('Desktop Columns', 'filter-plus')}
                            type="number"
                            min={1}
                            max={6}
                            value={attributes.grid_columns_desktop}
                            onChange={(value) => setAttributes({ grid_columns_desktop: value })}
                            placeholder={__('Default', 'filter-plus')}
                        />
                        <TextControl
                            label={__('Tablet Columns (≤1024px)', 'filter-plus')}
                            type="number"
                            min={1}
                            max={4}
                            value={attributes.grid_columns_tablet}
                            onChange={(value) => setAttributes({ grid_columns_tablet: value })}
                            placeholder={__('Default', 'filter-plus')}
                        />
                        <TextControl
                            label={__('Mobile Columns (≤480px)', 'filter-plus')}
                            type="number"
                            min={1}
                            max={2}
                            value={attributes.grid_columns_mobile}
                            onChange={(value) => setAttributes({ grid_columns_mobile: value })}
                            placeholder={__('Default', 'filter-plus')}
                        />
                    </PanelBody>

                    <PanelBody title={__('Filter Result Options', 'filter-plus')}>
                        <ToggleControl
                            label={__('Display Title', 'filter-plus')}
                            checked={attributes.hide_prod_title}
                            onChange={(value) => setAttributes({ hide_prod_title: value })}
                        />

                        <ToggleControl
                            label={__('Display Description', 'filter-plus')}
                            checked={attributes.hide_prod_desc}
                            onChange={(value) => setAttributes({ hide_prod_desc: value })}
                        />

                        <ToggleControl
                            label={__('Display Price', 'filter-plus')}
                            checked={attributes.hide_prod_price}
                            onChange={(value) => setAttributes({ hide_prod_price: value })}
                        />

                        <ToggleControl
                            label={__('Display Add to Cart', 'filter-plus')}
                            checked={attributes.hide_prod_add_cart}
                            onChange={(value) => setAttributes({ hide_prod_add_cart: value })}
                        />

                        {attributes.hide_prod_add_cart && (
                            <TextControl
                                label={__('Add to Cart Text', 'filter-plus')}
                                value={attributes.add_to_cart_text}
                                onChange={(value) => setAttributes({ add_to_cart_text: value })}
                                placeholder={__('Add to cart', 'filter-plus')}
                            />
                        )}

                        <SelectControl
                            label={__('Image Size', 'filter-plus') + ' ' + isPro()}
                            value={attributes.product_image_size}
                            options={window.filterPlus?.image_sizes || [{ label: __('WooCommerce Thumbnail', 'filter-plus'), value: 'woocommerce_thumbnail' }]}
                            onChange={(value) => setAttributes({ product_image_size: value })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to use this feature.', 'filter-plus') : ''}
                        />

                        {attributes.product_image_size === 'custom' && (
                            <>
                                <TextControl
                                    label={__('Image Width (px)', 'filter-plus') + ' ' + isPro()}
                                    type="number"
                                    value={attributes.image_width}
                                    onChange={(value) => setAttributes({ image_width: parseInt(value) || 0 })}
                                    placeholder="300"
                                    disabled={isDisabled()}
                                />
                                <TextControl
                                    label={__('Image Height (px)', 'filter-plus') + ' ' + isPro()}
                                    type="number"
                                    value={attributes.image_height}
                                    onChange={(value) => setAttributes({ image_height: parseInt(value) || 0 })}
                                    placeholder="300"
                                    disabled={isDisabled()}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Rollover Image', 'filter-plus') + ' ' + isPro()}
                            checked={attributes.rollover_image}
                            onChange={(value) => setAttributes(value ? { rollover_image: true, gallery_slider: false } : { rollover_image: false })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to use this feature.', 'filter-plus') : __('Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus')}
                        />

                        {attributes.rollover_image && !attributes.gallery_slider && (
                            <>
                                <TextControl
                                    label={__('Hover Gallery Image (1-5)', 'filter-plus') + ' ' + isPro()}
                                    type="number"
                                    min={1}
                                    max={5}
                                    value={attributes.rollover_image_number}
                                    onChange={(value) => setAttributes({ rollover_image_number: Math.max(1, Math.min(5, parseInt(value) || 1)) })}
                                    disabled={isDisabled()}
                                    help={__('Choose the gallery image shown on hover; the last available image is used when needed.', 'filter-plus')}
                                />
                                <SelectControl
                                    label={__('Rollover Transition', 'filter-plus') + ' ' + isPro()}
                                    value={attributes.rollover_effect}
                                    options={[
                                        { value: 'fade', label: __('Fade', 'filter-plus') },
                                        { value: 'zoom', label: __('Fade + Zoom', 'filter-plus') },
                                        { value: 'none', label: __('None', 'filter-plus') },
                                    ]}
                                    onChange={(value) => setAttributes({ rollover_effect: value })}
                                    disabled={isDisabled()}
                                />
                            </>
                        )}

                        <ToggleControl
                            label={__('Gallery Slider', 'filter-plus') + ' ' + isPro()}
                            checked={attributes.gallery_slider}
                            onChange={(value) => setAttributes(value ? { gallery_slider: true, rollover_image: false } : { gallery_slider: false })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to use this feature.', 'filter-plus') : __('Choose one image mode: Rollover Image or Gallery Slider. They cannot be enabled at the same time.', 'filter-plus')}
                        />

                        <ToggleControl
                            label={__('Enable Wishlist', 'filter-plus') + ' ' + isPro()}
                            checked={attributes.wishlist}
                            onChange={(value) => setAttributes({ wishlist: value })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to use this feature.', 'filter-plus') : __('Show a save (heart) button on each card.', 'filter-plus')}
                        />

                        <ToggleControl
                            label={__('Show Product Attributes', 'filter-plus') + ' ' + isPro()}
                            checked={attributes.show_product_attributes}
                            onChange={(value) => setAttributes({ show_product_attributes: value })}
                            disabled={isDisabled()}
                            help={isDisabled() ? __('Upgrade to Pro to use this feature.', 'filter-plus') : __('Show the selected attributes on each product card.', 'filter-plus')}
                        />

                        {attributes.show_product_attributes && (
                            <Select2Control
                                label={__('Attribute List', 'filter-plus') + ' ' + isPro()}
                                value={attributes.product_attributes}
                                options={window.filterPlus?.attributes || []}
                                onChange={(value) => setAttributes({ product_attributes: value })}
                            />
                        )}

                        <ToggleControl
                            label={__('Display Rating', 'filter-plus')}
                            checked={attributes.hide_prod_rating}
                            onChange={(value) => setAttributes({ hide_prod_rating: value })}
                        />

                        <ToggleControl
                            label={__('Display Sorting', 'filter-plus')}
                            checked={attributes.sorting}
                            onChange={(value) => setAttributes({ sorting: value })}
                        />

                        <ToggleControl
                            label={__('Display Categories', 'filter-plus')}
                            checked={attributes.product_categories}
                            onChange={(value) => setAttributes({ product_categories: value })}
                        />

                        <ToggleControl
                            label={__('Display On Sale', 'filter-plus')}
                            checked={attributes.show_sale_badge}
                            onChange={(value) => setAttributes({ show_sale_badge: value })}
                        />

                        <ToggleControl
                            label={__('Display Tags', 'filter-plus')}
                            checked={attributes.product_tags}
                            onChange={(value) => setAttributes({ product_tags: value })}
                        />
                    </PanelBody>
                </InspectorControls>

                <div {...blockProps}>
                    <ServerSideRender
                        block="filter-plus/woo-filter"
                        attributes={attributes}
                    />
                </div>
            </>
        );
    },

    save() {
        return null; // Server-side rendering
    }
});
