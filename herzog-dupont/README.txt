=== Herzog Dupont for YOOtheme Pro ===
Contributors: forrestkirby
Tags: YOOtheme, YOOtheme Pro, Page Builder
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: 1.13.0
License: GNU General Public License version 3
License URI: https://gnu.org/licenses/gpl-3.0

Herzog Dupont for YOOtheme Pro is an extension for the YOOtheme Pro page builder which adds more elements to the element library.

== Description ==
This plugin adds more elements to the element library of the YOOtheme Pro page builder.

- Toggle Element: Display a button to hide content, switch between content or change its appearance. It's based on the UIkit Toggle component with all its options.
- Progress Element: Display your stats visually in an animated progress bar with a text label. It's based on the UIkit Progress component with all its options.
- Timeline Element: Display multiple panel elements in a vertical timeline. It has all the panel and card settings and many more style and layout options.
- Counter Element: Display your stats visually in an animated circular progress counter. Choose from many style and layout options.
- Flipcard Element: Display a panel element with a flipcard animation. It flips the panel on hover or click to reveal another panel with different content on the back side.
- Image Comparison Element: Quickly compare two images with a draggable slider showing a before-after effect. Choose from many image and slider icon options.
- Slideshow Grid Element: Display multiple Slideshows within one grid. Every grid item will contain its own Slideshow including navigations, animations and other features.
- Lottie Element: Display eye-catching and engaging Lottie animations. Choose from a variety of triggers.
- Reading Progress Element: Display a bar that shows how far an article has been read, below the header or at the bottom of the viewport. Optionally show the estimated reading time and the word count.
- Modal Element: Display content, an image, a video or a linked page in a modal dialog, or move existing elements of the page into it. It's based on the UIkit Modal component with many of its options. Open it with a button, on page load, when scrolled into view, on exit intent or with a custom trigger, and optionally show it only once per visitor.

== Installation ==
1. Make sure the latest version of YOOtheme Pro is installed.
2. Upload & install this plugin via the WordPress Plugins screen.
3. Activate the plugin.
4. Access the YOOtheme Pro Page Builder, the custom elements should now be available. You can select which elements should or should not be loaded in YOOtheme Pro at *Settings > Herzog Dupont*.

== Screenshots ==
1. Elements in the element library
2. Plugin settings in YOOtheme Pro
3. Toggle Element
4. Progress Element
5. Timeline Element
6. Counter Element
7. Flipcard Element
8. Image Comparison Element
9. Slideshow Grid Element
10. Lottie Element
11. Reading Progress Element
12. Modal Element

== Changelog ==

= 1.13.0 =

- added reading time icon option to reading progress element
- added support for lazy loading videos to slideshow grid element
- added timeline image option to timeline element
- added icon width option to timeline element
- added timeline option to meta alignment in timeline element
- added text alignment option to items in timeline element
- added align text towards the line option to timeline element
- added item alignment option to timeline element
- added masonry option to timeline element
- added scroll position option to timeline element
- raised minimum PHP version to 8.3
- moved plugin to modern plugin structure (Joomla)
- recompiled style after every plugin update
- removed style blocks in counter, image comparison and progress elements
- synced templates and settings with YOOtheme Pro in flipcard, slideshow grid and timeline elements
- applied focal point to videos in slideshow grid element
- `load image eagerly` affects first image in slideshow grid element only
- refactored layout to use CSS grid in timeline element
- used style colors as defaults for line, icon background and icon border in timeline element
- removed removed support for iframe videos used like animated images in slideshow grid element
- removed removed icon width and color options and used image options instead in flipcard and timeline elements
- fixed grid not filling cards with an image on the left or right in flipcard, slideshow grid and timeline elements
- fixed smooth scrolling for links with URL fragments in flipcard, slideshow grid and timeline elements
- fixed "0" not being rendered in title, meta and content fields in flipcard, slideshow grid and timeline elements
- fixed side image not covering its column with a hover transition in flipcard and timeline elements
- fixed animate strokes option not working on the back image in flipcard element
- fixed image field on the back disabled by an icon on the front in flipcard element
- fixed align image without padding on the back depending on the front panel style in flipcard element
- fixed PHP warning in content template if the front shows only an icon in flipcard element
- fixed extra top margin if a color is set and content is empty in progress element
- fixed option to open link in a new window in slideshow grid element
- fixed same Ken Burns origin for all slides in slideshow grid element
- fixed accessibility in slideshow nav in slideshow grid element
- fixed unescaped filter labels in slideshow grid element
- fixed double-escaped HTML entities in dynamic filter tags in slideshow grid element
- fixed column and row alignment applied with masonry or parallax in slideshow grid element
- fixed parallax columns not justified without a parallax offset in slideshow grid element
- fixed vertical margin if filter navigation wraps into the next line in slideshow grid element
- fixed icon invisible in dark sections in timeline element
- fixed name and groups missing in the style customizer in timeline element
- fixed empty image column, link or transition wrapper for items without an image in timeline element
- fixed transition border not animated on hover in timeline element
- fixed margin of none not removing the top margin of text styles in timeline element

