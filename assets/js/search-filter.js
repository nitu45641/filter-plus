(function ($) {
	'use strict';

	$(document).ready(function () {
		/*
		 * AJAX Add to Cart (delegated for dynamically loaded buttons)
		 */
		$(document).on('click', '.ajax_add_to_cart', function (e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			var $btn = $(this);

			if ($btn.hasClass('loading')) return;

			var product_id = $btn.data('product_id') || $btn.attr('data-product_id');
			var quantity = $btn.data('quantity') || $btn.attr('data-quantity') || 1;

			if (!product_id) return;

			$btn.removeClass('added').addClass('loading');

			$.ajax({
				type: 'POST',
				url: filter_client.home_url + '?wc-ajax=add_to_cart',
				data: {
					product_id: product_id,
					quantity: quantity,
				},
				dataType: 'json',
				success: function (response) {
					$btn.removeClass('loading').addClass('added');
					if (response && response.fragments) {
						$.each(response.fragments, function (key, value) {
							$(key).replaceWith(value);
						});
					}
					$(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);
				},
				error: function () {
					$btn.removeClass('loading');
				}
			});
		});

		/*
		 * Sub Categories caret toggle (Wrap Sub Categories)
		 * Clicking anywhere on a parent row that has sub-categories toggles
		 * the sub-category list open/closed instead of selecting the category.
		 * (Checkbox/Radio templates select via their own input's change event,
		 * so a caret click there never fires the row handler — no conflict.)
		 */
		function filterplus_toggle_sub_categories($row) {
			const $subUl = $row.next('ul.sub_categories.wrap-sub-cats');
			$row.toggleClass('fp-open');
			$subUl.toggleClass('fp-open');
		}

		$(document).on('click', '.fp-cat-caret', function (e) {
			e.preventDefault();
			e.stopPropagation();
			filterplus_toggle_sub_categories($(this).closest('li.has-sub-categories'));
		});

		/*
		 * Checkbox/Radio category templates: clicking anywhere on the row
		 * (not just the .fp-cat-caret arrow) also opens/closes the sub-category
		 * dropdown. The plain-<li> template (no input) already toggles itself
		 * with stopPropagation, so this never double-fires for it.
		 */
		$(document).on('click', '.category-list li.has-sub-categories', function () {
			filterplus_toggle_sub_categories($(this));
		});

		/*
		 * Get Product from filter
		 */

		// Check if apply button mode is enabled
		const applyButtonMode = $('#shopContainer').data('apply_button_mode');
		const isApplyMode = (applyButtonMode === 'yes');
		const enableCategoryLayout = $('#shopContainer').data('enable_category_layout') === 'yes';
		const currentCatId = $('#shopContainer').data('current_cat_id') || '';

		// Pre-select the current category when rendering on a WooCommerce category page.
		if ( currentCatId && enableCategoryLayout ) {
			const $currentLi = $('.category-list li[data-cat_id="' + currentCatId + '"]');
			$currentLi.addClass('active');
			$currentLi.find('input[type="checkbox"], input[type="radio"]').prop('checked', true);
		}

		//list click/change
		const category_li = $('.category-list li');
		let action = 'click';

		if (category_li.find('input[type="checkbox"]').length !== 0) {
			action = 'change';
		} else if (category_li.find('input[type="radio"]').length !== 0) {
			// FIX: also use 'change' for radio buttons so selection fires reliably
			action = 'change';
		}

		category_li.on(action, function (event) {
			event.preventDefault();
			let _this = $(this);

			// Navigate to the category page URL when category layout is enabled (Pro).
			if ( enableCategoryLayout && filter_client.is_pro_active ) {
				const catUrl = _this.data('url');
				if ( catUrl ) {
					window.location.href = catUrl;
					return;
				}
			}

			// Get the input within this li (checkbox or radio)
			const $input = _this.find('input[type="checkbox"], input[type="radio"]');

			// ---------------------------------------------------------------
			// CASE A: Plain <li> with NO input inside (your current HTML)
			// Single-select behaviour — toggle active on clicked, clear others
			// ---------------------------------------------------------------
			if ($input.length === 0) {
				// Row has wrapped sub-categories — clicking it (or its caret)
				// only opens/closes the sub-list, never selects the category.
				// stopPropagation so the delegated .fp-cat-caret handler below
				// (needed for checkbox/radio templates) doesn't also fire and
				// double-toggle it back closed.
				if (_this.hasClass('has-sub-categories')) {
					event.stopPropagation();
					filterplus_toggle_sub_categories(_this);
					return;
				}

				const isAlreadyActive = _this.hasClass('active');

				// Deactivate every category li
				category_li.removeClass('active');

				if (!isAlreadyActive) {
					// Select the clicked one
					_this.addClass('active');
					const selectedCatId   = _this.data('cat_id');
					const selectedCatName = _this.data('name') || _this.text().trim().replace(/\([^)]*\)/g, '').trim();

					if (!isApplyMode) {
						get_products({ cat_id: [ selectedCatId ], product_cat: selectedCatName });
					} else {
						show_selected_data(selected_param({}));
					}
				} else {
					// Clicking the already-active item deselects it → show all
					if (!isApplyMode) {
						get_products({ default_call: true });
					} else {
						show_selected_data(selected_param({}));
					}
				}

				reset_block(_this, _this.parents('.sidebar-row'));
				return; // done — skip input-based logic below
			}

			// ---------------------------------------------------------------
			// CASE B: Radio input inside <li>
			// ---------------------------------------------------------------
			if ($input.attr('type') === 'radio') {
				category_li.removeClass('active');
				category_li.find('input[type="radio"]').prop('checked', false);

				_this.addClass('active');
				$input.prop('checked', true);

				const selectedCatId   = _this.data('cat_id');
				const selectedCatName = _this.data('name') || _this.find('label').text().trim() || _this.text().trim().replace(/\([^)]*\)/g, '').trim();

				if (!isApplyMode) {
					get_products({ cat_id: [ selectedCatId ], product_cat: selectedCatName });
				} else {
					show_selected_data(selected_param({}));
				}
				reset_block(_this, _this.parents('.sidebar-row'));
				return;
			}

			// ---------------------------------------------------------------
			// CASE C: Checkbox input inside <li> (multi-select with parent/child)
			// ---------------------------------------------------------------
			const isParent = _this.hasClass('parent');
			const isChild  = _this.parents('ul.sub_categories').length > 0 ||
			                 (_this.data('parent') && _this.data('parent') !== _this.data('cat_id'));

			if ($input.length > 0) {
				const isNowChecked = $input.prop('checked');

				if (isParent && isNowChecked) {
					const parentId   = _this.data('cat_id');
					const $children  = $('ul.sub_categories').find('li[data-parent="' + parentId + '"]');
					$children.addClass('active');
					$children.find("input[type='checkbox']").prop('checked', true);
				} else if (isParent && !isNowChecked) {
					const parentId   = _this.data('cat_id');
					const $children  = $('ul.sub_categories').find('li[data-parent="' + parentId + '"]');
					$children.removeClass('active');
					$children.find("input[type='checkbox']").prop('checked', false);
				} else if (isChild) {
					const parentId       = _this.data('parent');
					const $parentLi      = $('.category-list li[data-cat_id="' + parentId + '"]');
					const $allChildren   = $('ul.sub_categories').find('li[data-parent="' + parentId + '"]');
					const $checkedChildren = $allChildren.find('input[type="checkbox"]:checked');

					if (isNowChecked) {
						_this.addClass('active');
						if ($allChildren.length === $checkedChildren.length) {
							$parentLi.addClass('active');
							$parentLi.find('input[type="checkbox"]').prop('checked', true);
						}
					} else {
						_this.removeClass('active');
						$parentLi.removeClass('active');
						$parentLi.find('input[type="checkbox"]').prop('checked', false);
					}
				}

				if (isNowChecked) {
					_this.addClass('active');
				} else {
					_this.removeClass('active');
				}
			}

			// Only auto-filter if apply button mode is disabled
			if (!isApplyMode) {
				get_products();
			} else {
				// In apply mode, just update the selected filter tags
				show_selected_data(selected_param({}));
			}
			// reset block
			reset_block(_this, _this.parents('.sidebar-row'));
		});

		// Date Range filter: refilter when either date changes.
		$(document).on('change', '.fp-date-range input[type="date"]', function () {
			const $row = $(this).closest('.fp-date-range-row');
			const has_value = $row.find('.fp-date-range input').filter(function () { return this.value; }).length > 0;
			$row.find('.fp-date-clear').prop('hidden', !has_value);
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
		});
		function clear_date_range($row) {
			$row.find('.fp-date-range input').val('');
			$row.find('.fp-date-clear').prop('hidden', true);
		}
		$(document).on('click', '.fp-date-clear', function (e) {
			e.preventDefault();
			clear_date_range($(this).closest('.fp-date-range-row'));
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
		});
		$(document).on('click', '.selected-filter .fp-date-tag', function (e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			const key = $(this).data('meta_key');
			clear_date_range($('.fp-date-range').filter(function () { return $(this).data('meta_key') === key; }).closest('.fp-date-range-row'));
			get_products();
		});

		// Price Range: two sliders + Min / Max boxes kept in sync.
		function num_range_paint($box) {
			const min = parseFloat($box.data('min'));
			const max = parseFloat($box.data('max'));
			const lo = parseFloat($box.find('.fp-num-lo').val());
			const hi = parseFloat($box.find('.fp-num-hi').val());
			const span = (max - min) || 1;
			$box.find('.fp-num-fill').css({ left: ((lo - min) / span * 100) + '%', right: ((max - hi) / span * 100) + '%' });
			const bars = $box.find('.fp-num-hist span');
			bars.each(function (i) {
				const from = min + span * (i / bars.length);
				const to = min + span * ((i + 1) / bars.length);
				$(this).toggleClass('is-in', to > lo && from < hi);
			});
			$box.closest('.fp-num-range-row').find('.fp-range-clear').prop('hidden', lo <= min && hi >= max);
			// Both handles at the top end: lift the min handle so it can still be dragged down.
			$box.find('.fp-num-lo').css('z-index', lo >= max - span * 0.02 ? 3 : '');
		}
		function num_range_refilter() {
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
		}
		$('.fp-num-range').each(function () { num_range_paint($(this)); });
		$(document).on('input', '.fp-num-range input[type="range"]', function () {
			const $box = $(this).closest('.fp-num-range');
			const $lo = $box.find('.fp-num-lo');
			const $hi = $box.find('.fp-num-hi');
			// handles never cross
			if (parseFloat($lo.val()) > parseFloat($hi.val())) {
				if ($(this).hasClass('fp-num-lo')) { $lo.val($hi.val()); } else { $hi.val($lo.val()); }
			}
			$box.find('.fp-num-min').val($lo.val());
			$box.find('.fp-num-max').val($hi.val());
			num_range_paint($box);
		});
		$(document).on('change', '.fp-num-range input[type="range"]', num_range_refilter);
		$(document).on('change', '.fp-num-range input[type="number"]', function () {
			const $box = $(this).closest('.fp-num-range');
			const min = parseFloat($box.data('min'));
			const max = parseFloat($box.data('max'));
			let lo = parseFloat($box.find('.fp-num-min').val());
			let hi = parseFloat($box.find('.fp-num-max').val());
			lo = isNaN(lo) ? min : Math.min(Math.max(lo, min), max);
			hi = isNaN(hi) ? max : Math.min(Math.max(hi, min), max);
			if (lo > hi) { const t = lo; lo = hi; hi = t; }
			$box.find('.fp-num-lo').val(lo); $box.find('.fp-num-min').val(lo);
			$box.find('.fp-num-hi').val(hi); $box.find('.fp-num-max').val(hi);
			num_range_paint($box);
			num_range_refilter();
		});
		function clear_num_range($box) {
			$box.find('.fp-num-lo, .fp-num-min').val($box.data('min'));
			$box.find('.fp-num-hi, .fp-num-max').val($box.data('max'));
			num_range_paint($box);
		}
		$(document).on('click', '.fp-range-clear', function (e) {
			e.preventDefault();
			clear_num_range($(this).closest('.fp-num-range-row').find('.fp-num-range'));
			num_range_refilter();
		});

		// Star Rating: one "N+ stars" choice; clicking the active one clears it.
		$(document).on('click', '.fp-star-pill', function (e) {
			e.preventDefault();
			const on = $(this).attr('aria-pressed') === 'true';
			$(this).closest('.fp-star-pills').find('.fp-star-pill').attr('aria-pressed', 'false');
			$(this).attr('aria-pressed', on ? 'false' : 'true');
			num_range_refilter();
		});

		// Chips for both.
		$(document).on('click', '.selected-filter .fp-num-tag, .selected-filter .fp-star-tag', function (e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			const key = $(this).data('meta_key');
			if ($(this).hasClass('fp-num-tag')) {
				clear_num_range($('.fp-num-range').filter(function () { return $(this).data('meta_key') === key; }));
			} else {
				$('.fp-star-pills').filter(function () { return $(this).data('meta_key') === key; }).find('.fp-star-pill').attr('aria-pressed', 'false');
			}
			get_products();
		});
		function clear_custom_ranges() {
			$('.fp-num-range').each(function () { clear_num_range($(this)); });
			$('.fp-star-pill').attr('aria-pressed', 'false');
		}

		//search product
		$('.sidebar-input').on('keyup', function () {
			const _this = $(this);
			// Only auto-filter if apply button mode is disabled
			if (!isApplyMode) {
				get_products();
			} else {
				// In apply mode, just update the selected filter tags
				show_selected_data(selected_param({}));
			}
			reset_block(_this, _this.parents('.sidebar-row'));
		});

		//attribute/tag click
		const sidebar_row = $('.sidebar-row');
		if (sidebar_row.length > 0) {
			$.each(sidebar_row, function (index, value) {
				const param_box = $(this).find('.param-box');
				param_box.on('click', '.radio-item,.color-item,.size-item', function () {
					const _this = $(this);
					param_box.find('.radio-item,.color-item,.size-item').removeClass('active');
					// One color at a time: untick the previous one in the checkbox template.
					param_box.find('.color-item input').not(_this.find('input')).prop('checked', false);
					_this.addClass('active');
					// Only auto-filter if apply button mode is disabled
					if (!isApplyMode) {
						get_products();
					} else {
						// In apply mode, just update the selected filter tags
						show_selected_data(selected_param({}));
					}
					// reset block
					reset_block(_this, _this.parents('.sidebar-row'));
				});
				// Keyboard support for color swatches and sizes
				param_box.on('keydown', '.color-item[role="button"],.size-item', function (e) {
					if (e.key === 'Enter' || e.key === ' ') {
						e.preventDefault();
						$(this).trigger('click');
					}
				});
				param_box.on('change', '.color-item input,.checkbox-item input,select[name="custom-field"]', function () {
					const _this = $(this);
					if ( _this.attr('type') !== 'select' ) {
						if (_this.is(':checked') ) {
							_this.prop('checked', true);
							_this.parents('.color-item').addClass('active');
						} else {
							_this.prop('checked', false);
							_this.parents('.color-item').removeClass('active');

						}
					}
					// Only auto-filter if apply button mode is disabled
					if (!isApplyMode) {
						get_products();
					} else {
						// In apply mode, just update the selected filter tags
						show_selected_data(selected_param({}));
					}
					//reset block
					reset_block(_this, _this.parents('.sidebar-row'));
					if ( _this.is(':checkbox') && _this.closest('.param-box').length ) {
						const $row = _this.closest('.sidebar-row');
						const $reset = $row.find('.param-box > .reset');
						if ( $row.find('.param-box input[type="checkbox"]:checked').length ) {
							$reset.removeClass('d-none').show();
						} else {
							$reset.addClass('d-none').hide();
						}
					}
				});
			});
		}

		// brand filter (checkbox / radio / image)
		function filterplus_brand_reset_toggle() {
			$('.fp-brands-wrap').each(function () {
				const $wrap = $(this);
				const $reset = $wrap.find('.fp-brand-reset');
				if ($wrap.find('.fp-brand-item.active').length > 0) {
					$reset.removeClass('d-none').fadeIn();
				} else {
					$reset.fadeOut();
				}
			});
		}
		function filterplus_brand_refresh() {
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
			filterplus_brand_reset_toggle();
		}
		$(document).on('change', '.fp-brand-list .fp-brand-input', function () {
			const $input = $(this);
			const $list = $input.closest('.fp-brand-list');
			if ($input.attr('type') === 'radio') {
				$list.find('.fp-brand-item').removeClass('active');
			}
			$input.closest('.fp-brand-item').toggleClass('active', $input.is(':checked'));
			filterplus_brand_refresh();
		});
		$(document).on('click', '.fp-brands-wrap .fp-brand-reset', function (e) {
			e.preventDefault();
			const $wrap = $(this).closest('.fp-brands-wrap');
			$wrap.find('.fp-brand-item').removeClass('active');
			$wrap.find('.fp-brand-input').prop('checked', false);
			filterplus_brand_refresh();
		});
		$(document).on('click', '.selected-filter .fp-brand-tag', function (e) {
			e.preventDefault();
			e.stopImmediatePropagation();
			const brand_id = $(this).data('brand_id');
			const $item = $(`.fp-brand-list .fp-brand-item[data-brand_id='${brand_id}']`);
			$item.removeClass('active').find('.fp-brand-input').prop('checked', false);
			$(this).remove();
			filterplus_brand_refresh();
		});

		// attribute filter (checkbox / radio / dropdown)
		function filterplus_attr_reset_toggle() {
			$('.fp-attr-wrap').each(function () {
				const has_active = $(this).find('.fp-attr-item.active').length > 0;
				$(this).find('.fp-attr-reset').stop(true, true).toggleClass('d-none', !has_active).toggle(has_active);
			});
		}
		function filterplus_attr_clear($lists) {
			$lists.find('.fp-attr-item').removeClass('active');
			$lists.find('.fp-attr-input').prop('checked', false);
			$lists.find('.fp-attr-select').val('');
			filterplus_attr_reset_toggle();
		}
		function filterplus_attr_refresh() {
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
			filterplus_attr_reset_toggle();
		}
		$(document).on('change', '.fp-attr-list .fp-attr-input', function () {
			const $input = $(this);
			if ($input.attr('type') === 'radio') {
				$input.closest('.fp-attr-list').find('.fp-attr-item').removeClass('active');
			}
			$input.closest('.fp-attr-item').toggleClass('active', $input.is(':checked'));
			filterplus_attr_refresh();
		});
		$(document).on('change', '.fp-attr-list .fp-attr-select', function () {
			$(this).find('.fp-attr-item').removeClass('active')
				.filter(':selected').addClass('active');
			filterplus_attr_refresh();
		});
		$(document).on('click', '.fp-attr-wrap .fp-attr-reset', function (e) {
			e.preventDefault();
			filterplus_attr_clear($(this).closest('.fp-attr-wrap').find('.fp-attr-list'));
			filterplus_attr_refresh();
		});

		// price range
		const price_range = $('.range-slider');
		const min = Math.max(1, price_range.data('min') || 1);
		const max = price_range.data('max');

		price_range_picker();
		function price_range_picker() {
			// Custom price range picker implementation
			const slider = $('.custom-range-slider');
			if (slider.length === 0) return;

			const track = slider.find('.range-track');
			const fill = slider.find('.range-fill');
			const minThumb = slider.find('.range-thumb-min');
			const maxThumb = slider.find('.range-thumb-max');
			const minLabel = $('.range-label-min');
			const maxLabel = $('.range-label-max');

			let isDragging = false;
			let activeThumb = null;
			let currentMin = min;
			let currentMax = max;

			// Set initial positions
			updateSlider();

			function getPositionFromValue(value) {
				return ((value - min) / (max - min)) * 100;
			}

			function getValueFromPosition(position) {
				const value = min + (position / 100) * (max - min);
				return Math.round(value);
			}

			function updateSlider() {
				const minPos = getPositionFromValue(currentMin);
				const maxPos = getPositionFromValue(currentMax);

				minThumb.css('left', minPos + '%');
				maxThumb.css('left', maxPos + '%');
				fill.css({
					'left': minPos + '%',
					'width': (maxPos - minPos) + '%'
				});

				// Update labels with currency formatting
				const currency = price_range.siblings('.default-range').find('.min').text().replace(/[0-9]/g, '');
				minLabel.text(currency + currentMin);
				maxLabel.text(currency + currentMax);
			}

			function handleMouseMove(e) {
				if (!isDragging || !activeThumb) return;

				const rect = track[0].getBoundingClientRect();
				const position = Math.max(0, Math.min(100, ((e.clientX - rect.left) / rect.width) * 100));
				const value = getValueFromPosition(position);

				if (activeThumb.hasClass('range-thumb-min')) {
					currentMin = Math.max(1, Math.min(value, currentMax - 1));
				} else {
					currentMax = Math.max(value, Math.max(1, currentMin) + 1);
				}

				updateSlider();
			}

			function handleMouseUp() {
				if (isDragging) {
					isDragging = false;
					activeThumb = null;

					// Trigger the same action as jRange
					const val = currentMin + ',' + currentMax;
					price_range_actions(val, price_range);
				}
			}

			// Event listeners
			minThumb.on('mousedown', function(e) {
				e.preventDefault();
				isDragging = true;
				activeThumb = $(this);
			});

			maxThumb.on('mousedown', function(e) {
				e.preventDefault();
				isDragging = true;
				activeThumb = $(this);
			});

			track.on('click', function(e) {
				if (isDragging) return;

				const rect = this.getBoundingClientRect();
				const position = ((e.clientX - rect.left) / rect.width) * 100;
				const value = getValueFromPosition(position);

				// Determine which thumb to move based on proximity
				const minDistance = Math.abs(value - currentMin);
				const maxDistance = Math.abs(value - currentMax);

				if (minDistance < maxDistance) {
					currentMin = Math.max(1, Math.min(value, currentMax - 1));
				} else {
					currentMax = Math.max(value, Math.max(1, currentMin) + 1);
				}

				updateSlider();

				// Trigger action
				const val = currentMin + ',' + currentMax;
				price_range_actions(val, price_range);
			});

			$(document).on('mousemove', handleMouseMove);
			$(document).on('mouseup', handleMouseUp);

			// Custom setValue method for compatibility
			price_range.customSetValue = function(value) {
				const values = value.split(',');
				currentMin = Math.max(1, parseInt(values[0]) || min);
				currentMax = parseInt(values[1]) || max;
				updateSlider();
			};

			// Set initial values
			price_range.customSetValue(min + ',' + max);
		}

		/**
		 * Re-initialize the range slider on window resize
		 */
		let resizeTimeout;
		$(window).on('resize', function () {
			clearTimeout(resizeTimeout);
			resizeTimeout = setTimeout(function () {
				price_range_picker();
			}, 200); // wait 200ms after resize ends
		});

		function price_range_actions(val, price_range) {
			price_range.attr('data-action', true);
			// Set the value on the price_range element
			price_range.val(val);
			const prices = val.split(',');
			if ($('.input-min').length > 0) {
				$('.input-min').val('').val(prices[0]);
				$('.input-max').val('').val(prices[1]);
			}
			if (prices[1]) {
				// Only auto-filter if apply button mode is disabled
				if (!isApplyMode) {
					get_products();
				} else {
					// In apply mode, just update the selected filter tags
					show_selected_data(selected_param({}));
				}
				// reset block
				reset_block(price_range, price_range.parents('.sidebar-row'));
			}
		}

		// Pro price range designs draw their own controls and report the chosen
		// prices here. The full range means "no price filter".
		$(document).on('filterplus:price-change', function (e, lo, hi, is_full) {
			if (!is_full) {
				price_range_actions(lo + ',' + hi, price_range);
				return;
			}
			price_range.attr('data-action', false).val(lo + ',' + hi);
			price_range.parents('.sidebar-row').find('.reset').fadeOut();
			if (!isApplyMode) {
				get_products();
			} else {
				show_selected_data(selected_param({}));
			}
		});
		// Move the classic slider's handles back when the price is reset elsewhere.
		$(document).on('filterplus:price-reset', function () {
			if (price_range.customSetValue) {
				price_range.customSetValue(min + ',' + max);
			}
		});

		const min_input = $('.input-min');
		if (min_input.length > 0) {
			// Enhanced price input validation and UX
			function validatePriceInput($input, value, isMin = true) {
				const container = $input.closest('.input-container');
				const errorSpan = $input.closest('.field').find('.input-error');
				let isValid = true;
				let errorMessage = '';

				// Clear previous states
				container.removeClass('error success');
				errorSpan.text('');

				// Validate value - allow empty for clearing
				if (value !== '' && value !== null && !isNaN(value)) {
					if (value < 0) {
						isValid = false;
						errorMessage = 'Price cannot be negative';
					} else if (isMin && value > max) {
						isValid = false;
						errorMessage = `Min price cannot exceed ${max}`;
					} else if (!isMin && value < min) {
						isValid = false;
						errorMessage = `Max price must be at least ${min}`;
					} else if (!isMin && value <= parseFloat($('.input-min').val() || min)) {
						isValid = false;
						errorMessage = 'Max price must be greater than min price';
					}
				}

				// Apply visual feedback
				if (isValid) {
					container.addClass('success');
				} else {
					container.addClass('error');
					errorSpan.text(errorMessage);
				}

				return isValid;
			}

			// Real-time input validation and sync
			$('.field .input-min,.field .input-max').on('input', function () {
				const $this = $(this);
				const rawValue = $this.val();
				const value = parseFloat(rawValue) || 0;
				const isMin = $this.hasClass('input-min');

				// Skip validation for partial decimal entries (e.g., "5.")
				if (rawValue.endsWith('.') || rawValue.endsWith('.0')) {
					return;
				}

				// Validate input
				const isValid = validatePriceInput($this, value, isMin);

				// Sync with slider if valid
				if (isValid && price_range.customSetValue) {
					const currentMin = isMin ? value : (parseFloat($('.input-min').val()) || min);
					const currentMax = isMin ? (parseFloat($('.input-max').val()) || max) : value;
					price_range.customSetValue(currentMin + ',' + currentMax);
				}

				// Trigger real-time filtering
				triggerFilter();
			});

			// Real-time filtering with debounce
			let filterTimeout;
			function triggerFilter() {
				clearTimeout(filterTimeout);
				filterTimeout = setTimeout(() => {
					const minVal = parseFloat($('.input-min').val()) || min;
					const maxVal = parseFloat($('.input-max').val()) || max;

					// Validate both inputs
					const minValid = validatePriceInput($('.input-min'), minVal, true);
					const maxValid = validatePriceInput($('.input-max'), maxVal, false);

					if (minValid && maxValid) {
						// the request reads the price from .range-slider's value - typed
						// values only moved the thumbs, so the filter kept the full range
						price_range.val(minVal + ',' + maxVal);
						price_range.attr('data-action', true);
						// Only auto-filter if apply button mode is disabled
						if (!isApplyMode) {
							get_products();
						} else {
							// In apply mode, just update the selected filter tags
							show_selected_data(selected_param({}));
						}
						reset_block(price_range, price_range.parents('.sidebar-row'));
					}
				}, 800); // Wait 800ms after user stops typing
			}

			// Legacy input handling for backwards compatibility
			$('.field .input-min,.field .input-max').on(
				'change blur',
				function () {
					const $this = $(this);
					const rawValue = $this.val();

					// Skip if empty or partial decimal
					if (rawValue === '' || rawValue.endsWith('.')) {
						return;
					}

					let latest_min = min;
					let latest_max = max;
					if ($this.hasClass('input-min')) {
						latest_min = Math.max(0, Math.min(parseFloat($this.val()) || min, max));
						$this.val(latest_min);
						if (price_range.customSetValue) {
							price_range.customSetValue(latest_min + ',' + max);
						}
					} else {
						const currentMin = parseFloat($('.input-min').val()) || min;
						latest_max = Math.max(currentMin, parseFloat($this.val()) || max);
						$this.val(latest_max);
					}
					price_range.attr('data-action', true);
					if (price_range.customSetValue) {
						price_range.customSetValue(latest_min + ',' + latest_max);
					}
				}
			);
		}

		//default call
		if ($('.prods-grid-view').length > 0) {
			if ($('.prods-grid-view').data('editor-products')) {
				// Editor preview: products already PHP-rendered — just init Masonry layout.
				let template      = $('#shopContainer').data('template');
				let masonry_style = $('#shopContainer').data('masonry_style');
				loadIsotope( template, masonry_style );
			} else {
				// Frontend: load products via AJAX.
				get_products({ default_call: true });
			}
		}

		/**
		 * Show empty state with total count in apply button mode
		 */
		function show_empty_state_with_count() {
			let products_wrap = $('.products-wrap');
			let prod_grid_wrap = $('.prods-grid-view');
			let message_info = $('.message');
			let template = $('#shopContainer').data('template');
			let limit = $('#shopContainer').data('limit');
			let product_categories = $('#shopContainer').data('product_categories');
			let product_tags = $('#shopContainer').data('product_tags');
			let show_sale_badge = $('#shopContainer').data('show_sale_badge') || 'yes';
			let post_author = $('#shopContainer').data('post_author');
			let current_cat_id = $('#shopContainer').data('current_cat_id') || '';
			let enable_category_layout = $('#shopContainer').data('enable_category_layout') || 'no';

			const data = {
				action: 'get_filtered_data',
				filter_plus_nonce: filter_client.filter_plus_nonce,
				template,
				limit,
				product_categories,
				product_tags,
				show_sale_badge,
				post_author,
				exclude_cat_id: $('#shopContainer').data('exclude_categories') || '',
				include_cat_id: $('#shopContainer').data('categories') || '',
				current_cat_id,
				enable_category_layout,
				params: { default_call: true, count_only: true },
			};

			$.ajax({
				url: filter_client.ajax_url,
				method: 'POST',
				data,
				success(response) {
					if (response?.success) {
						const total = response?.data?.data?.total || 0;
						$('.total').html('').html(total);
						prod_grid_wrap.html('');
						message_info.html(`<div class="filter-plus woocommerce-info">${total} items found. Click "Apply" to show results.</div>`);
					}
				},
			});
		}

		/**
		 * Fetch products
		 * @param {*} params
		 */
		function get_products(params = {}) {
			// Only the newest request may paint results: quick successive changes
			// (typing, two date fields) can otherwise finish out of order.
			get_products.latest = (get_products.latest || 0) + 1;
			const request_id = get_products.latest;
			let products_wrap 	= $('.products-wrap');
			let prod_grid_wrap 	= $('.prods-grid-view');
			let prod_list_wrap 	= $('.prods-list-view');
			let message_info 	= $('.message');
			let pagination_style 	= $('#shopContainer').data('pagination_style');
			let masonry_style 		= $('#shopContainer').data('masonry_style');
			let template 		= $('#shopContainer').data('template');
			let limit 		= $('#shopContainer').data('limit');
			let product_categories = $('#shopContainer').data('product_categories');
			let product_tags 	= $('#shopContainer').data('product_tags');
			let show_sale_badge = $('#shopContainer').data('show_sale_badge') || 'yes';
			let post_author 	= $('#shopContainer').data('post_author');
			let exclude_cat_id  = $('#shopContainer').data('exclude_categories') || '';
			let include_cat_id  = $('#shopContainer').data('categories') || '';
			let current_cat_id  = $('#shopContainer').data('current_cat_id') || '';
			let enable_category_layout = $('#shopContainer').data('enable_category_layout') || 'no';
			let hide_prod_add_cart = $('#shopContainer').data('hide_prod_add_cart') || 'yes';
			let add_to_cart_text   = $('#shopContainer').data('add_to_cart_text') || '';
			let product_image_size = $('#shopContainer').data('product_image_size') || '';
			let image_width  = $('#shopContainer').data('image_width') || '';
			let image_height = $('#shopContainer').data('image_height') || '';
			let hide_prod_title    = $('#shopContainer').data('hide_prod_title') || 'yes';
			let hide_prod_desc     = $('#shopContainer').data('hide_prod_desc') || 'yes';
			let hide_prod_price    = $('#shopContainer').data('hide_prod_price') || 'yes';
			let hide_prod_rating   = $('#shopContainer').data('hide_prod_rating') || 'yes';
			let show_product_attributes = $('#shopContainer').data('show_product_attributes') || 'no';
			let attributes = $('#shopContainer').data('attributes') || '';
			let product_attributes = $('#shopContainer').data('product_attributes') || '';
			let selected_data 	= selected_param(params);
			show_selected_data(selected_data);

			const data = {
				action: 'get_filtered_data',
				filter_plus_nonce: filter_client.filter_plus_nonce,
				pagination_style: pagination_style,
				template,
				masonry_style,
				limit,
				product_categories,
				product_tags,
				show_sale_badge,
				post_author,
				exclude_cat_id,
				include_cat_id,
				current_cat_id,
				enable_category_layout,
				hide_prod_add_cart,
				add_to_cart_text,
				product_image_size,
				image_width,
				image_height,
				rollover_image: $('#shopContainer').data('rollover_image') || 'no',
				rollover_image_number: $('#shopContainer').data('rollover_image_number') || 1,
				rollover_effect: $('#shopContainer').data('rollover_effect') || 'fade',
				gallery_slider: $('#shopContainer').data('gallery_slider') || 'no',
				wishlist: $('#shopContainer').data('wishlist') || 'no',
				hide_prod_title,
				hide_prod_desc,
				hide_prod_price,
				hide_prod_rating,
				show_product_attributes,
				attributes,
				product_attributes,
				params: selected_data,
			};

			$.ajax({
				url: filter_client.ajax_url,
				method: 'POST',
				data,
				beforeSend() {
					products_wrap.addClass('loader_box');
				},
				success(response) {
					if (request_id !== get_products.latest) {
						return; // a newer filter request is on its way
					}
					if (response?.success) {
						$('.naviation').html('');
						const products 	= response?.data?.data?.products;
						const total 	= response?.data?.data?.total;

						showing_nav_num( total, products.length, selected_data['offset'], pagination_style );

						// clear product data
						if ( ( typeof params?.load_more === 'undefined'
								&& pagination_style == 'loadmore' ) ||
							pagination_style == 'numbers') {
							// Ensure grid-sizer and gutter-sizer are present for Isotope
							let $isotop_html = not_masonry(params, masonry_style, template);
							prod_grid_wrap.html( $isotop_html );
							prod_list_wrap.html('');
						}

						message_info.html('');
						if (response?.data?.message !== '') {
							$('.sort-bar').fadeOut();
							const message = response?.data?.message;
							message_info.html(
								`<div class="filter-plus woocommerce-error">${message}</div>`
							);
							$('ul.pagination').html('');
						} else {
							if ($('.sort-bar').css('display') == 'none') {
								$('.sort-bar').fadeIn();
							}

							// product data from server response
							if (response?.data?.data?.products_grid_html) {
								prod_grid_wrap.append(response.data.data.products_grid_html);
							}

							if (response?.data?.data?.products_list_html) {
								prod_list_wrap.append(response.data.data.products_list_html);
							}

							// pagination
							pagination_html(response?.data?.data?.pagination_markup);
						}
						// disable tags
						disable_items(response?.data?.disable_terms);
					}

					loadIsotope( template, masonry_style, selected_data.filter_type );
					// (Re)initialize Swiper after AJAX loads new carousel
					filterCorosuel({element: '.post-coursel-view-2'});
					products_wrap.removeClass('loader_box');
				},
			});
		}

		/**
		 * Showing number of products
		 * @param {*} total
		 * @param {*} pages
		 * @param {*} offset
		 * @param {*} pagination_style
		 */
		function showing_nav_num(total, pages, offset, pagination_style) {
			$('.total').html('').html(total);
			$(document).trigger('filterplus:results', [total]);
			let page_markup = $('.pages').html('');
			if (pagination_style == 'loadmore') {
				offset = typeof offset !== 'undefined' ? offset : 1;
				page_markup.html( pages * offset );
			} else {
				page_markup.html( pages );
			}
		}

		function loadIsotope( template, masonry_style ){
			if ( masonry_style !== 'yes' ) {
				return;
			}

			let $isotopeGrid = $('.prods-grid-view');
			let $notMasonry = $('.post-coursel-view-2');

			// Masonry style
			if ($notMasonry.length > 0) {
				return;
			}
			// Destroy previous Masonry instance if exists
			if ($isotopeGrid.data('masonry')) {
				$isotopeGrid.masonry('destroy');
			}
			$isotopeGrid.imagesLoaded(function(){
				$isotopeGrid.masonry({
					itemSelector: '.product-style-' + template,
					layoutMode: 'masonry',
					percentPosition: true,
					columnWidth: '.grid-sizer',
					gutter: ".gutter-sizer"
				});
			});
		}

		function filterCorosuel(params) {
			// Destroy previous Swiper instance if exists
			if (window._swiperInstance && window._swiperInstance.destroy) {
				window._swiperInstance.destroy(true, true);
			}
			// Only initialize if element exists
			if ($(params.element).length > 0) {
				window._swiperInstance = new Swiper(params.element, {
					navigation: {
						nextEl: '.swiper-button-next',
						prevEl: '.swiper-button-prev'
					},
					pagination: {
						el: '.swiper-pagination',
						clickable: true,
					},
					// Mobile first: Swiper breakpoints are min-width.
					slidesPerView: 1,
					slidesPerGroup: 1,
					spaceBetween: 16,
					paginationClickable: true,
					autoplay: {
						delay: 4000,
					},
					breakpoints: {
						600: { slidesPerView: 2, slidesPerGroup: 2 },
						1024: { slidesPerView: 3, slidesPerGroup: 3 },
					},
				});
			}
		}

		/**
		 * Show selected data
		 * @param {*} selected_data
		 */
		function show_selected_data(selected_data) {
			if (filter_client.refresh_url == 'yes') {
				refresh_url(selected_data);
			}

			let selected_html = '';
			const cross = '<span>X</span>';
			let clear_all = `<div class="clear-filter">${filter_client.localize.clear_all}</div>`;
			for (const [key, value] of Object.entries(selected_data)) {
				if (
					!selected_data.default_call &&
					typeof value !== 'undefined'
				) {
					if (key == 'price_range' && value == true) {
						selected_html += `<div class='filter-tag' data-node='.range-slider'>${filter_client.localize.price} ${cross}</div>`;
					}
					if (key == 'rating' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='.ratings'>${filter_client.localize.rating}${cross}</div>`;
					}
					if (key == 'product_cat' && value !== '') {
						let cat_tag = value.split(',');
						cat_tag.forEach((element, index) => {
							selected_html += `<div class='filter-tag' data-node='.category-list li' data-cat='${element}' data-cat_id='${selected_data['cat_id'][index]}'>${element}${cross}</div>`;
						});
						// Remove category tag on click
						setTimeout(function() {
							$('.filter-tag[data-node=".category-list li"]').off('click').on('click', function() {
								const cat_id = $(this).data('cat_id');
								const $input = $(`.category-list li[data-cat_id='${cat_id}'] input[type='checkbox']`);
								const $radioInput = $(`.category-list li[data-cat_id='${cat_id}'] input[type='radio']`);
								const $li = $(`.category-list li[data-cat_id='${cat_id}']`);

								if ($input.length) {
									$input.prop('checked', false).trigger('change');
								} else if ($radioInput.length) {
									// FIX: For radio, deactivate all and trigger re-filter without category
									category_li.removeClass('active');
									$radioInput.prop('checked', false);
									get_products();
								} else if ($li.length) {
									$li.removeClass('active');
									get_products();
								}
								$(this).remove();
							});
						}, 0);
					}
					if (key == 'brand_id' && Array.isArray(value) && value.length > 0) {
						value.forEach((brand_id, index) => {
							const brand_name = $('<div>').text((selected_data.brand_name || [])[index] || '').html();
							selected_html += `<div class='filter-tag fp-brand-tag' data-node='.fp-brand-list' data-brand_id='${parseInt(brand_id, 10)}'>${brand_name}${cross}</div>`;
						});
					}
					if (key == 'search_value' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='.search-form'>${filter_client.localize.search}${cross}</div>`;
					}
					if (key == 'stock' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='stock'>${selected_data.stock_text}${cross}</div>`;
					}
					if (key == 'author' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='author'>${selected_data.author_text}${cross}</div>`;
					}
					if (key == 'on_sale' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='on_sale'>${selected_data.on_sale_text}${cross}</div>`;
					}
					if (key == 'date_ranges' && Array.isArray(value)) {
						value.forEach(function (range) {
							const esc = (s) => $('<div>').text(s || '').html();
							const text = range.from && range.to ? `${range.from} – ${range.to}` : (range.from ? `≥ ${range.from}` : `≤ ${range.to}`);
							selected_html += `<div class='filter-tag fp-date-tag' data-node='.fp-date-range' data-meta_key='${esc(range.key)}'>${esc(range.label)}: ${esc(text)}${cross}</div>`;
						});
					}
					if (key == 'number_ranges' && Array.isArray(value)) {
						value.forEach(function (range) {
							const esc = (s) => $('<div>').text(s == null ? '' : s).html();
							selected_html += `<div class='filter-tag fp-num-tag' data-node='.fp-num-range' data-meta_key='${esc(range.key)}'>${esc(range.label)}: ${esc(range.min)} – ${esc(range.max)}${cross}</div>`;
						});
					}
					if (key == 'star_ratings' && Array.isArray(value)) {
						value.forEach(function (rating) {
							const esc = (s) => $('<div>').text(s == null ? '' : s).html();
							selected_html += `<div class='filter-tag fp-star-tag' data-node='.fp-star-pills' data-meta_key='${esc(rating.key)}'>${esc(rating.label)}: ${esc(rating.min)}+ ★${cross}</div>`;
						});
					}
					if (key == 'custom_field_value' && value !== '') {
						selected_html += `<div class='filter-tag' data-node='custom-field'>${selected_data.custom_field_value}${cross}</div>`;
					}
					if (key == 'taxonomies_name') {
						for (const [name, data] of Object.entries(value)) {
							selected_html += `<div class='filter-tag' data-node='taxonomy' data-term_value='${name}'>${data}${cross}</div>`;
						}
					}
				}
			}

			if (selected_html == '') {
				clear_all = '';
			}
			$('.selected-filter').html('').html(`${clear_all}${selected_html}`);
		}

		/**
		 * Refresh url
		 * @param selected_data
		 */
		function refresh_url(selected_data) {
			if (
				typeof selected_data?.default_call === 'undefined' &&
				filter_client.is_pro_active == '1'
			) {
				const urlKey = [
					'product_cat',
					'rating',
					'price_range',
					'stock',
					'author',
					'on_sale',
					'seo_taxonomy',
				];
				const format = { data: urlKey, sign: '[]', seo_data: false };
				const $urlPart = filterOption.get_taxonomies_data(
					$,
					selected_data,
					format
				);
				if ($urlPart !== '') {
					window.history.pushState(null, null, `?fp=` + $urlPart);
				} else {
					window.history.replaceState(
						null,
						'',
						window.location.pathname
					);
				}
			} else {
				window.history.replaceState(null, '', window.location.pathname);
			}
			seo_optimize(selected_data);
		}

		/**
		 * SEO elements apply
		 * @param selected_data
		 */
		function seo_optimize(selected_data) {
			const seo_elements = filter_client.seo_elements;
			if (
				selected_data?.default_call == true ||
				!$.isArray(seo_elements)
			) {
				return;
			}
			const $all_titles = $('.fplus-title');
			if ($all_titles.length > 1) {
				$all_titles.slice(1).remove();
			}
			const title = $all_titles.first();
			const page_title = title.data('page_title');
			const $result_text = filterOption.seo_data(
				$,
				selected_data,
				page_title
			);
			if ($.inArray('header', seo_elements) !== -1) {
				title.html('').html($result_text);
			}
			if ($.inArray('title', seo_elements) !== -1) {
				document.title = $result_text;
			}
			if ($.inArray('description', seo_elements) !== -1) {
				$('meta[name=description]').attr('content', $result_text);
			}
		}

		/**
		 * Get data
		 * @param {*} params
		 * @return
		 */
		function selected_param(params) {
			if (params?.clear_all) {
				return params;
			}
			const price_range = $('.range-slider');
			// category
			params.filter_type = $('#shopContainer').data('filter_type');

			// FIX: Only call filterOption helpers when cat_id/product_cat were NOT
			// already supplied by the radio-button handler. This prevents the helper
			// from reading a stale DOM state and overwriting the correct value.
			if ( typeof params.cat_id === 'undefined' ) {
				params.cat_id = filterOption.get_category_list($);
			}
			if ( typeof params.product_cat === 'undefined' ) {
				params.product_cat = filterOption.category_formatted_text($);
			}
			params.brand_id = $('.fp-brand-list .fp-brand-item.active')
				.map(function () { return $(this).data('brand_id'); })
				.get();
			params.brand_name = $('.fp-brand-list .fp-brand-item.active')
				.map(function () { return $(this).data('name'); })
				.get();
			params.rating = $('ul.ratings').attr('id');
			params.taxonomies = get_tags(true);
			params.taxonomies_name = get_tags('name');
			params.seo_taxonomy =
			filter_client.seo_slug_url == 'yes'
				? get_tags('slug')
				: get_tags('seo_data');
			params.filter_param = get_tags(false);
			params.search_value = filterOption.filterSearch($);
			params.order_by = $('#filter-sort-by option:selected').val();
			params.author = $(".author input[type='checkbox']:checked").val();
			params.author_text = $(
				".author input[type='checkbox']:checked"
			).data('author_text');
			params.stock = $(".stock input[type='checkbox']:checked").val();
			params.stock_text = $(".stock input[type='checkbox']:checked").data(
				'stock_text'
			);
			params.on_sale = $(".on_sale input[type='checkbox']:checked").val();
			params.on_sale_text = $(
				".on_sale input[type='checkbox']:checked"
			).data('on_sale_text');

			params = filterOption.customFieldValue($, params);
			if (price_range.length > 0) {
				const priceValue = price_range.val();
				const defaultMin = price_range.data('min') || 1;
				const defaultMax = price_range.data('max') || 1000;

				// Parse price values with proper handling of empty strings
				if (priceValue && priceValue.trim() !== '' && priceValue.includes(',')) {
					const prices = priceValue.split(',');
					// Parse and validate both min and max
					const parsedMin = prices[0] ? parseFloat(prices[0].trim()) : null;
					const parsedMax = prices[1] ? parseFloat(prices[1].trim()) : null;

					params.min = (!isNaN(parsedMin) && parsedMin !== null) ? parsedMin : defaultMin;
					params.max = (!isNaN(parsedMax) && parsedMax !== null) ? parsedMax : defaultMax;
				} else {
					// If no valid value, use defaults
					params.min = defaultMin;
					params.max = defaultMax;
				}

				params.price_range =
				price_range.attr('data-action') == 'true' ? true : false;
			}

			return params;
		}

		/**
		 * Pagination
		 * @param {*} pages
		 * @param     offset
		 */
		function pagination_html(pagination_markup) {
			let pagination 	= $('.naviation');
			let $footer 	= $('.pagination-footer');
			let $inside 	= $footer.find('.showing');

			if ($inside.length > 0) {
				$footer.addClass('two-section').removeClass('one-section');
			} else {
				$footer.addClass('one-section').removeClass('two-section');
			}

			pagination.html(pagination_markup);
			$('.products-wrap').find('.naviation li:not(.disabled)').on('click', function () {
				let load_more = false;
				let _this = $(this);

				// Check if button is disabled
				if (_this.hasClass('disabled')) {
					return false;
				}

				// Check for invalid page data
				let offset = _this.data('page');
				if (offset === 0 || offset === '#' || !offset) {
					return false;
				}

				if (_this.hasClass('load-more')) {
					load_more = true;
				}

				get_products({offset: offset, load_more: load_more});
			});

			// Explicitly prevent clicks on disabled pagination buttons
			$('.products-wrap').find('.naviation li.disabled').on('click', function (e) {
				e.preventDefault();
				e.stopPropagation();
				e.stopImmediatePropagation();
				return false;
			});
		}

		/**
		 * Disable item
		 * @param {*} disable_terms
		 * @param     terms
		 */
		function disable_items(terms) {
			$('.param-box div, .fp-attr-item').removeClass('disable');
			$.each(terms, function (key, value) {
				if (value?.length > 0) {
					for (let index = 0; index < value.length; index++) {
						$(
							'.radio-item[data-term_id=' + value[index] + '],' +
							'.size-item[data-term_id=' + value[index] + '],' +
							'.fp-attr-item[data-term_id=' + value[index] + ']'
						).addClass('disable');
					}
				}
			});
		}

		/**
		 * List Grid Switcher
		 */
		const params = { list: $('.product-list'), grid: $('.product-grid') };
		list_grid_view(params);
		function list_grid_view(params) {
			$('.prods-list-view').css('display', 'none');
			params.list.on('click', function () {
				$('.prods-grid-view').removeClass('active').fadeOut();
				$('.prods-list-view').addClass('active').fadeIn();

				$('.sort-bar .product-grid').removeClass('active');
				$('.sort-bar .product-list').addClass('active');

				$('.wp-list-view.tab-item').fadeOut();
			});
			params.grid.on('click', function () {
				$('.prods-grid-view').addClass('active').fadeIn();
				$('.prods-list-view').removeClass('active').fadeOut();

				$('.sort-bar .product-grid').addClass('active');
				$('.sort-bar .product-list').removeClass('active');

				$('.wp-list-view.tab-item').fadeIn();
			});
		}

		/**
		 *
		 * @param {*} $this
		 */
		if ($('ul.ratings').length > 0) {
			ratings();
		}
		function ratings() {
			$('ul.ratings').on('click', 'li', function () {
				const $this = $(this);
				$(this).addClass('active').siblings().removeClass('active');
				$('.rating-label').html('').html($(this).html());
				$('ul.ratings').attr('id', $this.data('star'));
				// Only auto-filter if apply button mode is disabled
				if (!isApplyMode) {
					get_products();
				} else {
					// In apply mode, just update the selected filter tags
					show_selected_data(selected_param({}));
				}
				// reset block
				reset_block($this, $this.closest('.panel') );
			});
		}

		/**
		 * reset
		 * @param     $parent
		 * @param {*} $this
		 * @param     clear_all
		 * @param     action
		 */
		function reset_block($parent, $this, clear_all = false, action = '') {

			if ( $this.find('.filter-tab-pane').length > 0 ) {
				$('.filter-top').addClass('d-none');
				return;
			}

			const reset_button = $this.find('.reset');

			if (action == '') {
				if (reset_button.hasClass('d-none')) {
					reset_button.removeClass('d-none');
				}
				reset_button.fadeIn();
			}
			reset_button.on('click', function () {
				section_reset(
					$parent,
					$this,
					(clear_all = false),
					(action = '')
				);
			});
		}

		function section_reset($parent, $this, clear_all = false, action = '') {
			const reset_button = $this.find('.reset');
			if ($this.find('ul').hasClass('ratings')) {
				let label = $('.rating-label');
				$this.find('ul').attr('id', '');
				$('.ratings li').removeClass('rating_disable');
				label.html('').html(label.data('rating_label'));
			}
			if ($parent.hasClass('ratings')) {
				$parent.attr('id', '');
				$('.ratings li').removeClass('rating_disable');
				$('.rating-label').html('Any Rating');
			} else if ($parent.hasClass('range-slider')) {
				$parent.attr('data-action', false);
				const min = $parent.data('min');
				const max = $parent.data('max');
				$parent.val(min + ',' + max);
				if ($parent.customSetValue) {
					$parent.customSetValue(min + ',' + max);
				}
				$(document).trigger('filterplus:price-reset');
			} else if ($parent.hasClass('sidebar-input')) {
				$parent.val('');
			} else {
				$parent.removeClass('active');
				// FIX: Also uncheck radio inputs when resetting
				if ( typeof $parent.attr('type') !== 'undefined' && $parent.attr('type') !== 'select' ) {
					$parent.prop('checked', false);
				} else {
					let list_input_type = $parent.find('input').attr('type');
					if (list_input_type !== 'undefined' && (list_input_type == 'checkbox' || list_input_type == 'radio')) {
						$parent.find('input').prop('checked', false);
						// For radio: also remove active from all siblings
						if (list_input_type == 'radio') {
							$parent.siblings('li').removeClass('active');
							$parent.siblings('li').find('input[type="radio"]').prop('checked', false);
						}
					}
					$parent.val('');
					let niceSelect = $('.nice-select');
					$(".custom-field option:eq(0)").prop("selected", true);
					if (niceSelect.length > 0) {
						$('select').niceSelect('update');
					}
				}
			}
			if (isApplyMode && $parent.hasClass('range-slider')) {
				// Apply button mode: the price is filtered when Apply is clicked.
				show_selected_data(selected_param({}));
			} else if (!clear_all) {
				get_products();
			}
			reset_button.fadeOut();
		}

		/**
		 * Get tags
		 * @param selected
		 * @return
		 */
		function get_tags(selected = false) {
			const obj = {};
			const attribute = $('.param-box');
			if (attribute.length > 0) {
				attribute.each(function (i, value) {
					if (typeof value === 'undefined') {
						return;
					}
					const label = $(value)
						.parents('.sidebar-row')
						.find('.sidebar-label')
						.text();
					// Only elements that carry a term: wrappers have no taxonomy data.
					const single_attr = $(value).find('div[data-taxonomy], option.fp-attr-item');
					const active_tag = $(
						'.active[data-taxonomy="' +
							single_attr.data('taxonomy') +
							'"]'
					);
					// Checkbox attribute layout: several terms can be active at once.
					const multi_attr = active_tag.filter('.fp-attr-item');
					if (!selected) {
						obj[single_attr.data('taxonomy')] = single_attr
							.map(function () {
								return $(this).data('term_id');
							})
							.get();
					} else if (selected == 'name' || selected == 'slug' || selected == 'seo_taxonomy' ) {
						if (typeof active_tag.data('term_id') === 'undefined') {
							return;
						}
						let property_name = selected == 'seo_taxonomy' ? label : active_tag.data('taxonomy');

						if (multi_attr.length > 0) {
							obj[property_name] = multi_attr
								.map(function () {
									return selected == 'name' ? $.trim($(this).text()) : $(this).data('slug');
								})
								.get()
								.join(', ');
						} else if (selected == 'name') {
							if (active_tag.data('taxonomy') == 'pa_color' || active_tag.hasClass('size-item')) {
								obj[property_name] = active_tag.data('name');
							} else {
								obj[property_name] = active_tag.text();
							}
						} else {
							obj[property_name] = active_tag.data('slug');
						}

					} else if (multi_attr.length > 1) {
						obj[single_attr.data('taxonomy')] = multi_attr
							.map(function () {
								return $(this).data('term_id');
							})
							.get();
					} else if (active_tag.data('term_id')) {
						obj[single_attr.data('taxonomy')] =
							active_tag.data('term_id');
					}
				});
			}
			if (!selected && $('.category-list').length > 0) {
				obj.product_cat = $('.category-list li.active')
					.map(function () {
						return $(this).data('cat_id');
					})
					.get();
			}

			return obj;
		}

		/**
		 * Clear all
		 */
		const clear_filter = '.selected-filter .clear-filter';
		const filter_tag = '.selected-filter .filter-tag';
		const clean_block = [
			clear_filter,
			filter_tag,
			'.title-and-clean-area .clear_all',
		];
		clean_block.forEach((element) => {
			$(document).on('click', element, function (e) {
				e.preventDefault();
				const $this = $(this);
				const parent = '';
				if ($this.hasClass('fp-brand-tag') || $this.hasClass('fp-date-tag') || $this.hasClass('fp-num-tag') || $this.hasClass('fp-star-tag')) {
					return; // handled by their own handlers
				}
				if (element == filter_tag) {
					const node = $this.data('node');
					let cursor = $(node);
					let parent = cursor.parents('.sidebar-row');
					$this.find('.filter-tag').remove();
					if (node == 'taxonomy') {
						filterplus_attr_clear($(`.fp-attr-list[data-attribute="${$this.data('term_value')}"]`));
						parent = $(
							`div[data-taxonomy="${$this.data('term_value')}"]`
						).parent('.param-box');
						cursor = $(
							`div[data-taxonomy="${$this.data('term_value')}"]`
						);
					}
					if (
						node == 'on_sale' ||
						node == 'stock' ||
						node == 'custom-field'
					) {
						if (
							$(`.${node} input[type='checkbox']`).is(':checked')
						) {
							$(`.${node} input[type='checkbox']`).prop(
								'checked',
								false
							);
						}
						parent = $(`.${node}`).parent('.param-box');
						cursor = $(`.${node}`);
					} else {
						cursor.parents('.sidebar-row');
					}

					cursor.closest('.reset').fadeOut();

					if ($(filter_tag).length == 0) {
						$(clear_filter).remove();
					}
					section_reset(cursor, parent, false, 'filter-tag');
				} else {
					clear_all($this);
				}
			});
		});

		function clear_all(element = $('.clear_all'), action = '') {
			const clear_all = element;

			if (clear_all.length > 0) {
				// reset block
				const sidebar = $('.sidebar-row');
				const param_box = $('.param-box');
				const ratings = $('.ratings');
				const category = $('.category-list li');
				const search = $('.sidebar-input');
				const price_range = $('.range-slider');

				category.removeClass('active');
				$('.fp-brand-list .fp-brand-item').removeClass('active');
				$('.fp-brand-list .fp-brand-input').prop('checked', false);
				filterplus_attr_clear($('.fp-attr-list'));
				search.val('');
				param_box.find('.radio-item,.size-item').removeClass('active');
				param_box.find('.color-item').removeClass('active');

				if (ratings.length > 0) {
					ratings.attr('id', '');
					const rating_label = $('.rating-label');
					rating_label.html(rating_label.data('rating_label'));
					$('.ratings li').removeClass('rating_disable');
				}
				if (price_range.length > 0) {
					price_range.attr('data-action', false);
					price_range.val(price_range.data('min') + ',' + price_range.data('max'));
					$(document).trigger('filterplus:price-reset');
				}
				$('input[type=checkbox]').removeAttr('checked');
				$('.fp-date-range input').val('');
				$('.fp-date-clear').prop('hidden', true);
				clear_custom_ranges();
				// FIX: Also uncheck radio inputs on clear all
				$('input[type=radio]').prop('checked', false);
				sidebar.find('.reset').fadeOut();

				if (action == '') {
					get_products({ default_call: true });
				} else {
					get_products();
				}
			}
		}

		/**
		 * Slider
		 */
		// Accordion state comes from the panel's real visibility, so open
		// sections show the "up" (collapse) arrow and closed ones the "down"
		// (expand) arrow — on load and after every toggle.
		function sidebar_panel($handle) {
			// .dropdown-box too — Stock's box has no .panel class.
			return $handle.parent().find('.panel, .dropdown-box').first();
		}
		function sidebar_panel_is_open($panel) {
			return $panel.length && !$panel.hasClass('d-none') && $panel.css('display') !== 'none';
		}
		function sidebar_sync_arrows($handle, isOpen) {
			$handle.find('.down-arrow').toggle(!isOpen);
			$handle.find('.up-arrow').toggle(!!isOpen);
			$handle.toggleClass('open', !!isOpen).toggleClass('closed', !isOpen)
				.attr('aria-expanded', isOpen ? 'true' : 'false');
		}
		$('.heading-wrap, .dropdown-label').each(function () {
			const $handle = $(this);
			sidebar_sync_arrows($handle, sidebar_panel_is_open(sidebar_panel($handle)));
		});
		sidebar_slider($('.heading-wrap'));
		sidebar_slider($('.dropdown-label'));
		function sidebar_slider($handle) {
			$handle.on('click', function () {
				let headingWrap = $(this).closest('.heading-wrap');
				if (headingWrap.length === 0) {
					headingWrap = $(this).closest('.dropdown-label');
				}
				const panel = sidebar_panel(headingWrap);
				if (!panel.length) {
					return;
				}
				const willOpen = !sidebar_panel_is_open(panel);
				sidebar_sync_arrows(headingWrap, willOpen);

				panel.stop(true, true);
				if (willOpen) {
					if (panel.hasClass('d-none')) {
						panel.hide().removeClass('d-none');
					}
					panel.slideDown(300);
				} else {
					panel.slideUp(300);
				}
			});
		}

		/**
		 * Sorting
		 */
		sorting();
		function sorting() {
			const filter_by = $('#filter-sort-by');
			filter_by.on('change', function () {
				// Only auto-filter if apply button mode is disabled
				if (!isApplyMode) {
					get_products();
				}
			});
		}

		mobile_filter_slide();
		function mobile_filter_slide() {
			const $sidebarAndWrapper = $('.shop-sidebar');
			const animationDuration = 350; // ms

			$('.filter-mb-search,.filter-bar-mb-search').on('click', function (e) {
				e.stopPropagation();

				if (!$sidebarAndWrapper.hasClass('active-sidebar')) {
					$sidebarAndWrapper.css('left:100%; opacity: 1;');
					$sidebarAndWrapper.addClass('active-sidebar').stop(true, true).animate({ left: 0, opacity: 1 }, animationDuration);
				} else {
					$sidebarAndWrapper.css('left: -100%; opacity: 0;');
					$sidebarAndWrapper.removeClass('active-sidebar').stop(true, true).animate({ left: '-100%', opacity: 0 }, animationDuration);
				}
			});
			$('.side-cart-close').click(function (e) {
				$sidebarAndWrapper.removeClass('active-sidebar').stop(true, true).animate({ left: '-100%', opacity: 0 }, animationDuration);
			});

			$('body,html').click(function (e) {
				const container = $sidebarAndWrapper.filter('.active-sidebar');
				if (
					container.length &&
					!container.is(e.target) &&
					container.has(e.target).length === 0
				) {
					container.removeClass('active-sidebar').stop(true, true).animate({ left: '-100%', opacity: 0 }, animationDuration);
				}
			});
			// Ensure sidebar is hidden initially on mobile
			if ($(window).width() < 700) {
				$sidebarAndWrapper.css({ left: '-100%', opacity: 0 });
			} else {
				$sidebarAndWrapper.css({ left: '0%', opacity: 1 });
			}
		}

		// watch window resize
		$(window).on('resize', function() {
			resize();
		});
		// Resize window
		function resize() {
			if ($(window).width() < 700) {
				$('.sidebar-label').addClass('closed');
			}
		}

		/**
		 * Filter Reset Button - Reset all filters
		 */
		$(document).on('click', '.filter-reset-btn', function(e) {
			e.preventDefault();
			e.stopPropagation();

			// Reset all filters
			const sidebar = $('.sidebar-row');
			const param_box = $('.param-box');
			const ratings = $('.ratings');
			const category = $('.category-list li');
			const search = $('.sidebar-input');
			const price_range = $('.range-slider');

			// Remove active states
			category.removeClass('active');
			category.find('input[type="checkbox"]').prop('checked', false);
			// FIX: Also reset radio inputs
			category.find('input[type="radio"]').prop('checked', false);

			// Clear search
			search.val('');
			$('.fp-date-range input').val('');
			$('.fp-date-clear').prop('hidden', true);
			clear_custom_ranges();

			// Reset attribute/tag selections
			param_box.find('.radio-item,.size-item').removeClass('active');
			param_box.find('.color-item').removeClass('active');
			param_box.find('input[type="checkbox"]').prop('checked', false);

			// Reset ratings
			if (ratings.length > 0) {
				ratings.attr('id', '');
				const rating_label = $('.rating-label');
				rating_label.html(rating_label.data('rating_label'));
				$('.ratings li').removeClass('rating_disable active');
			}

			// Reset price range
			if (price_range.length > 0) {
				const minPrice = price_range.data('min');
				const maxPrice = price_range.data('max');
				price_range.attr('data-action', false);
				price_range.val(minPrice + ',' + maxPrice);
				$(document).trigger('filterplus:price-reset');
				if ($('.input-min').length > 0) {
					$('.input-min').val(minPrice);
					$('.input-max').val(maxPrice);
				}
			}

			// Reset attribute filter (checkbox / radio / dropdown)
			filterplus_attr_clear($('.fp-attr-list'));

			// Reset brand filter
			$('.fp-brand-list .fp-brand-item').removeClass('active');

			// Uncheck all checkboxes and radio buttons
			$('input[type=checkbox]').prop('checked', false);
			$('input[type=radio]').prop('checked', false);

			// Hide reset buttons
			sidebar.find('.reset').fadeOut();

			// Clear selected filter tags
			$('.selected-filter').html('');

			// Reload products with default settings
			get_products({ default_call: true });
		});

		/**
		 * Filter Apply Button - Trigger filtering
		 */
		$(document).on('click', '.filter-apply-btn', function(e) {
			e.preventDefault();
			e.stopPropagation();

			// Ensure price range data-action is set if price has changed from default
			const price_range = $('.range-slider');
			if (price_range.length > 0) {
				const currentPrices = price_range.val().split(',');
				const minPrice = price_range.data('min');
				const maxPrice = price_range.data('max');

				// If price has changed from default, set data-action to true
				if (currentPrices[0] != minPrice || currentPrices[1] != maxPrice) {
					price_range.attr('data-action', 'true');
				}
			}

			// Trigger product filtering with current selections
			get_products();
		});

		// Sales and stock reset links are visible only when a checkbox is selected.
		$('.sidebar-row .param-box').each(function () {
			const $paramBox = $(this);
			const $reset = $paramBox.children('.reset');
			if ( !$reset.length || !$paramBox.find('input[type="checkbox"]').length ) {
				return;
			}

			const hasChecked = $paramBox.find('input[type="checkbox"]:checked').length > 0;
			$reset.toggleClass('d-none', !hasChecked).toggle(hasChecked);
		});

	});
})(jQuery);

function not_masonry(params, masonry_style, template) {
	let $html = '';
	if ( masonry_style == 'yes' ) {
		if ( ( params?.filter_type !== 'product' && template == '2' ) ) {
			$html = '';
		} else if ( ( params?.filter_type == 'product' && template == '2' ) ) {
			$html = '<div class="grid-sizer"></div><div class="gutter-sizer"></div>';
		} else {
			$html = '<div class="grid-sizer"></div><div class="gutter-sizer"></div>';
		}
	}
	return $html;
}
