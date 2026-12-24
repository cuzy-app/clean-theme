Changelog
=========

2.7.0 (Unreleased)
------------------

> Check your custom CSS and child themes (new top bar, left navigation and colour variables); the default, soft, soft 3 and contrast text colours are no longer used: check your colours

- Enh: New "Single-row top bar" option (Top menu), checked by default. If unchecked, the standard two-row top bar of HumHub, with the HumHub core look, is used on computers and tablets, with the top menu colors of the configuration on its second row (the top bar height, button font size and navigation alignment options are then hidden); phones and the mobile app keep the single-row top bar and the bottom menu (the top bar is chosen from the device, so a resized window keeps a working top bar until the next page load). With the two-row top bar, the `--hh-ct-top-bar-height` CSS variable is the height of both rows (`calc(var(--hh-topbar-height) * 2)`), for child themes positioning elements below it
- Enh: New "Hide the text of the top menu buttons on large screens" option (Top menu), off by default: from 768px wide, the top menu buttons show only their icon, and their text appears in a tooltip when the mouse is over them (both top bars)
- Enh: New "Icons instead of texts in the links under the contents" option (Streams), on by default
- Chg: Requires HumHub 1.20
- Enh: Single-row top bar: the top menu and the search are in a navigation landmark named "Main navigation" (`<nav class="topbar-nav">`, as the second row of the HumHub top bar); child themes styling `#topbar > .container > #top-menu-nav` or `> .nav` now use `#topbar > .container > .topbar-nav > …`
- Chg: The configuration page no longer shows the default, soft, soft 3 and contrast text colors (and their dark variants): HumHub 1.20 has no color they could set. Their saved values are kept, and a configuration exported from an earlier version still imports
- Enh: HumHub 1.20 compatibility: the main layout (`header`, `nav` and `main` landmarks) and the left navigation (`nav` with a card header) follow the core views; the override of the left navigation moved to `views/humhub/widgets/menu/views/left-navigation.php`
- Fix: With HumHub 1.20, the text and background colors of the configuration are written to the design tokens the core reads (`--bs-body-color`, `--bs-emphasis-color`, `--bs-secondary-color`, `--bs-tertiary-color`, `--bs-body-bg`, `--bs-tertiary-bg`, `--hh-page-bg`, `--bs-accent-bg-subtle`, `--hh-accent-bg-soft`, with the `-rgb` lists of the Bootstrap ones) instead of the former `--hh-text-color-*` and `--hh-background-color-*` variables, now aliases of these tokens
- Enh: The panel options of the configuration (border, radius, shadow, heading font) also apply to the HumHub 1.20 cards (page content, sidebar, stream entries, people, space and module cards)
- Enh: The top bar heights follow the core `--hh-topbar-height` CSS variable
- Enh: Tabler icons instead of Font Awesome (stream entry links, configuration page); the Comment and Like links show the icon of the core
- Enh: The configuration page is a content card
- Enh: The emojis use the emoji font of HumHub 1.20 ("HumHub Emoji" after the configured fonts)
- Fix: The profile header styles follow the HumHub 1.20 markup (`.h1` and `.h2` classes, `.img-profile-header-default` for the default banner)
- Chg: The colors use the Bootstrap and HumHub 1.20 CSS variables instead of the deprecated `--hh-text-color-*` and `--hh-background-color-*` ones; font sizes in rem
- Chg: Removed the Select2 styles, no longer rendered by HumHub 1.20
- Fix: Single-row top bar: the search icon has the size of the notification, message and dark mode icons and is centred on their line, in a button like theirs
- Fix: The number of comments next to the Comment icon of a stream entry is shown again (HumHub 1.20 has it in the text of the link, "Comment (3)")
- Enh: The "Menu style" option also applies to the pill tabs of HumHub 1.20 (space, profile and administration tabs) and to the section menus of the administration and of "My Settings", which also take the menu font size and text color; the Bootstrap 3 tab styles are removed
- Enh: The rows of the left navigation follow HumHub 1.20 (icons in a fixed box, so the labels line up) and show the keyboard focus ring
- Fix: The logo of the dark mode (HumHub 1.20, Administration > Appearance) fits in the single-row top bar and is not made round
- Fix: The notifications of the top bar dropdown follow the HumHub 1.20 markup (new notifications marked by their dot, the others in the secondary text color, without the left bar)
- Fix: On phones, the bottom menu buttons without text and the notification dropdown follow the height of the single-row top bar again
- Fix: The dark overlay of the user and space hover cards (Popover VCard module) applies to the Bootstrap 5 popover body
- Fix: The "Choose the theme" button of the configuration page leads to Administration > Appearance > Theme
- Chg: All the font sizes of the configuration are in rem, so the text follows the font size chosen in the browser (1 is the font size of the browser, 16px by default, e.g. 0.875 for 14px): the base, panel heading, menu and top bar sizes instead of pixels, and the heading sizes (`--hh-ct-h1-font-size`…) instead of em of the base font size. The saved values are converted once, keeping their size (`Configuration::convertFontSizesToRem()`, also for modules writing into this configuration); the export marks its sizes as rem (`fontSizesInRem`), and a configuration exported from an earlier version is converted on import
- Chg: The dates of the top bar lists and the counters of the stream entry links use the HumHub 1.20 "meta" text size
- Chg: The reduced motion preference is handled by HumHub 1.20, which also applies the user's own "Reduce motion" option; the theme's own rules are removed
- Chg: Removed the styles of markup HumHub 1.20 no longer renders (former module and space cards, contextual menus, left bar of the dropdown items, Spectrum color picker) and the `!important` declarations that only overrode the core
- Fix: A data table inside a card (e.g. the transactions and discounts of an eCommerce order, Admin › Homepages, Admin › Settings › Topics) no longer gets a thick frame (white in dark mode)
- Fix: Top bar: a click on the notification count opens the notifications, and a single digit is round
- Fix: Stream entries: the Comment, Reaction and Share Between icons are vertically aligned

