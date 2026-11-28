import Link from "next/link";
import { navLinks, parish } from "@/config/parish";

export function Footer() {
  const year = new Date().getFullYear();

  return (
    <footer className="bg-forest-deep text-stone">
      <div className="mx-auto grid max-w-7xl gap-10 px-5 py-14 md:grid-cols-3 md:px-8 md:py-16">
        <div>
          <p className="font-display text-2xl text-white">{parish.name}</p>
          <p className="mt-2 text-sm italic text-gold-soft">{parish.motto}</p>
          <p className="mt-4 max-w-sm text-sm leading-relaxed text-stone-mid">
            Serving the faithful in {parish.city}, {parish.state} · Diocese of{" "}
            {parish.diocese}
          </p>
        </div>

        <div>
          <h2 className="text-sm font-semibold uppercase tracking-[0.16em] text-gold">
            Visit
          </h2>
          <address className="mt-4 not-italic text-sm leading-relaxed text-stone-mid">
            {parish.address.line1}
            <br />
            {parish.address.line2}
            <br />
            {parish.address.country}
          </address>
          <p className="mt-4 text-sm text-stone-mid">
            <a className="hover:text-gold-soft" href={`tel:${parish.phone}`}>
              {parish.phone}
            </a>
            <br />
            <a className="hover:text-gold-soft" href={`mailto:${parish.email}`}>
              {parish.email}
            </a>
          </p>
        </div>

        <div>
          <h2 className="text-sm font-semibold uppercase tracking-[0.16em] text-gold">
            Explore
          </h2>
          <ul className="mt-4 grid grid-cols-2 gap-x-4 gap-y-2 text-sm text-stone-mid">
            {navLinks.map((link) => (
              <li key={link.href}>
                <Link className="hover:text-gold-soft" href={link.href}>
                  {link.label}
                </Link>
              </li>
            ))}
          </ul>
        </div>
      </div>

      <div className="border-t border-white/10">
        <div className="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-stone-deep md:flex-row md:items-center md:justify-between md:px-8">
          <p>
            © {year} {parish.name}. All rights reserved.
          </p>
          <p>Placeholder content — update branding in src/config/parish.ts</p>
        </div>
      </div>
    </footer>
  );
}
