# Catholic Parish Website

A clean, modern Nigerian Catholic parish brochure site built with **Next.js (App Router)**, **TypeScript**, and **Tailwind CSS**. Placeholder branding throughout — swap parish name, motto, logo, and contact details in one config file.

## Quick start (VS Code)

```bash
# 1. Clone
git clone https://github.com/yazirra/catholic-parish-website.git
cd catholic-parish-website

# 2. Install dependencies
npm install

# 3. Start the local dev server
npm run dev
```

Then open the folder in VS Code (`File → Open Folder…`) and visit [http://localhost:3000](http://localhost:3000).

### Scripts

| Command         | Description                          |
| --------------- | ------------------------------------ |
| `npm run dev`   | Dev server with Turbopack            |
| `npm run build` | Production build                     |
| `npm run start` | Serve the production build           |
| `npm run lint`  | ESLint                               |

## Requirements

- Node.js 20+ (22 recommended)
- npm 10+

## Project structure

```
src/
  app/                 # App Router pages (Home, About, Mass Times, Bulletins, …)
  components/          # Header, Hero, Footer, shared UI
  config/parish.ts     # ★ Branding & content config (edit here first)
  config/bulletins.ts  # ★ Weekly bulletin PDF list
public/
  branding/logo.svg    # ★ Swap parish logo here
  bulletins/           # ★ Drop new bulletin PDFs here
  images/              # Hero & gallery photography
docs/
  DEVELOPMENT.md       # Standards for future developers
```

## Change branding (name, motto, logo)

1. Edit `src/config/parish.ts` — name, motto, city, diocese, contact, mass times.
2. Replace `public/branding/logo.svg` (keep the path, or update `logoPath` in config).
3. Optionally update hero/gallery images under `public/images/`.

## Add a parish bulletin PDF

1. Save the PDF under `public/bulletins/` (e.g. `bulletin-2025-11-30.pdf`).
2. Open `src/config/bulletins.ts` and add an entry at the **top** of the `bulletins` array (newest first):

```ts
{
  title: "1st Sunday of Advent",
  date: "2025-11-30",
  dateLabel: "30 November 2025",
  pdfPath: "/bulletins/bulletin-2025-11-30.pdf",
  summary: "Optional one-line note for visitors.",
},
```

3. Visit `/bulletins` locally to confirm the download link works.

Visitors reach bulletins from the primary nav (**Bulletins**), the homepage “Parish Life” section, and a link on **Events & News**.

See [docs/DEVELOPMENT.md](./docs/DEVELOPMENT.md) for design tokens, content editing, and deployment notes.

## Design direction

Warm stone, gold, and deep forest green — a dignified Catholic palette suited to a Nigerian parish. Transparent sticky navigation over a full-bleed hero; logo is designed to stand out on the dark hero wash.

## License

Private parish project unless otherwise stated. Placeholder photography from Unsplash — replace with parish-owned images before production launch.
