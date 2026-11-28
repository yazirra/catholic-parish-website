import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Mass Times",
  description: `Sunday and weekday Mass schedule at ${parish.name}.`,
};

export default function MassTimesPage() {
  return (
    <>
      <PageHero
        title="Mass Times"
        subtitle="Come and worship. Schedule below is placeholder content — edit in src/config/parish.ts."
      />

      <section className="mx-auto max-w-4xl px-5 py-16 md:px-8 md:py-20">
        <div className="space-y-10">
          {parish.massTimes.map((block) => (
            <div key={block.day}>
              <h2 className="font-display text-2xl text-forest md:text-3xl">
                {block.day}
              </h2>
              <div className="section-rule" />
              <ul className="mt-5 divide-y divide-stone-mid border-y border-stone-mid">
                {block.services.map((service) => (
                  <li
                    key={`${block.day}-${service.time}`}
                    className="flex flex-wrap items-baseline justify-between gap-2 py-4"
                  >
                    <span className="font-semibold text-forest-mid">
                      {service.time}
                    </span>
                    <span className="text-ink-soft">{service.name}</span>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>

        <aside className="mt-12 border border-stone-mid bg-stone/50 p-6 md:p-8">
          <h2 className="font-display text-xl text-forest">
            Confession & office
          </h2>
          <p className="mt-3 text-ink-soft">
            <strong className="text-forest">Confession:</strong>{" "}
            {parish.confession}
          </p>
          <p className="mt-2 text-ink-soft">
            <strong className="text-forest">Parish office:</strong>{" "}
            {parish.officeHours}
          </p>
        </aside>
      </section>
    </>
  );
}
