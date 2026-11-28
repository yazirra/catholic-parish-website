# Development standards

Guidance for anyone extending this parish website.

## Stack

- **Next.js 15** App Router + React 19
- **TypeScript**
- **Tailwind CSS v4** (via `@import "tailwindcss"` in `globals.css`)
- Google fonts via `next/font`: **Cormorant Garamond** (display) + **Source Sans 3** (body)

Keep dependencies lean. Prefer static content and simple client islands (`Header`, `Reveal`) over a CMS until the parish needs one.

## Folder layout

| Path | Purpose |
| ---- | ------- |
| `src/config/parish.ts` | Single source of truth for branding & mass times |
| `src/config/bulletins.ts` | Weekly bulletin PDF list (title, date, path) |
| `src/components/` | Shared layout and UI |
| `src/app/<route>/page.tsx` | One folder per page |
| `public/branding/` | Logo and brand assets |
| `public/bulletins/` | Downloadable parish bulletin PDFs |
| `public/images/` | Photography |
| `docs/` | Developer documentation |

## Branding swap checklist

1. Update fields in `src/config/parish.ts`.
2. Replace `public/branding/logo.svg` (square SVG works best in the nav).
3. Refresh `public/images/hero-church.jpg` and gallery assets.
4. Search the repo for remaining `[Parish Name]`, `TBA`, and `TBD` placeholders.
5. Update `metadata` descriptions if the tagline changes significantly.

## Design tokens

Defined as CSS variables in `src/app/globals.css`:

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

- Static-friendly brochure site; deploy to **Vercel**, **Netlify**, or any Node host that supports Next.js.
- Set the production domain in your host dashboard; no env vars required for the placeholder site.
- Before launch: replace Unsplash images with licensed parish photography, connect the contact form, and enable a real giving provider.
- Run `npm run build` locally to catch type and lint issues before shipping.

## Git conventions

- Feature branches for non-trivial work: `cursor/<short-description>`.
- Keep commits focused (content vs. design tokens vs. layout).
- Do not commit `.env` files if you later add secrets for forms/payments.
