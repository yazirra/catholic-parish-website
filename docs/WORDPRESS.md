# WordPress theme — St. Parish

**Primary production path.** The installable classic theme lives at `wordpress/st-parish/`. The Next.js app at the repo root remains a **design reference** and optional static preview — it is not required to run the parish site in production.

## Install the theme zip (Appearance → Upload)

1. Download `st-parish-wordpress-theme.zip` (from the Project store `media/` folder, or build locally — see below).
2. In WordPress admin: **Appearance → Themes → Add New → Upload Theme**.
3. Choose the zip → **Install Now** → **Activate**.
4. Go to **Appearance → St. Parish Setup** → **Install sample content**.
5. Open the site front end. You should see the full-bleed hero, transparent nav, and page set.

### Local WordPress (VS Code-friendly)

Any of these work:

| Option | Notes |
| ------ | ----- |
| [Local WP](https://localwp.com/) | Create a site → copy `wordpress/st-parish` into `app/public/wp-content/themes/` **or** upload the zip in admin |
| Docker `wordpress` image | Mount the theme folder into `/var/www/html/wp-content/themes/st-parish` |
| XAMPP / MAMP | Place theme under `wp-content/themes/st-parish` |

**Dev loop without zip:** symlink or copy the folder:

```bash
# From this repo
cp -R wordpress/st-parish /path/to/wp-content/themes/st-parish
# Or symlink while iterating
ln -s "$(pwd)/wordpress/st-parish" /path/to/wp-content/themes/st-parish
```

Then activate **St. Parish** in Appearance → Themes.

### Build the zip yourself

```bash
cd wordpress
zip -r st-parish-wordpress-theme.zip st-parish \
  -x "*.DS_Store" -x "*/.git/*"
```

The zip **must** contain a top-level `st-parish/` folder with `style.css` inside (WordPress rejects bare file uploads).

## Sample pages & IA

After **St. Parish Setup**, these pages exist with matching templates:

| Page | Template | Route (pretty permalinks) |
| ---- | -------- | ------------------------- |
| Home (static front) | `front-page.php` | `/` |
| About | About | `/about/` |
| Mass Times | Mass Times | `/mass-times/` |
| Sacraments | Sacraments | `/sacraments/` |
| Ministries | Ministries | `/ministries/` |
| Events | Events | `/events/` |
| Gallery | Gallery | `/gallery/` |
| Contact | Contact | `/contact/` |
| Give | Donate | `/donate/` |
| Bulletins | CPT archive | `/bulletins/` |

Primary + Footer menus are assigned automatically. Enable **Settings → Permalinks → Post name** if URLs look wrong.

## Branding (Customizer)

**Appearance → Customize → Parish Settings**

- **Branding** — parish name, short name, motto, tagline, city, state, diocese, pastor, established year
- **Contact** — address, phone, email, office hours, confession, social URLs
- **Mass Times** — one service per line as `TIME|Name` (e.g. `6:30 AM|First Mass`)

**Appearance → Customize → Site Identity** — upload a square logo (SVG/PNG). Until then the theme ships a gold-disc + forest cross placeholder that pops on the transparent nav.

### Developer hooks (ACF-friendly, no paid plugins required)

```php
// Override any single setting key (parish_name, motto, mass_sunday, …)
add_filter( 'st_parish_setting', function ( $value, $key ) {
    return $value;
}, 10, 2 );

// Replace the whole Mass schedule array
add_filter( 'st_parish_mass_schedule', function ( $schedule ) {
    return $schedule;
} );
```

## Add a bulletin PDF

1. **Media → Add New** — upload `bulletin-YYYY-MM-DD.pdf`.
2. **Bulletins → Add Bulletin** — title (e.g. liturgical week), optional excerpt/summary, set the publish date.
3. In the **Bulletin PDF** side meta box → **Select PDF** → choose the file → **Publish**.
4. Visit `/bulletins/` — newest first; **Download PDF** links to the Media Library file.

Sample PDFs ship inside the theme (`assets/bulletins/`) and are imported by St. Parish Setup.

## Design tokens

Same sacred Nigerian Catholic direction as the Next.js reference:

| Token | Role |
| ----- | ---- |
| `--forest` / `--forest-deep` | Primary brand green |
| `--gold` / `--gold-soft` | Accent & logo pop |
| `--stone` / `--paper` | Warm page atmosphere |
| `--ink` / `--ink-soft` | Body text |
| Cormorant Garamond | Display headings |
| Source Sans 3 | Body |

Do **not** introduce purple gradients, cream+terracotta defaults, or pill CTAs.

## Theme map

```
wordpress/st-parish/
  style.css                 # Theme header (required)
  functions.php
  front-page.php            # Home
  header.php / footer.php
  archive-st_bulletin.php   # /bulletins/
  page-templates/           # About, Mass Times, …
  inc/customizer.php        # Parish Settings
  inc/bulletins.php         # CPT + PDF meta
  inc/setup-content.php     # Sample installer
  assets/css/theme.css
  assets/js/theme.js
  assets/branding/logo.svg
  assets/images/            # Hero + gallery placeholders
  assets/bulletins/         # Sample PDFs
  readme.txt
```

## Coexistence with Next.js

| Path | Role |
| ---- | ---- |
| `wordpress/st-parish/` | **Production CMS theme** (this doc) |
| Repo root Next.js app | Design reference / optional static demo (`npm run dev`) |

Keep both in the repo. Prefer WordPress for parish staff editing (pages, bulletins, Customizer). Use Next.js only when iterating on pure front-end design before porting CSS/markup.
