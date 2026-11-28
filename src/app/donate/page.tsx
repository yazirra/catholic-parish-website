import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Give",
  description: `Support the mission of ${parish.name} through your gifts.`,
};

const funds = [
  {
    title: "Sunday Offertory",
    body: "Sustains daily parish operations, liturgy, and pastoral care.",
  },
  {
    title: "Building & Maintenance",
    body: "Care for the church, rectory, and grounds entrusted to us.",
  },
  {
    title: "Charity & Outreach",
    body: "Supports the poor, sick, and vulnerable in our community.",
  },
];

export default function DonatePage() {
  return (
    <>
      <PageHero
        title="Give / Donate"
        subtitle="Stewardship is an act of worship. Payment links are stubs until you connect a provider."
      />

      <section className="mx-auto max-w-4xl px-5 py-16 md:px-8 md:py-20">
        <p className="max-w-2xl text-lg leading-relaxed text-ink-soft">
          Thank you for considering a gift to {parish.name}. Your generosity
          enables worship, catechesis, and charity across {parish.city}.
        </p>

        <div className="mt-12 space-y-0">
          {funds.map((fund) => (
            <article
              key={fund.title}
              className="border-b border-stone-mid py-7 first:border-t"
            >
              <h2 className="font-display text-2xl text-forest">{fund.title}</h2>
              <p className="mt-2 text-ink-soft">{fund.body}</p>
            </article>
          ))}
        </div>

        <aside className="mt-12 border border-gold/40 bg-stone/50 p-6 md:p-8">
          <h2 className="font-display text-xl text-forest">
            How to give (placeholder)
          </h2>
          <ul className="mt-4 list-disc space-y-2 pl-5 text-ink-soft">
            <li>Bank transfer — account details TBA</li>
            <li>USSD / mobile money — details TBA</li>
            <li>In-person at Mass or the parish office</li>
            <li>Online payment link — connect Paystack / Flutterwave later</li>
          </ul>
          <button type="button" className="btn-primary mt-6" disabled>
            Online giving coming soon
          </button>
        </aside>
      </section>
    </>
  );
}
