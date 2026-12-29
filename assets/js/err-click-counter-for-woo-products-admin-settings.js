jQuery(document).ready(function($) {
    var popupTimeout;

    /**
     * AJAX pop-up notification function
     * @param {string} message
     * @param {string} type
     */
    function errShowAdminPopup(message, type) {
        var popupId = 'err-ajax-admin-popup';
        var $popup = $('#' + popupId);

        if (!$popup.length) {
            $('body').append('<div id="' + popupId + '"><p></p></div>');
            $popup = $('#' + popupId);
        }

        $popup.find('p').text(message);

        if (type === 'error') {
            $popup.css('background-color', '#dc3232');
        } else if (type === 'info') {
            $popup.css('background-color', '#007cba');
        } else { // success
            $popup.css('background-color', '#00a32a');
        }

        $popup.fadeIn();
        clearTimeout(popupTimeout);
        popupTimeout = setTimeout(function() {
            $popup.fadeOut();
        }, 5000);
    }

    $('#err-click-counter-settings-form').on('submit', function(e) {
        e.preventDefault();

        var $form = $(this);
        var $submitButton = $form.find('input[type="submit"]');
        var originalButtonText = $submitButton.val();

        $submitButton.val(ErrAdminSettings.saving_text || 'Saving...').prop('disabled', true);

        var normalProductLabel = $form.find('#errplugin_normal_product_label').val();
        var labelType = $form.find('#errplugin_label_type').val();

        $.ajax({
            url: ErrAdminSettings.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'errplugin_click_counter_settings_save',
                nonce: ErrAdminSettings.nonce,
                normal_product_label: typeof normalProductLabel === 'string' ? normalProductLabel : '',
                label_type: typeof labelType === 'string' ? labelType : 'clicks'
            },
            success: function(response) {
                if (response && typeof response.success !== 'undefined') {
                    if (response.success) {
                        var message = (response.data && response.data.message) ? response.data.message : ErrAdminSettings.saved_text;
                        var messageType = 'success';
                        if (response.data && response.data.status === 'no_change') {
                             message = (response.data && response.data.message) ? response.data.message : ErrAdminSettings.no_change_text;
                             messageType = 'info';
                        }
                        errShowAdminPopup(message, messageType);
                    } else {
                        var errorMessage = (response.data && response.data.message) ? response.data.message : ErrAdminSettings.error_text;
                        errShowAdminPopup(errorMessage, 'error');
                    }
                } else {
                     errShowAdminPopup(ErrAdminSettings.error_text || 'An unexpected error occurred.', 'error');
                     console.error('Invalid AJAX response:', response);
                }
            },
            error: function(jqXHR, textStatus, errorThrown) {
                var detailedError = ErrAdminSettings.error_text || 'Could not save settings.';
                if (jqXHR.responseJSON && jqXHR.responseJSON.data && jqXHR.responseJSON.data.message) {
                    detailedError = jqXHR.responseJSON.data.message;
                } else if (errorThrown) {
                    detailedError += ' (' + textStatus + ': ' + errorThrown + ')';
                }
                errShowAdminPopup(detailedError, 'error');
                console.error("AJAX Error: ", textStatus, errorThrown, jqXHR.responseText);
            },
            complete: function() {
                $submitButton.val(originalButtonText).prop('disabled', false);
            }
        });
    });
});