2.6.1 (November 25, 2026)
------------------
- Fix: The search icon of the top bar was not highlighted on the search page (its route is now `content/search`)
- Fix: The icons of the top bar (notifications, messages…) stay highlighted while their dropdown is open
- Fix: On small screens, the space chooser of the bottom bar shows its search field at the bottom again, next to the bar (a Bootstrap 3 selector no longer matched); obsolete Bootstrap 3 `.open` selectors removed from the top bar styles
- Enh: Unit tests (Codeception) of the configuration (saving, generated CSS variables, JSON import), the Google Fonts served from the server, the CSS variables stylesheet route, the theme detection and the guard against disabling the module while Clean Theme Pro is enabled
- Enh: Browser test scenarios for an AI agent, to run after a HumHub core upgrade (`docs/BROWSER-TESTS.md`), and how to retake the module screenshots (`docs/SCREENSHOTS.md`)
- Enh: Reworded README
- Enh: New screenshots

2.6.0 (November 18, 2026)
------------------
- Enh: Google Fonts are downloaded to the server when the configuration is saved (and when the module is updated) and served from it, so browsers no longer contact Google; if the server cannot download them, they are still loaded from Google
- Fix: The Clean Theme could be disabled while the Clean Theme Pro module, its child theme, was still enabled, from the command line (`php yii module/disable clean-theme`), leaving a site without a working theme; it is now refused wherever it comes from

2.5.3 (November 1, 2026)
------------------
- Fix: Reviewed French, German, Spanish, Portuguese, Brazilian Portuguese, Italian and Dutch translations (wrong meanings, HumHub terminology, consistent wording and form of address); Traditional Chinese is now actually in Traditional Chinese and Norwegian Nynorsk in Nynorsk (they were copies of Simplified Chinese and Bokmål)
- Fix: The CSS variables stylesheet is now served at `clean-theme-config-css` instead of `clean-theme-config.css`, as web servers serving `.css` URLs as static files (e.g. nginx `try_files $uri =404`, Plesk "Serve static files directly by nginx") answered it with a 404, so the theme configuration was not applied. The old URL still works when it reaches HumHub