= 1.12.0 =

- added modal element
- added reading progress element
- raised minimum WordPress version to 6.1 (WordPress)
- adjusted plugin to meet WordPress plugin guidelines (WordPress)
- versioned element scripts and styles to reload them after plugin updates
- updated icons of all elements
- renamed classes `counter-container`, `counter-meter` and `counter-value` to `hd-counter`, `hd-counter-meter` and `hd-counter-value` in counter element
- limited scroll trigger updates to one per frame in lottie element
- refactored element config to use PHP instead of JSON file in slideshow grid and timeline elements
- fixed global functions in counter, flipcard, image comparison and lottie elements
- fixed window listeners not removed when the element is replaced in image comparison and lottie elements
- fixed percentage of 0 drawn as full circle or not rendered in counter element
- fixed handle margin if icon width is empty or not a number in image comparison element
- fixed canvas animation resizing all animations on the page in lottie element
- fixed element not rendered if a number field is set to 0 in progress element
- fixed empty margin fields and missing default margin in slideshow grid and timeline elements
- fixed invalid animation option if no animation is selected in toggle element
- fixed untranslated labels in counter element and settings
- fixed missing or outdated YOOtheme Pro not detected on activation and plugin update (WordPress)

= 1.11.0 =

- added blend option to all elements
- added play and pause toggle for click trigger to lottie element
- refactored element config to use PHP instead of JSON file in counter, flipcard, image comparison, lottie, progress and toggle elements
- fixed icon color options in flipcard element
- fixed back icon width option in flipcard element
- fixed click trigger not working with a link in lottie element
- fixed broken script in content template of lottie element
- fixed animation path on sites in a subdirectory in lottie element
- fixed placeholder image in image comparison and slideshow grid elements

= 1.10.0 =

- added prefix option to counter element
- added options to remove the space after the prefix and before the unit to counter element
- fixed number 0 not rendered in counter element

= 1.9.6 =

- fixed error if circle radius is empty in counter element
- fixed animation not stopping for decimal numbers in counter element
- fixed color and margin top of back icon not applied in flipcard element
- fixed hover transition of back image applied to front image in flipcard element
- fixed image labels in content template of image comparison element
- fixed animation not stopping at stop value in progress element
- fixed short PHP open tags in progress element
- fixed numeric and color settings printed without sanitizing in counter, image comparison and progress elements

= 1.9.5 =

- renamed misspelled class `hd-progess` to `hd-progress` in progress element
- fixed preflight required YOOtheme Pro on uninstall (Joomla)
- fixed activation error message not translated (WordPress)
- fixed filter for items without tags in slideshow grid element
- fixed render check in timeline element

= 1.9.4 =

- updated element loader to handle both `element.json` and `element.php`
- declared minimum PHP version in plugin manifest (Joomla)
- aligned WordPress plugin version with Joomla plugin version (WordPress)
- fixed hardened YOOtheme Pro template manifest checks during installation (Joomla)

= 1.8.2 =

- fixed render conditions across all elements

= 1.8.1 =

- fixed render conditions in flipcard element

= 1.8.0 =

