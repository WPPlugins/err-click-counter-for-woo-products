jQuery(function($) {
    if (typeof inlineEditPost === 'undefined') {
        return;
    }

    var wpInlineEdit = inlineEditPost.edit;

    inlineEditPost.edit = function(id) {
        wpInlineEdit.apply(this, arguments);

        var postId = 0;
        if (typeof id === 'object') {
            postId = parseInt(this.getId(id), 10);
        } else {
            postId = parseInt(id, 10);
        }

        if (isNaN(postId) || postId <= 0) {
            return;
        }

        var $postRow = $('#post-' + postId);
        var $editRow = $('#edit-' + postId);
        if (!$postRow.length || !$editRow.length) {
            return;
        }

        var $countEl = $postRow.find('.errccfwp-click-count-value');
        var clickCount = 0;

        if ($countEl.length) {
            var rawCount = $countEl.attr('data-click-count');
            var parsedCount = parseInt(rawCount, 10);
            clickCount = (isNaN(parsedCount) || parsedCount < 0) ? 0 : parsedCount;
        }

        $editRow.find('input[name="errccfwp_product_click_count"]').val(clickCount);
    };
});