2.5.2 (October 21, 2026)
------------------
- Fix: The CSS variables stylesheet (`clean-theme-config.css`) was answered with a 403 while a user gate was open (2FA check, terms acceptance, forced password change…), so the gate page lost the theme configuration; the route is now registered as a gate infrastructure route (requires HumHub 1.19.0-beta.4+)

2.5.1 (September 28, 2026)
------------------
- Chg: The CSS variables generated from the theme configuration are no longer written to `themes/Clean/scss/config-generated-root.scss` and compiled into the theme CSS, but served dynamically at `clean-theme-config.css` and loaded after the theme CSS. The module directory no longer needs to be writable, configuration changes no longer rebuild the theme CSS, and the `php yii clean-theme/generate-scss-root-file` command is removed. Child themes overwriting one of these variables in SCSS must now use a more specific selector than `:root`

2.5.0 (September 27, 2026)
------------------
- Enh: New "Soft highlight background with primary color text for active items" menu style
- Fix: Form controls now follow the configured font size
- Enh: Modules shipping their own font files can prevent a font from being loaded from Google Fonts (`Module::$locallyHostedFonts`)
- Enh: Theme transitions are disabled for users with the "reduced motion" system preference (accessibility)
- Fix: Remove invalid `font-weight` declarations (they referenced a font family variable and were ignored by browsers)
- Fix: In a narrow window with a visible scrollbar, the top bar was slightly wider than the page and its right-hand buttons (account menu, notifications) were partly cut off
- Chg: The theme now fully owns the styling of the navigation menus (settings, space and administration menus), instead of overriding the HumHub one: all forced styles (`!important`) are removed, which makes the menus easier to customize for child themes. The three menu styles are unchanged, and on small screens only the navigation menus become a horizontal scrolling bar — other lists keep their vertical layout
- Fix: Vertical alignment of the calendar icons in the stream entry footer
- Fix: The link color of the theme configuration had no effect — Bootstrap 5.3 colors links from `--bs-link-color-rgb` and not from `--bs-link-color`, so links kept the HumHub core color. The generated SCSS root file now writes the `-rgb` companion and the hover pair as well
- Chg: Bootstrap defaults (dropdowns, navigation menus) are customized by overwriting their Sass variables instead of redeclaring the generated `--bs-*` CSS variables in the component files, so child themes and the "Custom SCSS" setting of Administration -> Settings -> Appearance can overwrite them
- Chg: Secondary color for #6c757d to have a better contrast with the text which is now white instead of black

2.4.2 (August 21, 2026)
------------------
- Fix: Remove CSS for buttons (keep core styling)
- Fix: Error in the log `unknown property: yii\console\Request::isAjax` for some queued jobs (since 2.4.1)

2.4.1 (August 10, 2026)
------------------
- Fix: Apply border-radius 50% to `.rounded` class HTML elements only if is `img`
- Enh #45: Skip `onViewBeforeRender` on AJAX requests and memoize module state per request to avoid redundant DB queries on every widget render

2.4.0 (July 16, 2026)
------------------
- Fix: Compatibility with HumHub 1.19

2.3.19 (May 5, 2026)
------------------
- Fix: When Distinct accent color is select for the menu style, remove the CSS to force the active menu item color
- Fix: Page Title encoding
- Fix: Dropdown position on mobile with the Files module

2.3.18 (February 18, 2026)
------------------
- Fix: Opening Modals indents topbar
- Fix #44: Use bottomMenu fields for all Bottom Menu section items (thanks @jazzu)
- Enh: Use "space around" alignment in the Bottom menu instead of "space between"

2.3.17 (January 23, 2026)
------------------
- Fix: Dropdown box shadow
- Fix: Right Sidebar bottom margin on mobile
- Fix: In some situations, error in console `Cannot read property of underfined (reading 'top')`
- Fix: "My Profile" button translation

