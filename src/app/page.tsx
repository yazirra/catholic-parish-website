import Image from "next/image";
import Link from "next/link";
import { Hero } from "@/components/Hero";
import { Reveal } from "@/components/Reveal";
import { SectionHeading } from "@/components/SectionHeading";
import { parish } from "@/config/parish";

const highlights = [
  {
    title: "Worship",
    body: "Join us for daily and Sunday Mass in a community of prayer and thanksgiving.",
    href: "/mass-times",
  },
  {
    title: "Sacraments",
    body: "Baptism, Eucharist, Confirmation, Marriage, and more — walk with Christ.",
    href: "/sacraments",
  },
  {
    title: "Serve",
    body: "Find your place in parish ministries that serve God and neighbour.",
    href: "/ministries",
  },
];

const upcoming = [
  {
    date: "Sun · TBA",
    title: "Parish Feast Day Mass",
    detail: "Solemn Mass followed by fellowship in the parish hall.",
  },
  {
    date: "Sat · TBA",
    title: "Youth & Young Adults Gathering",
    detail: "Prayer, formation, and community for ages 15–35.",
  },
  {
    date: "Wed · TBA",
    title: "Bible Study & Adoration",
    detail: "Evening reflection on the Sunday readings.",
  },
];

export default function HomePage() {
  return (
    <>
      <Hero />

      <section className="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-24">
        <Reveal>
          <SectionHeading
            eyebrow="Welcome"
            title="A home for faith in Nigeria"
            description={`Whether you are new to ${parish.city} or lifelong parishioners, you are welcome at ${parish.shortName}. Come pray with us, celebrate the sacraments, and grow in holiness together.`}
          />
        </Reveal>

        <div className="mt-12 grid gap-10 md:grid-cols-3 md:gap-8">
          {highlights.map((item, i) => (
            <Reveal key={item.title} delay={i > 0}>
              <article className="border-t border-gold/40 pt-6">
                <h3 className="font-display text-2xl text-forest">{item.title}</h3>
                <p className="mt-3 text-ink-soft leading-relaxed">{item.body}</p>
                <Link
                  href={item.href}
                  className="mt-5 inline-block text-sm font-semibold text-forest-mid underline decoration-gold underline-offset-4 hover:text-gold-muted"
                >
                  Learn more
                </Link>
              </article>
            </Reveal>
          ))}
        </div>
      </section>

      <section className="bg-forest text-white">
        <div className="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 md:grid-cols-2 md:gap-16 md:px-8 md:py-24">
          <Reveal>
            <div className="relative aspect-[4/5] overflow-hidden md:aspect-[5/6]">
              <Image
                src="/images/about-parish.jpg"
                alt="Candlelight illuminating a sacred space"
                fill
                sizes="(max-width: 768px) 100vw, 50vw"
                className="object-cover"
              />
            </div>
          </Reveal>
          <Reveal delay>
            <SectionHeading
              light
              eyebrow="Our Parish"
              title="Rooted in tradition, alive in community"
              description={`Established ${parish.established}, ${parish.name} serves families across ${parish.city} under the pastoral care of ${parish.pastor}. Our motto — “${parish.motto}” — guides how we worship, teach, and serve.`}
            />
            <div className="mt-8 flex flex-wrap gap-3">
              <Link href="/about" className="btn-primary">
                About Us
              </Link>
              <Link href="/contact" className="btn-ghost">
                Visit & Contact
              </Link>
            </div>
          </Reveal>
        </div>
      </section>

      <section className="mx-auto max-w-7xl px-5 py-16 md:px-8 md:py-24">
        <div className="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16">
          <Reveal>
            <SectionHeading
              eyebrow="This Week"
              title="Mass & confession"
              description="Join the liturgy. Times below are placeholders — update them in the parish config."
            />
            <div className="mt-8 space-y-6">
              {parish.massTimes.slice(0, 2).map((block) => (
                <div key={block.day} className="border-l-2 border-gold pl-5">
                  <h3 className="font-display text-xl text-forest">{block.day}</h3>
                  <ul className="mt-2 space-y-1.5 text-ink-soft">
                    {block.services.map((s) => (
                      <li key={`${block.day}-${s.time}`} className="flex gap-4">
                        <span className="w-20 shrink-0 font-semibold text-forest-mid">
                          {s.time}
                        </span>
                        <span>{s.name}</span>
                      </li>
                    ))}
                  </ul>
                </div>
              ))}
            </div>
            <p className="mt-6 text-sm text-ink-soft">
              Confession: {parish.confession}
            </p>
            <Link
              href="/mass-times"
              className="mt-6 inline-block text-sm font-semibold text-forest-mid underline decoration-gold underline-offset-4"
            >
              Full schedule
            </Link>
          </Reveal>

          <Reveal delay>
            <SectionHeading eyebrow="Parish Life" title="Upcoming events" />
            <ul className="mt-8 space-y-0">
              {upcoming.map((event) => (
                <li
                  key={event.title}
                  className="border-b border-stone-mid py-5 first:border-t"
                >
                  <p className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                    {event.date}
                  </p>
                  <h3 className="mt-1 font-display text-xl text-forest">
                    {event.title}
                  </h3>
                  <p className="mt-1 text-sm text-ink-soft">{event.detail}</p>
                </li>
              ))}
            </ul>
            <div className="mt-6 flex flex-wrap gap-x-6 gap-y-2">
              <Link
                href="/events"
                className="inline-block text-sm font-semibold text-forest-mid underline decoration-gold underline-offset-4"
              >
                All events & news
              </Link>
              <Link
                href="/bulletins"
                className="inline-block text-sm font-semibold text-forest-mid underline decoration-gold underline-offset-4"
              >
                Parish bulletins (PDF)
              </Link>
            </div>
          </Reveal>
        </div>
      </section>

      <section className="border-y border-stone-mid bg-stone/60">
        <div className="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-5 py-14 md:flex-row md:items-center md:px-8 md:py-16">
          <Reveal>
            <div>
              <h2 className="font-display text-3xl text-forest md:text-4xl">
                Support the mission of our parish
              </h2>
              <p className="mt-3 max-w-xl text-ink-soft">
                Your gifts sustain worship, catechesis, charity, and care for
                our church home. Giving details are placeholders for now.
              </p>
            </div>
          </Reveal>
          <Reveal delay>
            <Link href="/donate" className="btn-primary shrink-0">
              Give / Donate
            </Link>
          </Reveal>
        </div>
      </section>
    </>
  );
}
