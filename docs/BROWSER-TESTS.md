# Browser tests

Run with the skill `humhub-browser-tests` (how to run them, setup, rules, emails, cleanup, report); this file holds
only what is specific to the "Clean Theme" module.

The Codeception suite (`tests/`, run with `php <humhub>/protected/vendor/bin/codecept run unit` from `tests/`)
checks the PHP side: the configuration (saving, default values, generated CSS variables, JSON import and export),
the Google Fonts downloaded to the server (key, publication, fallback to Google), the CSS variables stylesheet
(served as CSS, never intercepted by a user gate), the theme detection and the guard against disabling the module
while Clean Theme Pro is enabled. Do not repeat these checks here. The unit tests cannot check what happens in the
browser: the theme overrides core views (the main layout and its top bar, the left navigation, the account pages)
and its JavaScript and SCSS depend on the core markup. This file is a prompt for an AI agent that drives a browser,
covering only the parts most likely to break on a core upgrade. Run it on a test instance **after every HumHub
core upgrade**, after an upgrade of a module this one depends on, and before a release that changes JS, CSS or
views.

Duration: about 35 minutes for the full run; about 15 minutes for the **quick run**, which is made of the tests
marked `[quick]` and is enough after a core upgrade.

The browser agent checks the display (CSS), JavaScript behavior and responsive layout of the top bar, the bottom
bar, the left navigation and the account pages.

## Parameters

- `ADMIN` = `cuzyapp@proton.me`, member of the "Administrator" group: configuration (T8) and administration
  pages
- `TEST1` = `test1.oven017@passinbox.com`, standard user, member of at least one space with posts (all the other
  tests)
- The Clean Theme module is enabled and the "Clean" theme is the active theme (Administration > Settings >
  Appearance). If another theme is active (for example "CleanPro" of the Clean Theme Pro module), stop and ask
  before changing it.
- The Mail module is installed, for the messages icon of the top bar. If not, skip the steps about messages.
- Dark mode = the Dark Mode module (moon icon of the top bar, or Account settings > Dark Mode), if installed.

## Rules

- Below 576 px the theme turns the main menu of the top bar into a bottom bar, so the 390 px checks matter as much as
  the desktop ones. When 390 px is not possible, the width used must still be below 576 px.
- Dark mode (Dark Mode module): only where a test says so.
- Stop and warn also when the "Clean" theme is not the active theme, or the top bar is missing.

## Tests

**T1. Top bar on large screens** [quick] — as `TEST1`, the dashboard, at 1440 px
- Display: a single top bar holds, from left to right, the site logo or name, the space chooser ("My spaces" or
  the current space) and the main menu items (icon above the text), then the search icon, the notifications
  bell, the messages envelope (Mail module) and the account avatar. Nothing wraps to a second row, nothing
  overlaps, the bar stays fixed at the top when scrolling.
- Interaction: open each of them in turn: the space chooser lists the spaces and filters them as you type; the
  search opens its dropdown and a search shows results; the notifications and messages dropdowns open and list
  their entries; the account menu shows "My Profile", "Settings" and "Logout" (and "Administration" as `ADMIN`).
  Each dropdown is fully visible inside the window and closes on a click outside.
- Display: the item of the current page is highlighted in the main menu (open another menu item: the highlight
  follows).