2.3.16 (November 19, 2025)
------------------
- Fix: Top menu wrap when brand name very long
- Fix: Migration from HumHub 1.17

2.3.15 (November 15, 2025)
------------------
- Fix: Space header height when no banner image

2.3.14 (November 10, 2025)
------------------
- Fix: Don't display the bottom menu if no menu entries
- Enh: Auto contrast text color for components with primary background color
- Fix #37: Bottom menu issue on some Android devices (Google Pixel and Motorola TCL)
- Chg: Min core version is now 1.18.0-beta.5

2.3.13 (October 22, 2025)
------------------
- Fix: The new Header banner image in emails for HumHub 1.18 is not displayed
- Fix: The notification filter does not refresh as expected

2.3.12 (October 17, 2025)
------------------
- Fix: Console message on `php yii clean-theme/generate-scss-root-file` command
- Fix: Bottom menu overlaps on mobile when having a bottom navigation menu for the OS

2.3.11 (October 1, 2025)
------------------
- Enh: Use accent color instead of link color for active items, when a border is used instead of a background color
- Chg: Also use border color instead of background for the bottom menu on mobile when configured

2.3.10 (September 30, 2025)
------------------
- Fix: Top sub-menu dropdown toggle button position on mobile
- Fix: Admin main menu on mobile

2.3.9 (September 29, 2025)
------------------
- Enh: Add mobile safe bottom area

2.3.8 (September 27, 2025)
--------------------
- Enh: Dark mode color styling in config
- Fix: Top menu active color: link -> highlight
- Fix: CSS variables on mobile for heights calculations

2.3.7 (September 23, 2025)
--------------------
- Chg: If the top left logo overflows, reduce the size of it to fit the container
- Fix: Some Google fonts don't load

2.3.6 (September 22, 2025)
--------------------
- Fix: Dark mode color for active bottom menu item
- Fix: "Show all notifications" button styling
- Chg: Remove rounded corners on text field inputs
- Chg: Less right and left padding in the top bar search button
- Fix: Rounded images are not displayed as a disc

2.3.5 (September 8, 2025)
--------------------
- Fix: Dark mode: Color issue in top bar dropdwon - https://github.com/felixhahnweilheim/humhub-dark-mode/issues/71
- Enh: Add bottom menu background and text color configuration, which also fixes a dark mode issue

2.3.4 (September 5, 2025)
--------------------
- Fix: On mobile, "My Spaces" menu item is not displayed correctly

2.3.3 (September 5, 2025)
--------------------
- Fix: Top and bottom navigation menu bars on mobile

2.3.2 (September 3, 2025)
--------------------
- Fix: If the Clean Theme module is enabled, but the Clean Theme is not selected in the Appearance settings, the assets mustn't be loaded
- Fix: Focused input border
- Fix: Mail template colors

