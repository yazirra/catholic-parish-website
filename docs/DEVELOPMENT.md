# Development standards

Guidance for anyone extending this parish website.

## Production vs design reference

| Track | Role |
| ----- | ---- |
| **`wordpress/st-parish/`** | **Primary production path** — installable classic WordPress theme |
| Repo-root **Next.js** app | Design reference / optional local preview |

WordPress install, Customizer, bulletins, and sample content: **[WORDPRESS.md](./WORDPRESS.md)**.

## Stack

### WordPress (production)

- Classic PHP theme (WP 6.4+, PHP 8.0+)
- Customizer panel **Parish Settings** + `st_bulletin` CPT for PDF bulletins
- CSS tokens in `wordpress/st-parish/assets/css/theme.css`
- Google fonts: **Cormorant Garamond** + **Source Sans 3**

### Next.js (design reference only)

- **Next.js 15** App Router + React 19 + TypeScript + Tailwind CSS v4
- Config: `src/config/parish.ts`, `src/config/bulletins.ts`

## Folder layout

| Path | Purpose |
| ---- | ------- |
| `wordpress/st-parish/` | ★ Installable WordPress theme (production) |
| `docs/WORDPRESS.md` | ★ WP install, setup, bulletin PDFs |
| `src/config/parish.ts` | Next.js branding & mass times (design reference) |
| `src/config/bulletins.ts` | Next.js bulletin PDF list |
| `src/components/` | Next.js shared UI |
| `src/app/<route>/page.tsx` | Next.js pages |
| `public/branding/` | Next.js logo |
| `public/bulletins/` | Next.js sample PDFs |
| `public/images/` | Shared photography sources |
| `docs/` | Developer documentation |

## Branding swap checklist

### WordPress (preferred)

1. **Appearance → Customize → Parish Settings** — name, motto, contact, Mass times.
2. **Appearance → Customize → Site Identity** — logo (or replace `wordpress/st-parish/assets/branding/logo.svg`).
3. Replace hero/gallery under `wordpress/st-parish/assets/images/` (or Media Library + template edits).
4. Search for remaining `[Parish Name]`, `TBA`, and `TBD` placeholders.

### Next.js design reference

1. Update fields in `src/config/parish.ts`.
2. Replace `public/branding/logo.svg`.
3. Refresh `public/images/hero-church.jpg` and gallery assets.

## Design tokens

Defined as CSS variables in `wordpress/st-parish/assets/css/theme.css` (and mirrored in `src/app/globals.css`):

| Token | Role |
| ----- | ---- |
| `--forest` / `--forest-deep` | Primary brand green |
| `--gold` / `--gold-soft` | Accent & logo pop |
| `--stone` / `--paper` | Warm page atmosphere |
| `--ink` / `--ink-soft` | Body text |

**Do not** introduce purple-on-white themes, cream+terracotta defaults, broadsheet layouts, emoji clutter, glow effects, or pill-shaped CTAs. Prefer full-bleed photography and clear typographic hierarchy.

## Content editing

- Homepage copy lives in `src/app/page.tsx` (plus shared config).
- Inner pages are self-contained under `src/app/*/page.tsx`.
- Nav links are declared in `navLinks` inside `parish.ts`.
- Contact form and donate buttons are **stubs** — wire to email/API or Paystack/Flutterwave when ready.

## Adding a bulletin PDF

Parish staff can publish a new weekly bulletin without redesigning the page:

1. Export or save the bulletin as a PDF.
2. Place it in `public/bulletins/` with a clear filename, e.g. `bulletin-YYYY-MM-DD.pdf`.
3. Edit `src/config/bulletins.ts` — insert a new object at the **top** of the `bulletins` array (list is newest-first):
   - `title` — liturgical or week title shown on `/bulletins`
   - `date` — ISO `YYYY-MM-DD` (sorting / `<time datetime>`)
   - `dateLabel` — visitor-facing date string
   - `pdfPath` — public URL, must match the file under `public/` (e.g. `/bulletins/bulletin-2025-11-30.pdf`)
   - `summary` — optional one-line description
4. Run `npm run dev` and open [http://localhost:3000/bulletins](http://localhost:3000/bulletins). Use **Download PDF** to verify.

Two placeholder sample PDFs ship under `public/bulletins/` so downloads work out of the box. Replace them with real parish files when ready.

The Bulletins page uses the same list layout as Events (bordered rows, not card grids) so it stays consistent with the existing design language.

## Accessibility & SEO

- Semantic landmarks: `header`, `main`, `footer`, `nav`, `address`.
- Meaningful `alt` text on images; decorative overlays use `aria-hidden`.
- Page-level `metadata` (title template + description) in `layout.tsx` and each route.
- Respect `prefers-reduced-motion` (hero animation and reveals disabled).

## Motion

Intentional, limited motion:

1. Hero image slow drift (`.hero-media`)
2. Nav background transition on scroll
3. Section reveal on scroll (`.reveal`)

## Local workflow (VS Code)

```bash
npm install
npm run dev
```

Open the project root in VS Code. Optional: install the ESLint and Tailwind CSS IntelliSense extensions.

### Quick smoke checks

1. Home (`/`) — hero, welcome, mass preview, events links including **Parish bulletins (PDF)**.
2. Nav → **Bulletins** → `/bulletins` lists issues; each **Download PDF** opens/saves a file.
3. Events page links through to Bulletins.
4. Mobile menu includes Bulletins.

## Offline source zip (backup)

An offline zip of the project source (excluding `node_modules`, `.next`, and `.git`) may be kept in the Project store at `media/catholic-parish-website.zip` for local keep/backup on Yakubu’s computer. **That zip is a convenience archive — not a substitute for `git clone`.** Prefer cloning the GitHub repo for day-to-day work so history and updates stay available.

## Deployment notes

- **Production:** host WordPress (managed WP, Local → staging, or any PHP host). Upload `st-parish-wordpress-theme.zip` or deploy `wordpress/st-parish/` into `wp-content/themes/`.
- **Design preview only:** Next.js can deploy to **Vercel** / **Netlify**; not required for parish staff workflows.
- Before launch: replace Unsplash images with licensed parish photography, connect the contact form (WP plugin or endpoint), and enable a real giving provider (Paystack / Flutterwave).

## Git conventions

- Feature branches for non-trivial work: `cursor/<short-description>`.
- Keep commits focused (content vs. design tokens vs. layout).
- Do not commit `.env` files if you later add secrets for forms/payments.