- Accessibility: in the accessibility tree (or with a screen reader's landmark list), the top bar has one navigation
  landmark named "Main navigation" (in the language of the account) that holds the main menu items and the search;
  the space chooser, the notifications, the messages and the account menu are outside it. The layout is the same as
  before this change at 1440 px and, in T3, at 390 px (search icon next to the notifications, main menu in the bottom
  bar).

**T2. Top menu overflow** — as `TEST1`, any page, from 1440 px down to 600 px
- Interaction: narrow the window step by step: the main menu items that no longer fit move into a "Menu"
  dropdown (lines icon) at the end of the menu instead of wrapping to a second row; widen it again: they come back
  in the same order and the "Menu" dropdown disappears when everything fits. Every item of the "Menu" dropdown
  opens its page.
- Display: reload the page at about 800 px wide: the top bar does not show a second row, even for a moment, while
  the page loads.
- Display: as `ADMIN`, with a very long site name (Administration > Settings > General > "Name of the
  application", 60 characters; restore it afterwards), the name is cut with an ellipsis and the right-hand icons
  stay visible at 1440 px and 390 px.

**T3. Bottom bar on small screens** [quick] — as `TEST1`, the dashboard and a space, at 390 px
- Display: the top bar keeps only the logo, search, notifications, messages and avatar; the main menu becomes a
  bar fixed at the bottom of the screen with an icon and a short text per item, and the active item is
  highlighted. The end of the page (last stream entry, "load more" button) is not hidden under the bottom bar.
- Interaction: the space chooser of the bottom bar opens **upwards**, entirely visible, with its search field at
  the bottom, next to the bar, and the "Create Space" button at the top; typing filters the list; the "Menu" dropdown of the bottom bar, if any, opens upwards too. The notifications and
  messages dropdowns open below the top bar, centered and fully visible.
- Interaction: rotate to landscape (or widen to 700 px), then back to 390 px: the bar switches between top and
  bottom each time without a reload, and the dropdowns open in the right direction.

**T4. Menus on small screens options** — as `ADMIN` for the configuration, as `TEST1` for the checks, at 390 px
- Data: in Administration > Modules > Clean Theme > Configure > "Menus on small screens", check "Hide the top menu
  on scroll down" and "Hide the bottom menu on scroll down", save.
- Interaction: on a long stream, scroll down: the top bar and the bottom bar slide out of view; scroll up a little:
  both come back. At the very top of the page the bars are visible; reaching the bottom of the page does not make
  it jump or freeze. Above 576 px wide (and at 1440 px) the bars never hide.
- Display: check "Hide the text of the bottom menu buttons", save: the bottom bar shows icons only, still
  evenly spread; the top bar at 1440 px is unchanged. Restore the three options.

**T5. Active icons and PJAX navigation** [quick] — as `TEST1`, at 1440 px
- Display: open the content search page (search icon, type a word, then "Show all results" or "Advanced Content
  Search" under the contents, `HUMHUB/content/search`), the notifications overview ("Show all notifications" in
  the notifications dropdown) and the messages page (Mail module): on each of them the matching icon of the top
  bar is highlighted, and only that one.
- Interaction: from there, click a main menu item (the page changes without a full reload): the icon is no longer
  highlighted, and the menu item is. Navigate this way through five pages, then resize the window: the overflow
  of T2 still works and the console has no error.

**T6. Left navigation** — as `ADMIN`, at 1440 px, Account settings (account menu > "Settings"), a space with
several modules, and Administration > Users
- Interaction: on a page longer than the window, scroll down: the left menu panel stays fixed just below the top
  bar, with the same width, and never covers the top bar or the content; scroll back up: it returns to its place.
  A left menu taller than the window simply scrolls with the page.
- Display: the active item has the style of the "Menu style" option (see T8); at 390 px the menu is a horizontal
  row above the content. The icons of the entries are lined up, and Tab shows a focus ring inside each row.
- Display: Account settings and Administration have the section menu of HumHub 1.20 (a card with the title and
  the entries): its active entry follows the "Menu style" option too, and its entries have the "Menus" font size
  and text color of the configuration. The pill tabs of a space or of an Administration page (e.g. Users) show
  their active pill in the same style.
- Interaction: only if the instance sets `collapsibleLeftNavigation` for the module in its configuration file (it
  cannot be changed from the browser, human only): the chevron of the menu heading collapses the menu and the
  content takes the whole width; the bars button brings it back.

**T7. Account pages** [quick] — as `TEST1`, account menu > "Settings"
- Display: the profile header of the user (banner, picture, name) is shown above the settings, at 1440 px and
  390 px, and its button reads "My Profile" (not "Edit account").
- Interaction: the button opens the user's own profile. Back on the settings, the tabs and the left menu work and
  a saved change shows the success message.

**T8. Configuration applied** [quick] — as `ADMIN`, Administration > Modules > Clean Theme > Configure
- Data: change "Main color for links" and, under "Top menu", the "Background color", and set "Menu style" to
  "Soft highlight background with primary color text for active items"; save. The success message appears.
- Display: in the Network panel, the stylesheet `clean-theme-config-css?v=…` (or `r=clean-theme%2Fcss%2Findex&v=…`
  without pretty URLs) is loaded with status 200 and type `text/css` on every page, and its `v` parameter changed
  after the save. After a reload, the links, the top bar background and the
  active items of the left menu, the top menu and the bottom bar (at 390 px) show the new values; try the two
  other menu styles the same way.
- Display: with each menu style, the active pill of the tabs of a space and the active entry of the Administration
  section menu change with it (primary background, soft highlight, or accent outline and left rail).
- Display: in dark mode, the dark variants ("Dark mode" fields under each color) are used and every text of the
  top bar, bottom bar and left menu stays readable.
- Display: set the "Font family" of "Base fonts" to `Roboto`, save: the pages use Roboto. If the save showed the
  warning that the fonts could not be downloaded, they load from `fonts.googleapis.com`; otherwise no request goes
  to Google and the font files load from `HUMHUB/assets/clean-theme-fonts/…`.
- Data: restore the original values (noted in the setup), or use "Reset everything to default values" only if
  they were the defaults.

**T8b. Icons in the links under the contents** — as `ADMIN` for the configuration, as `TEST1` for the checks, a
space stream with a post that has a comment and a like (and, if installed, a calendar event and the Share Between
module), at 1440 px
- Display: by default ("Icons instead of texts in the links under the contents" checked, under "Streams"), the
  links under the post show icons instead of "Comment", "Like" / "Unlike", the calendar download and reminder,
  and "Share": a speech bubble with the comment count, an outline thumbs up (a filled one once liked) with the
  like count, a calendar and a bell, a share icon (Tabler icons, as the core).
- Data: uncheck the option and save: after a reload, the links look as in the core: Comment and Like show their
  icon and their text ("Comment (1)", "Like (1)"), the calendar and Share links their texts, and nothing else
  changes. Check it again and save: only the icons come back.

**T9. Logged-out visitor** — logged out: a space visible to guests (only if "Allow visitors limited access to
content without an account" is checked in Administration > Users > Settings), then the login page
- Display: on the public space, the top bar shows the logo, the main menu and the "Sign in" (or "Sign in / up")
  button; at 390 px the search icon is hidden so that the button fits, and the bottom bar works as in T3.
- Interaction: the button opens the login form in a modal; logging in as `TEST1` lands on the page with the full
  top bar.
- Display: the login page (`HUMHUB/user/auth/login`, a core layout without top bar) uses the configured colors
  and fonts (the `clean-theme-config-css` stylesheet is loaded), at 1440 px and 390 px, with no console error.

**T10. Page coverage** — as `TEST1` and `ADMIN`, in light and dark mode, at 1440 px and 390 px
- Display: the dashboard, a space stream, a user profile, Account settings, the Administration, Messages, and a
  space with the Calendar or Wiki module (those that are installed): nothing overflows, overlaps or is unreadable,
  the top bar and the bottom bar stay in place, and the console has no error on any of them.
- Display: below a stream entry with comments and likes, the Comment and Like links show only their icon followed
  by their number (no number without comments); adding a comment updates the number.
- Display: with a dark mode logo uploaded (Administration > Appearance > Images), the dark mode shows it in the top
  bar, as high as the light logo and not round.
- Display: with the profile language set to French (Account settings > Settings, restore it afterwards), the
  longer texts of the main menu and of the bottom bar are cut cleanly, without breaking either bar.