2.3.1 (August 18, 2025)
--------------------
- Enh: Add dark mode color variations in the module configuration (requires the [Dark Mode module](https://marketplace.humhub.com/module/dark-mode))

2.3.0 (August 17, 2025)
--------------------
- Enh #35: Updated for Bootstrap 5.3 and HumHub 1.18 (Thanks to [Transition Network International](https://transitionnetwork.org/) for the funding)
- Cgh: The minimal HumHub version is now 1.18
- Chg: Remove Dark Mode integration (the new [Dark Mode module](https://marketplace.humhub.com/module/dark-mode) doesn't need it anymore)
- Chg: Use SCSS instead of LESS
- Chg: Remove Custom SCSS field (a migration copies the values to the new HumHub core Appearance form)
- Chg: Remove the modification of the HumHub SCSS colors variables (we assume all colors are now CSS variables)
- Chg: Change the command line to generate the SCSS root file to `php yii clean-theme/generate-scss-root-file`
- Enh: README.md and INSTALLATION.md
- Enh: Use the new `DeviceDetectorHelper::getBodyClasses()`

2.2.6 (June 18, 2025)
--------------------
- Enh: When hovering a User or Space, add a black translucent overlay to make the white text visible if the image is light
- Fix: Topbar bottom border overlayed when hovering a menu item
- Fix: Email template button centering
- Enh: Load all Google Font weights
- Enh: Add configuration for Bold font (to allow changing the weight)
- Fix: Safe area padding on mobile app

2.2.5 (April 22, 2025)
--------------------
- Fix: Cannot compile CSS file when saving the module configuration (missing vendor folder for the Marketplace version)

2.2.4 (April 18, 2025)
--------------------
- Fix: Enable Clean Theme on module enabled
- Enh: On mobile, if the menu is too long, make it horizontally scrollable

2.2.3 (February 21, 2025)
--------------------
- Fix #27: A file attachment in a comment showed with light background color and light text color (thanks @felixhahnweilheim)
- Enh: Add `clean-theme` class to the `body` element
- Fix: Use primary color for the bottom menu element texts and icons
- Fix: On mobile, if the content in the container is too large, part of the top menu is hidden

2.2.2 (February 5, 2025)
--------------------
- Enh: Topbar brand text not centered vertically
- Fix: Panel border radius when configured to more than 4px
- Fix: [Fade with 3 digits colors](https://github.com/felixhahnweilheim/humhub-flex-theme/pull/43) and [division by zero](https://github.com/felixhahnweilheim/humhub-flex-theme/pull/42) (thanks @felixhahnweilheim)
- Fix: Incorrect topbar brand left alignment
- Fix: Dropdown menu left border when "Menu style" is configured to "Distinct borer link color for active items"
- Fix: Sometimes, "Cancel" "Choose" buttons are displayed at the top left of the screen (cause by https://github.com/humhub/humhub-internal/issues/528, fixed with CSS)

2.2.1 (January 13, 2025)
--------------------
- Enh: Add body classes from the new `DeviceDetectorHelper` in 1.17
- Enh: Change color of wall entry footer links (comment and like icons) to "Link" color
- Enh: Remplace wall entry footer calendar links to icons
- Chg: CSS compiled for HumHub 1.17.0

2.2.0 (November 26, 2024)
--------------------
- Enh: Add an option in the module configuration for menus to display a border instead of a background color
- Chg: The body class `is-guest` is now `hh-ct-is-guest`
- Chg: "Hide the top and bottom menus on scroll down" and "Hide the text of the bottom menu buttons" features are now disabled by default
- Fix: Bottom menu on mobile: when "Hide the text of the bottom menu buttons" is enabled, long texts are truncated
- Enh: use `--hh-ct-font-size` CSS variable for buttons
- Fix: Border radius of top left and right cards
- Fix: Vertical alignment of the search button in the top menu
- Fix: Ensure that the notification and messenger unread counter is round when it contains only one digit
- Fix: In forms, images should not have rounded corners
- Fix: Top bar when no logo or when the logo aspect ratio is very different from 1:1
- Fix: Space menu width on mobile
- Fix: Top bar notification items
- Chg: Force some fonts to 14px (instead of the value in the configuration)
- Chg: Font size and weight in Profile header to match the Space header one, and smaller font size on mobile screens
- Enh: Add `clean-theme/generate-dynamic-css-file` command to generate the CSS file if the module is installed by cloning the GitHub repository

2.1.0 (October 18, 2024)
--------------------
- Enh: In the module configuration, add syntax highlighting to SCSS code (Custom code section) 
- Fix: When using Google fonts, add generic font families as a fallback
- Enh: Added example of configuration for Google Fonts in the [installation documentation](https://marketplace.humhub.com/module/clean-theme/installation)
- Chg: CSS compiled for HumHub 1.17
- Chg: Minimal HumHub version is now 1.17

2.0.6 (October 4, 2024)
--------------------
- Fix #25: Dark Mode: fix new message background color (mail module)
- Enh: Add GitHub HumHub PHP workflows (tests & CS fixer)
- Enh: CSS compiled for HumHub 1.16.3

2.0.5 (July 31, 2024)
--------------------
- Fix: Space and profile banner too dark in dark mode (see post [#16821](https://community.humhub.com/s/cuzyapp/post/post/view?id=16821))

2.0.4 (July 31, 2024)
--------------------
- Fix: Use colors from the module configuration when sending emails
- Fix: Colors in Dark Mode (see [#57](https://github.com/felixhahnweilheim/humhub-dark-mode/issues/57#issuecomment-2254239308))

2.0.3 (July 27, 2024)
--------------------
- Fix #24: Dark Mode colors since version 2.0.0 (Thanks to @felixhahnweilheim)

2.0.2 (July 24, 2024)
--------------------
- Fix #23: On mobile, when scrolling down, the document can jump if its height is slightly higher than the screen

2.0.1 (July 23, 2024)
--------------------
- Fix: top padding when changing page with ajax on desktop
- Fix: menu when resizing screen from mobile to desktop

2.0.0 (July 23, 2024)
--------------------
- Enh: Add `hh-ct-` prefix to CSS variables which are specific for the Clean Theme to avoid conflicts with other modules
- Chg: Change default border color from `#c7c9e7` to `#d2d3e4` (lighter color)
- Enh: Add the new CSS variables for HumHub 1.17 (see [#7131](https://github.com/humhub/humhub/issues/7131)): `--hh-fixed-header-height` and `--hh-fixed-footer-height`
- Fix: Mail module on mobile view (writing forms underneath the bottom bar)

2.0.0-beta.7 (July 17, 2024)
--------------------
- Fix: Color of the application name's text in the top bar when no logo image
- Enh: In the configuration, rename "Fonts" with "Base fonts" section and move the "Headings font family" to the "Heading fonts" section
- Enh: Don't apply the heading font family to the helpers and buttons

2.0.0-beta.6 (July 17, 2024)
--------------------
- Enh: Add a rule to display a warning if the SCSS cannot be compiled with the error line
- Chg: Default font size changed from 13 to 14 pixels for better readability
- Enh: Added Menu text color setting

2.0.0-beta.5 (July 17, 2024)
--------------------
- Fix: When Top Menu colors are changed, don't apply the new colors to the bottom menu on mobile

2.0.0-beta.4 (July 14, 2024)
--------------------
- Fix: Add missing Clean Theme assets to User layout (the one displayed without the top menu)

2.0.0-beta.3 (July 14, 2024)
--------------------
- Enh: Move `hideTopMenuOnScrollDown`, `hideBottomMenuOnScrollDown` and `hideTextInBottomMenuItems` `Module` attributes to the module configuration GUI

2.0.0-beta.2 (July 12, 2024)
--------------------
- Fix: media panels (such as right panels) font size
- Fix: remove panel borders if in another panel
- Fix #21: top bar height affects bottom menu and scrolling bug
- Fix #22: placement of export button on mobile

2.0.0-beta.1 (July 11, 2024)
--------------------

**Important notice: this version 2 merges the three themes to a unique "Clean" theme.**

After updating to version 2:
- Check the new module configuration in Administration -> Modules -> Clean Theme -> Configuration.
- Select the new “Clean” theme in Administration -> Settings -> Appearance.

If you have created a custom child theme, update it to the new `Clean` parent theme and replace the colors to the new CSS variables available in `protected/modules/clean-theme/resources/css/humhub.clean-theme.dynamic.css`.

Changelog:
- Enh: Add module configuration to define colors, fonts, borders and other CSS parameters of the theme (Thanks to @felixhahnweilheim for the code generating CSS variable color variations from his [Flex Theme](https://github.com/felixhahnweilheim/humhub-flex-theme))
- Enh: Use CSS variables instead of LESS variables
- Chg: Remove `clean-base`, `clean-contrasted` and `clean-bordered` themes and replace them with the new `Clean` theme
- Chg: CSS compiled for HumHub 1.16.1

1.8.1 (June 19, 2024)
--------------------
- Enh: Remove the top arrow of the new search dropdown modal box
- Chg: CSS compiled for HumHub 1.16.0

1.8.0 (May 11, 2024)
--------------------
- Chg: CSS compiled for HumHub 1.16-beta.2
- Enh: Make the view files work even if the module is disabled

1.7.5 (April 6, 2024)
--------------------
- Fix #17: Dark Mode for Clean Base theme

1.7.4 (April 5, 2024)
--------------------
- Fix #11: Search results when filtering in the space browser
- Fix #17: Dark Mode: unread notification background
- Chg: Repository URL from https://github.com/cuzy-app/humhub-modules-clean-theme to https://github.com/cuzy-app/clean-theme

1.7.3 (March 27, 2024)
--------------------
- Fix #16: On mobile, top menu dropdown notification panels are not centered on the screen and the logo is hidden

1.7.2 (March 21, 2024)
--------------------
- Enh #11: Add the module configuration `hideTextInBottomMenuItems` (see https://docs.humhub.org/docs/admin/advanced-configuration#module-configurations)
- Enh: Replace the "Like" text with an icon
- Fix #13: On touch screens, when a menu element is clicked, the background color is the one of the hover background color
- Fix #13: the fix for drop down menus (such as the Space chooser) in vers 1.7.1 doesn't work in some specific situations
- Fix #11: Prevent top left application name to display on multiple lines
- Fix #11: Too much vertical space between menu items in the space browser
- Enh: Change the "Share" link (Share between module) to an icon (requires https://github.com/humhub/sharebetween/pull/58)
- Enh: Better vertical alignement of wall entry bottom links
- Enh: When a content is liked, the "Like" icon is plain
- Fix #11: Space Browser drop up button in bottom navigation menu (mobile screen)
- Enh: Transition duration when hiding menus (on mobile scroll down) changed from 0.3 to 0.6 seconds
- Fix #14: small dark mode issues (thanks @felixhahnweilheim)

1.7.1 (March 11, 2024)
--------------------
- Fix #12: On iPhone X and above, the bottom menu is too low and interferes with unclickable interactive elements
- Fix: Drop down menus (such as the Space chooser) must become drop up menus when the main navigation bar becomes a bottom bar on small screens

1.7.0 (March 7, 2024)
--------------------
- Enh: On small screens, the main menu is divided in 2: top and bottom menu
- Enh: On small screens and on scrolling down, the top and bottom menus are hidden (this feature can be disabled in the configuration file)
- Fix: The top menu "Account" item (at the right) needs a right margin on mobile screens
- Fix: Space of User banner image stretched (change to cover)
- Enh: On the top menu, the right icons should have a grey background on hover, and the primary color when active
- Enh: Replace the "Comment" text with an icon
- Enh: Move the "Search" menu item at the right, next to the "Bell" icon, and remove the "Search" label, to have a smaller icon which is better for the mobile view
- Enh: Make the left menu fixed when scrolling down (if the screen hight is sufficient)
- Enh: Top menu icon buttons: update active status
- Chg: On the space header, add a linear gradient at the top of the black translucent layer, and a text shadow on the space name and description
- Fix: If the "clean-bordered" or "clean-contrasted" themes are active, after disabling the module, the theme is not switched to the HumHub one
- Enh: Updated screenshots

1.6.0 (Nov 23, 2023)
--------------------
- Enh: Make the main container larger (reduce left and right margin)
- Enh: Remove left and right spaces on the top bar
- Enh: Remove border radius on module logos
- Enh: Make space logos round even if no logo image is loaded
- Chg: Change the module logo
- Enh: Panel, container header and modal box corners should be made consistent, 4px rounded
- Enh: "Add Search label to top menu Search entry" feature should be done in JS instead of overwriting a view
- Fix: Space header subtitles get cutoff for some letters such `g`, `p` or `q`
- Enh: CSS compiled for [Dark Module version 1.0.1](https://github.com/felixhahnweilheim/humhub-dark-mode/releases/tag/v1.0.1)

1.5.2 (Nov 10, 2023)
--------------------
- Chg: CSS compiled for HumHub 1.15.0
- Fix #8: Dark Themes: remove css maps for the dark stylesheets, according to https://github.com/felixhahnweilheim/humhub-dark-mode/pull/16 and CSS recompiled with fix https://github.com/felixhahnweilheim/humhub-dark-mode/pull/17 (thanks @felixhahnweilheim)

1.5.1 (Sept 9, 2023)
--------------------
- Fix #6: Mobile: top bar issues with added items in the notifications block such as the night mode button
- Enh #7: Dark CSS for the [Dark mode](https://marketplace.humhub.com/module/dark-mode/description) module (thanks @felixhahnweilheim)
- Chg: CSS compiled for HumHub 1.15.0-beta.2 (changed online indicator position in the people directory)
- Fix: Position of the online status indicator because of rounded profile image on this theme

1.5.0 (August 1, 2023)
--------------------
- Chg: CSS compiled for HumHub 1.15
- Chg: The minimal HumHub version is now 1.15
- Chg: Colors on the Contrasted theme are more contrasted to meet visually impaired requirements (tested on https://www.whocanuse.com/)

1.4.2 (May 24, 2023)
--------------------
- Chg: On large screens, container max width is now 1600 px (instead of bootstrap native 1170px)
- Enh #3: On profile or space header, if a banner image is present, add a translucent black background layer to better see the text (thanks @dantefromhell)
- Chg: On clean theme "base" and "bordered", on profile or space header, the text is now white and if no image is present, the background is with the primary color (it was already the case with the "contrasted" theme)

1.4.1 (May 4, 2023)
--------------------
- Chg: Moved `@smallScreen` and `@tinyScreen` from `humhub+mobile.less` to `variables.less`
- Chg: Replaced `@headings-color` with `@text-color-main`
- Enh: Added config page (for admins)
- Enh: Added a child theme example (see [docs/README.md](https://github.com/cuzy-app/clean-theme/blob/master/docs/README.md#child-themes))

1.4.0 (March 11, 2023)
--------------------
- Chg: CSS compiled for HumHub 1.14
- Chg: Minimal HumHub version is now 1.14
- Fix: Removed the gap between the content and the top menu on mobile view (thanks @Eladnarlea)

1.3.1 (February 10, 2023)
--------------------
- Fix: When the module was disabled, the theme was not changed to the default HumHub theme (thanks @luke-).
- Enh: When the module is enabled, the theme is automatically changed to the clean-base theme (thanks @luke-).

1.3.0 (February 3, 2023)
--------------------
- Enh: Added possibility to collapse the left navigation menu (in a space, profile, account and admin menu) with the `collapsibleLeftNavigation` property ([see the documentation](https://docs.humhub.org/docs/admin/advanced-configuration)).
- Chg: On the top menu, added "Search" text below the magnifying glass icon
- Chg: "Success" and "Warning" colors (green and orange) are now darker to have a better contrast with the white text inside buttons
- Chg: Button font weight is now 600 instead of 500 to read better the text
- Fix: In the account top menu (dropdown menu at the top right), removed left bar when hovering the menu items
- Fix: CSS build for bordered theme

1.2.0 (January 3, 2023)
--------------------
- Chg: CSS compiled for HumHub 1.13
- Chg: Minimal HumHub version is now 1.13

1.1.1 (September 27, 2022)
--------------------
- Fix: On small screens, the top menu items could have text not centered

1.1 (September 25, 2022)
--------------------
- Fix: Position of notifications (+ mail) dropdown on mobile (thanks @felixhahnweilheim)

1.0 (September 20, 2022)
--------------------
- Fix: Small fixes for the menu on small screens
- Enh: Tested enough for releasing version 1.0

0.3 (August 26, 2022)
--------------------
- Fix: Added compatibility with Theme Builder module (for `clean-base` theme)
- Chg: Compiled for HumHub 1.12

0.2 (August 23, 2022)
--------------------
- Enh: Fix menu dropdown when browser is extended (thanks @sebmennetrier)
- Chg: Removed dark theme

0.1 (May 12, 2022)
--------------------
- Enh: Initial commit
