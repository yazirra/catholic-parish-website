import type { Metadata } from "next";
import Image from "next/image";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "About",
  description: `Learn about ${parish.name}, our history, pastor, and mission in ${parish.city}, Nigeria.`,
};

export default function AboutPage() {
  return (
    <>
      <PageHero
        title="About Our Parish"
        subtitle="Faith, community, and service under the patronage of St. [Parish Name]."
      />

      <section className="mx-auto grid max-w-7xl gap-12 px-5 py-16 md:grid-cols-2 md:items-center md:px-8 md:py-20">
        <div className="relative aspect-[4/5] overflow-hidden">
          <Image
            src="/images/about-parish.jpg"
            alt="Quiet sacred light in the church"
            fill
            sizes="(max-width: 768px) 100vw, 50vw"
            className="object-cover"
          />
        </div>
        <div>
          <p className="text-xs font-semibold uppercase tracking-[0.2em] text-gold-muted">
            Our Story
          </p>
          <h2 className="mt-2 font-display text-3xl text-forest md:text-4xl">
            Welcoming every soul who seeks Christ
          </h2>
          <div className="section-rule" />
          <div className="mt-5 space-y-4 text-ink-soft leading-relaxed">
            <p>
              {parish.name} is a Roman Catholic parish of the Diocese of{" "}
              {parish.diocese}, serving the people of {parish.city},{" "}
              {parish.state}, Nigeria. Placeholder history will be replaced with
              your founding story, milestones, and the saints who inspire this
              community.
            </p>
            <p>
              Under the pastoral leadership of {parish.pastor}, we celebrate the
              Eucharist, form disciples, and reach out in charity — living our
              motto: <em className="text-forest">{parish.motto}</em>.
            </p>
          </div>
        </div>
      </section>

      <section className="bg-stone/70">
        <div className="mx-auto grid max-w-7xl gap-8 px-5 py-14 md:grid-cols-3 md:px-8 md:py-16">
          {[
            {
              label: "Pastor",
              value: parish.pastor,
            },
            {
              label: "Diocese",
              value: `Diocese of ${parish.diocese}`,
            },
            {
              label: "Established",
              value: parish.established,
            },
          ].map((item) => (
            <div key={item.label} className="border-l-2 border-gold pl-5">
              <p className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                {item.label}
              </p>
              <p className="mt-2 font-display text-2xl text-forest">
                {item.value}
              </p>
            </div>
          ))}
        </div>
      </section>
    </>
  );
}
