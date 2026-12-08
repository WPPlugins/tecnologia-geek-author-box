=== Tecnologia Geek Author Box ===
Contributors: yasminmultiservice809
Tags: author box, author bio, author profile, social profiles, byline
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A modern author box by Tecnologia Geek: photo, role, bio and social profiles, custom public name, block and shortcode.

== Description ==

**Tecnologia Geek Author Box** adds a clean, modern author box to your posts and gives every author control over how they appear on your site.

**What each author controls from their own profile** (Users → Profile → Tecnologia Geek Author Box):

* A custom author photo (or their Gravatar).
* Their role or title (Editor, Director, Columnist...).
* Social profile links with icons: Facebook, Instagram, X, LinkedIn, YouTube, TikTok and WhatsApp.
* A **custom public name**: if an author writes under a different name than their account display name, Tecnologia Geek Author Box uses it in post bylines, the author box and Yoast SEO structured data.

**Site settings** (Settings → Tecnologia Geek Author Box):

* Show the box automatically at the end of every post, or place it with the **Gutenberg block** or the `[tecnologia_geek_author_box]` shortcode (`[autor_geek]` still works).
* Five layouts: Card, Centered, Compact, Magazine (large photo with gradient ring) and Minimal bar.
* Box background: automatic (follows the visitor’s system), light or dark.
* **Duplicate author box?** One on/off switch replaces the theme’s built-in author box with Tecnologia Geek Author Box’s — it covers the author boxes of most themes, and you can add a custom CSS selector for any other theme.
* Accent color of your choice.
* Optional website and email icons, and a "View all posts" link.
* Option to hide the theme's built-in author box.

The design is responsive, adapts to dark mode, and adds no jQuery and makes no external requests of its own (when an author has no photo, the box falls back to the WordPress avatar service, Gravatar). Spanish translation is managed through translate.wordpress.org.

== Installation ==

1. Upload the `tecnologia-geek-author-box` folder to `/wp-content/plugins/` or install it from Plugins → Add New.
2. Activate it.
3. Configure the design in Settings → Tecnologia Geek Author Box.
4. Each author fills in their photo, role and social profiles in Users → Profile → Tecnologia Geek Author Box.

== Frequently Asked Questions ==

= Where do authors set their photo and social links? =
In their own WordPress profile, in the "Tecnologia Geek Author Box" section (Users → Profile). Administrators can edit any author's fields from Users → All Users.

= What is the custom public name for? =
Some sites cannot edit an author's display name (for example, accounts managed by WordPress.com), or an author publishes under a pen name. The public name set in the profile replaces the display name in bylines, the author box and structured data, without touching the account.

= Does it work with any theme? =
Yes. The box is appended to the post content and styled by the plugin. If your theme shows its own author box too, enable "Hide the theme's built-in author box" in Settings → Tecnologia Geek Author Box.

= Can I place the box manually? =
Yes: use the Tecnologia Geek Author Box block in the editor, or the shortcode `[tecnologia_geek_author_box]` (current post author), `[tecnologia_geek_author_box id="3"]` for a specific author, and `layout="centrada"` or `layout="compacta"` to override the layout. The older `[autor_geek]` shortcode still works.

== Screenshots ==

1. The author box in the Card layout, with photo, role, bio and social icons.
2. The Tecnologia Geek Author Box section in the user profile: public name, role, photo and social links.
3. Plugin settings: layout, accent color and display options.

== Changelog ==

= 1.1.2 =
* Verified compatibility with WordPress 7.2.
* Plugin listing completed with banner, icon and screenshots.

= 1.1.1 =
* New name: Tecnologia Geek Author Box (new slug tecnologia-geek-author-box), as requested in the WordPress.org review.
* The theme author-box removal script is now an enqueued inline script instead of a raw script tag.
* Plugin URI now points to the live plugins page; short description shortened to under 150 characters.
* Translations are managed through translate.wordpress.org; bundled translation files and the manual translation loader removed.

= 1.1.0 =
* Ten social profiles per author: Facebook, Instagram, X, LinkedIn, YouTube, TikTok, WhatsApp, Threads, Pinterest and Telegram, plus website and email.
* SEO: the author’s social profiles are added as sameAs to the Yoast SEO Person schema, next to the public-name override.
* Optional credit line in the box footer (“Author box by Tecnologia Geek”), off by default and shown only when the site owner turns it on in the plugin settings; optional site logo in the footer.
* Fix: translations now load on init, as WordPress 6.7 and later require.
* New override switch: replace the theme’s author box with one click and fix the duplicate author box (CSS + DOM removal, with a custom selector field for any theme).
* New layouts: Magazine (large photo with gradient ring) and Minimal bar.
* Box background option: Auto, Light or Dark.
* The profile photo preview updates instantly when a new photo is chosen.


= 1.0.0 =
* Initial release: modern author box with three layouts and accent color.
* Profile fields: custom photo, role, social profiles and custom public name.
* Gutenberg block and [tecnologia_geek_author_box] shortcode ([autor_geek] still works).
* Option to hide the theme's author box; Yoast SEO schema name consistency.
* Spanish (es_ES) translation included.
