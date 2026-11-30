humhub.module('ui.theme', function (module, require, $) {
    module.export({
        getContentTop: function () {
            const $topBar = $('#topbar');
            if (!$topBar.length) {
                // Two-row top bar (HumHub core): same as the core `ui.view.getContentTop()`
                let contentTop = 0;
                $('.topbar').each(function () {
                    contentTop += $(this).height();
                });
                return contentTop;
            }
            return $topBar.offset().top + $topBar.height() - $(window).scrollTop();
        }
    });
});
