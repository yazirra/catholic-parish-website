import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Sacraments",
  description: `Sacraments of initiation, healing, and service at ${parish.name}.`,
};

const sacraments = [
  {
    title: "Baptism",
    body: "Welcome new life in Christ. Contact the parish office to schedule infant baptism or inquire about the RCIA process for adults.",
  },
  {
    title: "Eucharist",
    body: "The source and summit of our faith. First Holy Communion preparation is offered for children; adults are welcome through RCIA.",
  },
  {
    title: "Confirmation",
    body: "Strengthen the gifts of the Holy Spirit. Youth and adult Confirmation programs run on the diocesan calendar.",
  },
  {
    title: "Reconciliation",
    body: `Celebrate God’s mercy. ${parish.confession}`,
  },
  {
    title: "Anointing of the Sick",
    body: "Request anointing for those who are ill, preparing for surgery, or homebound. Call the parish office.",
  },
  {
    title: "Holy Matrimony",
    body: "Begin marriage preparation at least six months before your preferred wedding date. Couples meet with the pastor for formation.",
  },
  {
    title: "Holy Orders",
    body: "Pray for vocations. Those discerning priesthood or religious life are encouraged to speak with the pastor.",
  },
];

export default function SacramentsPage() {
  return (
    <>
      <PageHero
        title="Sacraments"
        subtitle="Channels of grace for every season of Christian life."
      />

      <section className="mx-auto max-w-4xl px-5 py-16 md:px-8 md:py-20">
        <div className="space-y-0">
          {sacraments.map((item) => (
            <article
              key={item.title}
              className="border-b border-stone-mid py-8 first:border-t"
            >
              <h2 className="font-display text-2xl text-forest md:text-3xl">
                {item.title}
              </h2>
              <p className="mt-3 max-w-2xl text-ink-soft leading-relaxed">
                {item.body}
              </p>
            </article>
          ))}
        </div>
      </section>
    </>
  );
}
