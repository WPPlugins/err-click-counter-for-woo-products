jQuery(document).ready(function($) {

    // Helper: parse and validate a positive integer product ID
    function parseProductId(rawId) {
        var parsed = parseInt(rawId, 10);
        return (isNaN(parsed) || parsed <= 0) ? 0 : parsed;
    }

    // Helper: allow only safe http/https URLs for external product navigation
    function getSafeExternalUrl(rawUrl) {
        if (!rawUrl || rawUrl === '#') {
            return '';
        }

        try {
            var parsed = new URL(rawUrl, window.location.origin);
            if (parsed.protocol === 'http:' || parsed.protocol === 'https:') {
                return parsed.href;
            }
        } catch (err) {
            return '';
        }

        return '';
    }

    // Helper: update display element counter in DOM
    function updateCounterDisplay(productId, newCount) {
        var safeProductId = parseProductId(productId);
        if (!safeProductId) {
            return;
        }

        var $displayElement = $('.err-click-count-display[data-product-id="' + safeProductId + '"]');
        if ($displayElement.length) {
            var labelPrefix = $displayElement.data('label-prefix');
            if (typeof labelPrefix === 'undefined' || labelPrefix === '') {
                var currentText = $displayElement.text().trim();
                var match = currentText.match(/^(.*[:\s])\d+$/);
                if (match && match[1]) {
                    labelPrefix = match[1];
                } else {
                    labelPrefix = 'Clicks: ';
                }
            }

            if (typeof newCount === 'number' && isFinite(newCount) && newCount >= 0) {
                $displayElement.text(labelPrefix + Math.floor(newCount));
            } else {
                // Increment existing displayed value by 1
                var text = $displayElement.text().trim();
                var numMatch = text.match(/(\d+)$/);
                var currentVal = numMatch ? parseInt(numMatch[1], 10) : 0;
                $displayElement.text(labelPrefix + (currentVal + 1));
            }
        }
    }

    // 1. External / Affiliate product clicks
    $('body').on('click', 'a.product_type_external, .product_type_external, .single_add_to_cart_button', function(e) {
        var $button = $(this);
        var $form = $button.closest('form.cart');
        
        // Determine if this is an external/affiliate product button
        var isExternal = false;
        if ($button.hasClass('product_type_external') || $button.is('a.product_type_external') || $button.closest('.product_type_external').length) {
            isExternal = true;
        } else if ($form.length && $form.attr('method') && $form.attr('method').toLowerCase() === 'get') {
            isExternal = true;
        } else if ($('.err-click-count-display[data-product-type="external"]').length > 0) {
            isExternal = true;
        }

        if (!isExternal) {
            // Normal WooCommerce product (Simple, Variable, Grouped):
            // Standard form submit will be handled by server-side `woocommerce_add_to_cart` hook.
            return;
        }

        // It is an External product
        var productId = $button.data('product_id');

        if (!productId && $form.length) {
            productId = $form.data('product_id');
            if (!productId) {
                var $idInput = $form.find('input[name="product_id"], input[name="add-to-cart"], input[name="download_product_id"]');
                if ($idInput.length) {
                    productId = $idInput.val();
                }
            }
        }

        if (!productId) {
            var $display = $('.err-click-count-display[data-product-id]');
            if ($display.length) {
                productId = $display.data('product-id');
            } else if ($('body').hasClass('single-product')) {
                var bodyClasses = $('body').attr('class');
                if (bodyClasses) {
                    var classList = bodyClasses.split(/\s+/);
                    for (var i = 0; i < classList.length; i++) {
                        if (classList[i].startsWith('postid-')) {
                            productId = classList[i].substring('postid-'.length);
                            break;
                        }
                    }
                }
            }
        }

        productId = parseProductId(productId);
        if (!productId) {
            return;
        }

        // Get target URL for external product
        var targetUrl = '';
        if ($form.length && $form.attr('action')) {
            targetUrl = $form.attr('action').trim();
        } else if ($button.is('a') && $button.attr('href')) {
            targetUrl = $button.attr('href').trim();
        }

        var targetAttr = $button.attr('target') || ($form.length ? $form.attr('target') : '') || '';

        // Prevent default GET form submission / navigation so page does not reload to '#' or '?'
        e.preventDefault();

        // Optimistic UI update: immediately increment the display counter
        updateCounterDisplay(productId);

        // Send AJAX increment request to server
        if (typeof ErrClickCounter !== 'undefined' && ErrClickCounter.ajax_url && ErrClickCounter.nonce) {
            var postData = {
                action: 'errplugin_increment_click_count',
                product_id: productId,
                nonce: ErrClickCounter.nonce
            };

            // Use fetch with keepalive if supported, or $.ajax
            if (window.fetch) {
                var formData = new URLSearchParams();
                for (var key in postData) {
                    if (postData.hasOwnProperty(key)) {
                        formData.append(key, postData[key]);
                    }
                }

                fetch(ErrClickCounter.ajax_url, {
                    method: 'POST',
                    body: formData,
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    }
                }).then(function(response) {
                    return response.json();
                }).then(function(res) {
                    if (res && res.success && res.data && typeof res.data.new_count === 'number') {
                        updateCounterDisplay(productId, res.data.new_count);
                    }
                }).catch(function(err) {
                    console.log('Error recording external click:', err);
                });
            } else {
                $.ajax({
                    url: ErrClickCounter.ajax_url,
                    type: 'POST',
                    data: postData,
                    success: function(response) {
                        if (response && response.success && response.data && typeof response.data.new_count === 'number') {
                            updateCounterDisplay(productId, response.data.new_count);
                        }
                    }
                });
            }
        }

        // Handle navigation to external URL only for safe http/https schemes
        var safeUrl = getSafeExternalUrl(targetUrl);
        if (safeUrl) {
            if (targetAttr === '_blank') {
                window.open(safeUrl, '_blank', 'noopener,noreferrer');
            } else {
                setTimeout(function() {
                    window.location.href = safeUrl;
                }, 100);
            }
        }
    });

    // 2. WooCommerce AJAX Add-To-Cart: listen to WooCommerce added_to_cart trigger
    $(document.body).on('added_to_cart', function(event, fragments, cart_hash, $button) {
        var productId;

        if ($button && $button.length) {
            productId = $button.data('product_id');
            if (!productId) {
                var $form = $button.closest('form.cart');
                if ($form.length) {
                    productId = $form.data('product_id') || $form.find('input[name="product_id"], input[name="add-to-cart"]').val();
                }
            }
        }

        if (!productId && $('body').hasClass('single-product')) {
            var $display = $('.err-click-count-display[data-product-id]');
            if ($display.length) {
                productId = $display.data('product-id');
            }
        }

        productId = parseProductId(productId);
        if (productId) {
            updateCounterDisplay(productId);
        }
    });

});