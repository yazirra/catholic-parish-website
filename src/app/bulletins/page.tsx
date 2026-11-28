import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { Reveal } from "@/components/Reveal";
import { bulletins } from "@/config/bulletins";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Parish Bulletins",
  description: `Download weekly parish bulletins from ${parish.name}.`,
};

export default function BulletinsPage() {
  return (
    <>
      <PageHero
        title="Parish Bulletins"
        subtitle="Download the weekly bulletin as a PDF — readings, announcements, and parish life at a glance."
      />

      <section className="mx-auto max-w-4xl px-5 py-16 md:px-8 md:py-20">
        <Reveal>
          <p className="max-w-2xl text-ink-soft leading-relaxed">
            Bulletins are listed newest first. Open or save a PDF from the
            download link. Parish staff can add new issues by placing a file in{" "}
            <code className="text-sm text-forest">public/bulletins/</code> and
            updating the list in{" "}
            <code className="text-sm text-forest">src/config/bulletins.ts</code>.
          </p>
        </Reveal>

        {bulletins.length === 0 ? (
          <p className="mt-12 text-ink-soft">
            No bulletins published yet. Check back soon.
          </p>
        ) : (
          <ul className="mt-12">
            {bulletins.map((bulletin, i) => (
              <li
                key={bulletin.pdfPath}
                className="border-b border-stone-mid py-8 first:border-t"
              >
                <Reveal delay={i > 0}>
                  <time
                    dateTime={bulletin.date}
                    className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted"
                  >
                    {bulletin.dateLabel}
                  </time>
                  <h2 className="mt-2 font-display text-2xl text-forest md:text-3xl">
                    {bulletin.title}
                  </h2>
                  {bulletin.summary ? (
                    <p className="mt-3 max-w-2xl text-ink-soft leading-relaxed">
                      {bulletin.summary}
                    </p>
                  ) : null}
                  <a
                    href={bulletin.pdfPath}
                    download
                    className="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-forest-mid underline decoration-gold underline-offset-4 hover:text-gold-muted"
                    aria-label={`Download PDF: ${bulletin.title}, ${bulletin.dateLabel}`}
                  >
                    Download PDF
                    <span aria-hidden className="no-underline">
                      ↓
                    </span>
                  </a>
                </Reveal>
              </li>
            ))}
          </ul>
        )}
      </section>
    </>
  );
}
