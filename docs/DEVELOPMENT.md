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
| `src/components/` | Shared layout and UI |
| `src/app/<route>/page.tsx` | One folder per page |
| `public/branding/` | Logo and brand assets |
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

## Deployment notes

- Static-friendly brochure site; deploy to **Vercel**, **Netlify**, or any Node host that supports Next.js.
- Set the production domain in your host dashboard; no env vars required for the placeholder site.
- Before launch: replace Unsplash images with licensed parish photography, connect the contact form, and enable a real giving provider.
- Run `npm run build` locally to catch type and lint issues before shipping.

## Git conventions

- Feature branches for non-trivial work: `cursor/<short-description>`.
- Keep commits focused (content vs. design tokens vs. layout).
- Do not commit `.env` files if you later add secrets for forms/payments.
