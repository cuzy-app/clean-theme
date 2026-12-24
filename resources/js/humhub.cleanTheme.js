/**
 * "Hide the text of the top menu buttons on large screens" option: the text of a top menu button is
 * shown in a tooltip, as long as it is hidden (large screens, button not moved into the "Menu" dropdown)
 */
humhub.module('cleanTheme.topMenuTexts', function (module, require, $) {
    const init = function () {
        const nav = document.getElementById('top-menu-nav');
        if (!nav || !document.body.classList.contains('hh-ct-hide-top-menu-texts') || !window.bootstrap) {
            return;
        }

        // Delegated: the buttons moved back from the "Menu" dropdown get it too
        new bootstrap.Tooltip(nav, {
            selector: '#top-menu-nav > li > a:not([data-bs-toggle])', // Not on dropdown toggles: Bootstrap allows one component per element, so a Tooltip would prevent the Dropdown from closing
            placement: 'bottom',
            container: 'body',
            title: function (el) {
                const isLargeScreen = window.innerWidth >= (parseInt(getComputedStyle(document.documentElement).getPropertyValue('--bs-breakpoint-md')) || 768);
                return isLargeScreen ? el.textContent.replace(/\s+/g, ' ').trim() : '';
            }
        });
    };

    module.export({
        init: init
    });
});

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
