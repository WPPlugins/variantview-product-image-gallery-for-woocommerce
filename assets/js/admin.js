(function ($) {
  'use strict';
  $.techbella_variation_images = {
    init: function () {

      $('#woocommerce-product-data').on('woocommerce_variations_loaded', function () {
        $('.techbella-onload').techbella_reload_script();
      });

      $('#variable_product_options').on('woocommerce_variations_added', function () {
        $('.techbella-onload').techbella_reload_script();
      });

    },


  };
  $.techbella_variation_images.init();


})(jQuery);

// Other code using $ as an alias to the other library