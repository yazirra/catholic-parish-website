=== St. Parish ===
Contributors: yazirra
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Installable classic WordPress theme for a Nigerian Catholic parish website.

== Description ==

St. Parish recreates the modern parish brochure design: transparent sticky navigation with a popping gold logo, forest green + warm gold + stone palette, Cormorant Garamond + Source Sans 3 typography, and page templates for Home, About, Mass Times, Sacraments, Ministries, Events, Gallery, Contact, Donate, plus a Bulletins custom post type with PDF downloads.

Branding is swappable via Appearance → Customize → Parish Settings (placeholders by default). No paid plugins required. ACF can override settings via the `st_parish_setting` and `st_parish_mass_schedule` filters.

== Installation ==

1. Upload the `st-parish` folder (or the theme zip) via Appearance → Themes → Add New → Upload Theme.
2. Activate **St. Parish**.
3. Go to Appearance → St. Parish Setup → Install sample content.
4. Appearance → Customize → Parish Settings to set parish name, motto, contact, and Mass times.
5. Appearance → Customize → Site Identity to upload a logo (optional — placeholder SVG ships with the theme).

== Adding a bulletin PDF ==

1. Media → Add New → upload the PDF.
2. Bulletins → Add Bulletin → enter title and optional summary.
3. In the **Bulletin PDF** meta box, click Select PDF and choose the file (or paste the attachment ID).
4. Publish. The bulletin appears on `/bulletins/` newest first.

== Changelog ==

= 1.0.0 =
* Initial release — classic PHP theme matching the Next.js design reference.
