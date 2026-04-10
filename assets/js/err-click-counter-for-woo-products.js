jQuery(document).ready(function($) {

    $('body').on('click', 'a.product_type_external, .single_add_to_cart_button, .add_to_cart_button', function(e) {
        var $button = $(this);

        var productId;

        // Priority 1: Get from the data-product_id attribute of the button (MOST IMPORTANT for home/shop)
        productId = $button.data('product_id');

        // Priority 2: If it is a <button> and there is no data-product_id, try looking in the form that contains it
        if (!productId && $button.is('button')) {
            var $productForm = $button.closest('form.cart');

            if ($productForm.length) {
                productId = $productForm.data('product_id');

                if (!productId) {
                    var $idInput = $productForm.find('input[name="product_id"], input[name="add-to-cart"], input[name="download_product_id"]');
                    if ($idInput.length) {
                        productId = $idInput.val();
                    }
                }
            }
        }
        
        // Priority 3: Fallback mechanism for single product page (if the above fails AND you are on a single page)
        if (!productId && $('body').hasClass('single-product')) {
            const bodyClasses = $('body').attr('class');

            if (bodyClasses) {
                const classList = bodyClasses.split(/\s+/);

                for (const cls of classList) {

                    if (cls.startsWith('postid-')) {
                        productId = cls.substring('postid-'.length);
                        break;
                    }
                }

            }
        }

        if (productId) {
            console.log('Clicks button clicked. Product ID:', productId, 'Page is single product:', $('body').hasClass('single-product')); // Debug
            
            if (typeof ErrClickCounter === 'undefined' || !ErrClickCounter.ajax_url || !ErrClickCounter.nonce) {
                return;
            }

            $.ajax({
                url: ErrClickCounter.ajax_url,
                type: 'POST',
                data: {
                    action: 'errplugin_increment_click_count',
                    product_id: productId,
                    nonce: ErrClickCounter.nonce
                },

                success: function(response) {
                    if (response.success && response.data && typeof response.data.new_count !== 'undefined') {
                        console.log('Count updated for product ' + productId + '. New count: ' + response.data.new_count);  // Debug

                        var $displayElement = $('.err-click-count-display[data-product-id="' + productId + '"]');
                        if ($displayElement.length) {
                            var labelPrefix = $displayElement.data('label-prefix');
                            if (typeof labelPrefix === 'undefined' || labelPrefix === '') {
                                var currentText = $displayElement.text().trim();
                                var match = currentText.match(/(.*[:\s])\d+$/);
                                if (match && match[1]) {
                                    labelPrefix = match[1].trim() + ' ';
                                } else {
                                    labelPrefix = 'Clicks: ';
                                }
                            }
                            $displayElement.text(labelPrefix + response.data.new_count);
                        }
                    }
                },

                error: function(errorThrown) {
                    console.log('AJAX error updating clicks count:', errorThrown);  // Debug
                }

            });

        } else {
            console.log('Could not determine Product ID for this clicks button. Page is single product:', $('body').hasClass('single-product'));  // Debug
        }
    });
});