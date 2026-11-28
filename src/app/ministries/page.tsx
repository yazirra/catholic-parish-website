import type { Metadata } from "next";
import Link from "next/link";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Ministries",
  description: `Parish ministries and groups at ${parish.name}.`,
};

const ministries = [
  {
    title: "Liturgical Ministers",
    body: "Readers, altar servers, ushers, choir, and extraordinary ministers of Holy Communion.",
  },
  {
    title: "Catechesis & Faith Formation",
    body: "Children’s catechism, RCIA, and adult Bible study for lifelong discipleship.",
  },
  {
    title: "Youth & Young Adults",
    body: "Formation, fellowship, and service for teenagers and young professionals.",
  },
  {
    title: "Women’s & Men’s Apostolate",
    body: "Prayer groups and outreach societies serving parish and neighbourhood.",
  },
  {
    title: "Charity & Justice",
    body: "Care for the sick, support for families in need, and local outreach projects.",
  },
  {
    title: "Parish Council & Committees",
    body: "Stewardship, building & grounds, communications, and pastoral planning.",
  },
];

export default function MinistriesPage() {
  return (
    <>
      <PageHero
        title="Ministries"
        subtitle="Use your gifts to build up the Body of Christ in our parish."
      />

      <section className="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-20">
        <div className="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
          {ministries.map((m) => (
            <article
              key={m.title}
              className="border-t-2 border-gold pt-5"
            >
              <h2 className="font-display text-2xl text-forest">{m.title}</h2>
              <p className="mt-3 text-ink-soft leading-relaxed">{m.body}</p>
            </article>
          ))}
        </div>

        <p className="mt-12 max-w-2xl text-ink-soft">
          Interested in serving?{" "}
          <Link
            href="/contact"
            className="font-semibold text-forest-mid underline decoration-gold underline-offset-4"
          >
            Contact the parish office
          </Link>{" "}
          and we will connect you with a ministry coordinator.
        </p>
      </section>
    </>
  );
}
