# Catholic Parish Website

Installable **WordPress theme** for a Nigerian Catholic parish, plus a **Next.js design reference** that shares the same visual direction (forest green, warm gold, transparent nav with a popping logo).

Placeholder branding throughout — swap parish name, motto, logo, contact, and Mass times in the WordPress Customizer (or in the Next.js config if you only preview the design app).

## Primary path: WordPress theme

Theme folder: [`wordpress/st-parish/`](./wordpress/st-parish/)

### Upload & activate

1. Use the prebuilt zip `st-parish-wordpress-theme.zip` (Project store `media/`, or build with the command below).
2. WordPress admin → **Appearance → Themes → Add New → Upload Theme** → install → activate.
3. **Appearance → St. Parish Setup** → **Install sample content**.
4. **Appearance → Customize → Parish Settings** for branding / Mass times.
5. **Appearance → Customize → Site Identity** for logo (optional).

```bash
# Build installable zip from this repo
cd wordpress
zip -r st-parish-wordpress-theme.zip st-parish -x "*.DS_Store"
```

Full install, bulletin PDF workflow, and local WP / VS Code notes: **[docs/WORDPRESS.md](./docs/WORDPRESS.md)**.

### Add a parish bulletin (WordPress)

1. Media → Add New → upload the PDF.
2. Bulletins → Add Bulletin → title + date.
3. Select PDF in the Bulletin PDF meta box → Publish.
4. Visit `/bulletins/`.

## Secondary: Next.js design reference

Useful for front-end iteration. Not required for production.

```bash
npm install
npm run dev
```

Open [http://localhost:3000](http://localhost:3000). Branding: `src/config/parish.ts`. Next.js bulletins: `src/config/bulletins.ts` + `public/bulletins/`.

See [docs/DEVELOPMENT.md](./docs/DEVELOPMENT.md) for Next.js conventions.

### Scripts (Next.js only)

| Command         | Description               |
| --------------- | ------------------------- |
| `npm run dev`   | Dev server with Turbopack |
| `npm run build` | Production build          |
| `npm run start` | Serve production build    |
| `npm run lint`  | ESLint                    |

## Requirements

- **WordPress:** 6.4+, PHP 8.0+
- **Next.js preview (optional):** Node.js 20+ (22 recommended)

## Design direction

Warm stone, gold, and deep forest green — a dignified Catholic palette suited to a Nigerian parish. Transparent sticky navigation over a full-bleed hero; logo is designed to stand out on the dark hero wash.

## License

Private parish project unless otherwise stated. Placeholder photography from Unsplash — replace with parish-owned images before production launch. Theme code: GPLv2 or later (WordPress requirement).