- added justify grid parallax option to slideshow grid element
- added aria label for range slider in image comparison element
- added expand to title grid width option to flipcard, slidehow grid and timeline elements
- added expand content option to slideshow grid element
- added height expand option to flipcard element
- added text color option for transparent header to flipcard, image comparison and timeline elements
- replace UIkit `isVisible` function by `IntersectionObserver` in counter and lottie element
- YOOtheme Pro 5.0.0 compatibility
- raised minimum YOOtheme Pro version to 5.0.0
- raised minimum Joomla version to 5.0.0
- raised minimum PHP version to 8.1.0
- fixed automatically recompile style
- fixed item margin top not applied in timeline element

= 1.7.0 =

- added HTML element option to Flipcard and multiple items elements
- added source option to all multiple items elements
- added option to transform element type into another
- added aria label option for links across all elements
- added focal point option for image cropping across all elements
- added option to remove margin to image comparison element
- raised minimum PHP version to 8.0.0
- raised minimum YOOtheme Pro version to 4.0.0
- replace UIkit `isInView` function by UIkit `isVisible` function in counter and lottie element

= 1.6.1 =

- fixed error if percentage is empty in counter element
- fixed conditions in toggle element

= 1.6.0 =

- added animation name to lottie element
- added automatically recompile style
- added loading eager option for images across all elements
- added transition border option to timeline element
- added before/after labels to image comparison element
- improved performance for event listening in lottie element
- changed card will not flip back when a link is clicked in flipcard element
- reverted fixed centered alignment in Safari in counter element
- raised minimum YOOtheme Pro version to 3.0.0
- fixed resize canvas on viewport resize in lottie element
- fixed item container width in timeline element
- fixed rendering of grid items depending on display settings in timeline element

= 1.5.3 =

- changed use namespace to avoid conflicts with other extensions for YOOtheme Pro

= 1.5.2 =

- removed option to disable pointer events for absolute positioned builder elements

= 1.5.1 =

- raised minimum PHP version to 7.4
- raised minimum YOOtheme Pro version to 2.7.9
- fixed initialization if after image load event is not triggered in image comparison element
- fixed notice about undefined index in flipcard element

= 1.5.0 =

- added option to disable pointer events for absolute positioned builder elements

= 1.4.3 =

- fixed panel padding update path in flipcard element
- fixed missing classes on cards in flipcard element

= 1.4.2 =

* changed show style customizer panel for timeline element only if element is enabled
* fixed warning about undefined array key in timeline element

= 1.4.1 =

* replaced CSS by LESS to use breakpoints of style customizer in timeline element
* raised minimum YOOtheme Pro version to 2.7
* fixed tile style options in timeline and flipcard elements
* fixed layout update for card padding when set on items

= 1.4.0 =

* added tile style options to timeline, flipcard and slideshow grid elements
* added heading options to content style in timeline, flipcard and slideshow grid elements
* added text lead and meta options to title style in timeline, flipcard and slideshow grid elements
* fixed center content vertically if image is left/right aligned in slideshow grid element

= 1.3.1 =

* fixed animation path in lottie element

= 1.3.0 =

* added flip mode touch options to flipcard element
* added figcaption to content.php in image comparison element
* added lottie element
* fixed nav if image is skipped in slideshow grid element
* fixed initialization in Safari in image comparison element

= 1.2.1 =

* fixed initialization in throttled networks and Safari in image comparison element

= 1.2.0 =

* added link text option for items in timeline element
* added full width option for buttons across all elements
* added option to animate the element or its items
* added slideshow grid element
* added color options to progress element
* raised minimum YOOtheme Pro version to 2.5
* renamed `value` field to `start` in progress element
* removed obsolete margin classes in progress element
* fixed update script breaks builder library in timeline element
* fixed images not being clipped for round cards in timeline and flipcard elements
* fixed render empty `<div>` if content field is empty in progress element
* fixed link styles if whole panel is linked in panel based elements

= 1.1.0 =

* added flip mode options to flipcard element

= 1.0.0 =

* initial release

== Links ==

- [Demo](https://herzog-dupont.de/yootheme-pro)
- [Documentation](https://herzog-dupont.de/documentation/herzog-dupont-for-yootheme-pro)
- [YOOtheme Pro Documentation](https://yootheme.com/support/yootheme-pro/wordpress/introduction)
- [YOOtheme Support](https://yootheme.com/support)
