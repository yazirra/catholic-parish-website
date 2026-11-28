import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Events & News",
  description: `Parish events and news from ${parish.name}.`,
};

const events = [
  {
    date: "Date TBA",
    category: "Liturgy",
    title: "Parish Feast Day",
    body: "Solemn Mass in honour of our patron, followed by fellowship and cultural celebration.",
  },
  {
    date: "Date TBA",
    category: "Formation",
    title: "Lenten Retreat",
    body: "A day of prayer, confession, and reflection to deepen conversion of heart.",
  },
  {
    date: "Date TBA",
    category: "Community",
    title: "Harvest & Thanksgiving",
    body: "Annual harvest thanksgiving Mass and fundraising for parish mission priorities.",
  },
  {
    date: "Ongoing",
    category: "News",
    title: "Weekly parish bulletin",
    body: "Placeholder for bulletin downloads and announcements. Connect a CMS or PDF library later.",
  },
];

export default function EventsPage() {
  return (
    <>
      <PageHero
        title="Events & News"
        subtitle="Stay connected with the life of the parish."
      />

      <section className="mx-auto max-w-4xl px-5 py-16 md:px-8 md:py-20">
        <ul>
          {events.map((event) => (
            <li
              key={event.title}
              className="border-b border-stone-mid py-8 first:border-t"
            >
              <div className="flex flex-wrap items-center gap-3 text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                <span>{event.date}</span>
                <span aria-hidden>·</span>
                <span>{event.category}</span>
              </div>
              <h2 className="mt-2 font-display text-2xl text-forest md:text-3xl">
                {event.title}
              </h2>
              <p className="mt-3 max-w-2xl text-ink-soft leading-relaxed">
                {event.body}
              </p>
            </li>
          ))}
        </ul>
      </section>
    </>
  );
}
