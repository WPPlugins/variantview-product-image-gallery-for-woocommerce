(function ($) {
	'use strict';

	var i18n = techbella_js_data.i18n || {};
	// Visitors who asked their system for less motion do not get autoplay.
	var reducedMotion = !!window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// Arrow of the main image: not a <button>, so theme button styles do not change how it looks.
	function mainArrow(classes, label) {
		return $('<i role="button"></i>').addClass(classes).attr('aria-label', label)[0].outerHTML;
	}

	function thumbArrow(classes, label) {
		return $('<button type="button"></button>').addClass(classes).attr('aria-label', label).text(label)[0].outerHTML;
	}

	// Links and buttons of hidden slides must not take the keyboard focus.
	function syncFocus() {
		// Slick removes the tabindex of its arrows when it starts.
		$('.techbella-for i.slick-arrow').attr('tabindex', '0');
		$('.techbella-for.slick-initialized, .techbella-nav.slick-initialized').find('.slick-slide').each(function () {
			var hidden = $(this).attr('aria-hidden') === 'true';
			$(this).find('a, button').addBack('a, button').each(function () {
				if (hidden) {
					$(this).attr('tabindex', '-1');
				} else {
					$(this).removeAttr('tabindex');
				}
			});
		});
	}

	$(document).on('keydown', '.techbella-for i.slick-arrow', function (e) {
		if (e.key === 'Enter' || e.key === ' ') {
			e.preventDefault();
			$(this).trigger('click');
		}
	});
	$(document).on('afterChange', '.techbella-for, .techbella-nav', syncFocus);

	var techbella_product_gallery_slider = {

		animation: (techbella_js_data.slider_animation == 'true') ? true : false,
		adaptiveHeight: (techbella_js_data.slider_adaptiveHeight == 'true') ? true : false,
		dots: (techbella_js_data.slider_dots == 'true') ? true : false,
		rtl: (techbella_js_data.slider_rtl == 'true') ? true : false,
		infinity: (techbella_js_data.slider_infinity == 'true') ? true : false,
		dragging: (techbella_js_data.slider_dragging == 'true') ? true : false,
		nav: (techbella_js_data.slider_nav == 'true') ? true : false,
		autoplay: (techbella_js_data.slider_autoplay == 'true') ? true : false,
		OnHover: (techbella_js_data.slider_autoplay_pause_on_hover == 'true') ? true : false,
		variableWidth: (techbella_js_data.variableWidth == 1) ? true : false,
		centerMode: (techbella_js_data.centerMode == 1) ? true : false,
		thumb_to_show: parseInt(techbella_js_data.thumb_to_show),
		remove_srcset: (techbella_js_data.slider_img_srcset == 0) ? true : false,
		thumbnails_nav: (techbella_js_data.thumbnails_nav == 1) ? true : false,
		// Pending variation rebuild timer and the id of the latest variation request (older ones are ignored).
		pendingTimer: null,
		requestId: 0,


		slick: function () {

			// Only set up galleries that are not running yet: calling slick twice on one gallery breaks it.
			$('.techbella-nav').not('.slick-initialized').slick({
				slidesToShow: techbella_product_gallery_slider.thumb_to_show,
				slidesToScroll: parseInt(techbella_js_data.thumb_scroll_by),
				rtl: techbella_product_gallery_slider.rtl,
				arrows: techbella_product_gallery_slider.thumbnails_nav,
				prevArrow: thumbArrow('slick-prev', i18n.prev),
				nextArrow: thumbArrow('slick-next', i18n.next),
				speed: techbella_js_data.thumbnail_animation_speed,
				infinite: techbella_product_gallery_slider.infinity,
				focusOnSelect: true,
				asNavFor: '.techbella-for',
				variableWidth: techbella_product_gallery_slider.variableWidth,// $variableWidth
				centerMode: techbella_product_gallery_slider.centerMode,// $centerMode
				vertical: false,
				verticalSwiping: false,

				responsive: [

					{
						breakpoint: 1025,
						settings: {
							variableWidth: false,
							vertical: false,
							verticalSwiping: false,
							rtl: techbella_product_gallery_slider.rtl,
							slidesToShow: parseInt(techbella_js_data.thumbnails_tabs_thumb_to_show),
							slidesToScroll: parseInt(techbella_js_data.thumbnails_tabs_thumb_scroll_by),
							// Slick always scrolls by one when swipeToSlide is on.
							swipeToSlide: parseInt(techbella_js_data.thumbnails_tabs_thumb_scroll_by) < 2,

						}
					},

					{
						breakpoint: 768,
						settings: {
							variableWidth: false,
							vertical: false,
							verticalSwiping: false,
							rtl: techbella_product_gallery_slider.rtl,
							slidesToShow: parseInt(techbella_js_data.thumbnails_mobile_thumb_to_show),
							slidesToScroll: parseInt(techbella_js_data.thumbnails_mobile_thumb_scroll_by),
							// Slick always scrolls by one when swipeToSlide is on.
							swipeToSlide: parseInt(techbella_js_data.thumbnails_mobile_thumb_scroll_by) < 2,
						}
					}

				]

			});
			$('.techbella-for').not('.slick-initialized').slick({

				fade: techbella_product_gallery_slider.animation,
				asNavFor: '.techbella-nav',
				adaptiveHeight: techbella_product_gallery_slider.adaptiveHeight,
				dots: techbella_product_gallery_slider.dots,
				dotsClass: 'slick-dots techbella-dots',
				focusOnSelect: false,
				rtl: techbella_product_gallery_slider.rtl,
				infinite: techbella_product_gallery_slider.infinity,
				draggable: techbella_product_gallery_slider.dragging,
				arrows: techbella_product_gallery_slider.nav,
				prevArrow: mainArrow('techbella-arrow-prev', i18n.prev),
				nextArrow: mainArrow('techbella-arrow-next', i18n.next),
				speed: techbella_js_data.slider_animation_speed,
				autoplay: techbella_product_gallery_slider.autoplay && !reducedMotion,
				pauseOnHover: techbella_product_gallery_slider.OnHover,
				pauseOnDotsHover: techbella_product_gallery_slider.OnHover,
				autoplaySpeed: techbella_js_data.slider_autoplay_time,
			});



		},
		lightBox: function () {
			if (typeof $.fn.fancybox == 'function') {
				$.fancybox.defaults = $.extend(true, {}, $.fancybox.defaults, {
					// Lightbox toolbar: zoom, slideshow, fullscreen, close.
					buttons: (techbella_js_data.zoom == 1) ? ['zoom', 'slideShow', 'fullScreen', 'close'] : ['slideShow', 'fullScreen', 'close'],
					// Zoom switched off: clicking the lightbox image must not zoom it either.
					clickContent: (techbella_js_data.zoom == 1) ? function (current) { return current.type === 'image' ? 'zoom' : false; } : false,
					dblclickContent: false,
					thumbs: false,
					afterShow: function (instance, current) {

						current.opts.$orig.closest(".slick-initialized").slick('slickGoTo', parseInt(current.index), true);
					}

				});

				// Assign (not merge) so the default toolbar buttons never get mixed into ours.
				$.fancybox.defaults.buttons = (techbella_js_data.zoom == 1) ? ['zoom', 'slideShow', 'fullScreen', 'close'] : ['slideShow', 'fullScreen', 'close'];

				var selector = '.techbella-for .slick-slide:not(.slick-cloned) a';

				// Skip cloned elements
				$().fancybox({
					selector: selector,
					backFocus: false,
				});

				// Attach custom click event on cloned elements, 
				// trigger click event on corresponding link
				$(document).off('click.techbellaClone').on('click.techbellaClone', '.slick-cloned a', function (e) {
					$(selector)
						.eq(($(e.currentTarget).attr("data-slick-index") || 0) % $(selector).length)
						.trigger("click.fb-start", {
							$trigger: $(this)
						});
					return false;
				});

			}
		},
		misc: function () {
			syncFocus();
			$('.techbella-wrapper').hide();
			$('.techbella-wrapper').css("opacity", "1");
			$('.techbella-wrapper').show();

			// Variation Data

			var get_thumb_first = $(document).find('.gallery_thumbnail_first');
			var get_main_first = $(document).find('.woocommerce-product-gallery__image');
			if (techbella_product_gallery_slider.remove_srcset) {
				get_main_first.find('img').removeAttr('srcset');
			}

			$('.thumbnail_image').each(function (index) {
				$(this).on('click', function () {
					$('.thumbnail_image').removeClass('slick-current');
					$(this).addClass('slick-current');
					$('.woocommerce-product-gallery__lightbox').css({ "display": "none" });
					setTimeout(function () {
						$('.slick-current .woocommerce-product-gallery__lightbox').css({ "display": "block", "opacity": "1" });
						$('.woocommerce-product-gallery__image .woocommerce-product-gallery__lightbox').css({ "display": "block", "opacity": "1" });
					}, 400);

				});
			});

			if (techbella_js_data.zoom == 1) {

				$('.techbella-for img').each(function () {
					$(this).wrap($('<div class="zoomtoo-container"></div>').attr('data-zoom-image', $(this).attr('data-large_image')));
				});

				if (typeof $.fn.zoom == 'function') {

					$('.zoomtoo-container').zoom({

						// Set zoom level from 1 to 5.
						magnify: 1,
						// Set what triggers the zoom. You can choose mouseover, click, grab, toggle.
						on: 'mouseover',
						touch: false
					});
				}
			}

			// Remove SRCSET for Thumbanils
			$('.thumbnail_image img').each(function () {
				if (techbella_product_gallery_slider.remove_srcset) {
					$(this).removeAttr('srcset');
					$(this).removeAttr('sizes');
				}
				$(this).removeAttr('data-thumb_image');
				$(this).removeAttr('data-large_image');
			});
			if (techbella_product_gallery_slider.remove_srcset) {
				$('.techbella-for img').each(function () {
					$(this).removeAttr('srcset');

				});
			}

			function ZoomIconApperce() {
				setTimeout(function () {
					$('.woocommerce-product-gallery__lightbox').css({ "display": "block", "opacity": "1" });

				}, 500);

			}

			// On swipe event
			$('.techbella-image').on('swipe', function (event, slick, direction) {
				$('.woocommerce-product-gallery__lightbox').css({ "display": "none" });
				ZoomIconApperce();
			});
			// On edge hit
			$('.techbella-image').on('afterChange', function (event, slick, direction) {
				ZoomIconApperce();
			});
			$('.techbella-image').on('click', '.slick-arrow ,.slick-dots', function () {
				$('.woocommerce-product-gallery__lightbox').css({ "display": "none" });
				ZoomIconApperce();
			});
			$('.techbella-image').on('init', function (event, slick) {
				ZoomIconApperce();
			});
			// if found prettyphoto rel then unbind click
			$(window).on('load', function () {
				$("a.woocommerce-product-gallery__lightbox").attr('rel', ''); // remove prettyphoto
				$("a.woocommerce-product-gallery__lightbox").removeAttr('data-rel'); // remove prettyphoto ("id")	
				$('a.woocommerce-product-gallery__lightbox').unbind('click.prettyphoto');

			});


		},
		// Stop a delayed gallery rebuild and make any variation request still loading out of date.
		cancelPending: function () {
			if (techbella_product_gallery_slider.pendingTimer) {
				clearTimeout(techbella_product_gallery_slider.pendingTimer);
				techbella_product_gallery_slider.pendingTimer = null;
			}
			techbella_product_gallery_slider.requestId++;
		},
		resetImages: function (wrapper, parent) {
			techbella_product_gallery_slider.cancelPending();
			if (!techbella_js_data.variation_data || !techbella_js_data.variation_data[0]) {
				return;
			}
			wrapper.find('.woocommerce-product-gallery').remove();
			parent.prepend(techbella_js_data.variation_data[0]);
			techbella_product_gallery_slider.slick();
			techbella_product_gallery_slider.lightBox();
			techbella_product_gallery_slider.misc();
		},
		variationImage: function () {

			var variation_form = $('.variations_form'),
				i = 'input.variation_id',
				body_wrap = $('body'),
				techbella_variation_list = techbella_js_data.variation_data,
				DivParent = body_wrap.find('.woocommerce-product-gallery').parent();
			variation_form.on('found_variation', function (event, variation) {
				techbella_product_gallery_slider.cancelPending();


				if (techbella_variation_list && techbella_variation_list.hasOwnProperty(variation.variation_id)) {

					body_wrap.find('.woocommerce-product-gallery').remove();
					DivParent.prepend(techbella_variation_list[variation.variation_id]);
					techbella_product_gallery_slider.pendingTimer = setTimeout(function () {
						techbella_product_gallery_slider.pendingTimer = null;
						techbella_product_gallery_slider.slick();
						techbella_product_gallery_slider.lightBox();
						techbella_product_gallery_slider.misc();
					}, 500);


				} else {
					if (techbella_js_data.additional_ajax_trigger == 'if_have_gallery') {

						if (variation.techbella_variation_image_ids) {

							// Set BlockUI on any element
							body_wrap.find('.woocommerce-product-gallery').block({
								message: null,
								overlayCSS: {
									cursor: 'none',
									background: '#fff',
									opacity: 0.6
								}
							});

							techbella_product_gallery_slider.variationAjax(variation.variation_id, body_wrap, DivParent);
						} else {

							if (techbella_js_data.gallery_count > 0 && variation.techbella_variation_image_ids != '') {

								$('.woocommerce-product-gallery__image img.zoomImg').attr('src', variation.image.url);
								$('.techbella-for').slick('slickGoTo', 0);
								$('.techbella-for').slick('refresh');
							} else {
								techbella_product_gallery_slider.variationAjax(variation.variation_id, body_wrap, DivParent);
							}

						}


					} else {
						techbella_product_gallery_slider.variationAjax(variation.variation_id, body_wrap, DivParent);
					}

				}


			})
				// On clicking the reset variation button
				.on('reset_data', function (event) {
					techbella_product_gallery_slider.resetImages(body_wrap, DivParent);

				});

		},
		variationAjax: function ($variation_id, body_wrap, DivParent, isRetry) {
			var requestId = ++techbella_product_gallery_slider.requestId;

			$.ajax({
				url: techbella_js_data.ajax_url,
				type: 'post',
				data: {
					action: 'techbella_variation_ajax',
					nonce: techbella_js_data.ajax_nonce,
					product_id: techbella_js_data.product_id,
					variation_id: $variation_id

				},

				success: function (res) {
					// A newer variation was picked while this one was loading.
					if (requestId !== techbella_product_gallery_slider.requestId) {
						return;
					}

					body_wrap.find('.woocommerce-product-gallery').remove();
					DivParent.prepend(res.data.variation_images);
					techbella_product_gallery_slider.slick();
					techbella_product_gallery_slider.lightBox();
					techbella_product_gallery_slider.misc();

				},
				error: function (xhr) {
					var fresh = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.nonce;
					// The page came from a cache and its security token is too old: try once more with a new one.
					if (fresh && !isRetry && requestId === techbella_product_gallery_slider.requestId) {
						techbella_js_data.ajax_nonce = fresh;
						techbella_product_gallery_slider.variationAjax($variation_id, body_wrap, DivParent, true);
						return;
					}
					// Keep the current gallery usable: remove the loading overlay.
					if ( requestId === techbella_product_gallery_slider.requestId && typeof $.fn.unblock === 'function' ) {
						body_wrap.find('.woocommerce-product-gallery').unblock();
					}
				}
			});
		}

	};
	window.techbella_product_gallery_slider_int = function () {
		techbella_product_gallery_slider.slick();
		techbella_product_gallery_slider.lightBox();
		techbella_product_gallery_slider.misc();
		techbella_product_gallery_slider.variationImage();
	}

	$(document).ready(function () {
		techbella_product_gallery_slider_int();

	});
	//YITH quick view support
	$(document).on('qv_loader_stop', function () {
		techbella_product_gallery_slider_int();
	});



})(jQuery);

