import type { Metadata } from "next";
import { PageHero } from "@/components/PageHero";
import { parish } from "@/config/parish";

export const metadata: Metadata = {
  title: "Contact",
  description: `Contact ${parish.name} in ${parish.city}, Nigeria.`,
};

export default function ContactPage() {
  return (
    <>
      <PageHero
        title="Contact"
        subtitle="We would love to hear from you. Details below are placeholders."
      />

      <section className="mx-auto grid max-w-7xl gap-12 px-5 py-16 md:grid-cols-2 md:px-8 md:py-20">
        <div>
          <h2 className="font-display text-3xl text-forest">Parish office</h2>
          <div className="section-rule" />
          <address className="mt-6 not-italic text-ink-soft leading-relaxed">
            <strong className="text-forest">{parish.name}</strong>
            <br />
            {parish.address.line1}
            <br />
            {parish.address.line2}
            <br />
            {parish.address.country}
          </address>
          <dl className="mt-8 space-y-4 text-ink-soft">
            <div>
              <dt className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                Phone
              </dt>
              <dd className="mt-1">
                <a className="hover:text-forest" href={`tel:${parish.phone}`}>
                  {parish.phone}
                </a>
              </dd>
            </div>
            <div>
              <dt className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                Email
              </dt>
              <dd className="mt-1">
                <a
                  className="hover:text-forest"
                  href={`mailto:${parish.email}`}
                >
                  {parish.email}
                </a>
              </dd>
            </div>
            <div>
              <dt className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                Office hours
              </dt>
              <dd className="mt-1">{parish.officeHours}</dd>
            </div>
            <div>
              <dt className="text-xs font-semibold uppercase tracking-[0.16em] text-gold-muted">
                Pastor
              </dt>
              <dd className="mt-1">{parish.pastor}</dd>
            </div>
          </dl>
        </div>

        <div className="border border-stone-mid bg-stone/40 p-6 md:p-8">
          <h2 className="font-display text-2xl text-forest">Send a message</h2>
          <p className="mt-2 text-sm text-ink-soft">
            Form is a visual stub — wire to your preferred form service or email
            endpoint later.
          </p>
          <form className="mt-6 space-y-4" action="#" method="post">
            <label className="block text-sm">
              <span className="font-medium text-forest">Name</span>
              <input
                type="text"
                name="name"
                className="mt-1.5 w-full border border-stone-deep bg-paper px-3 py-2.5 outline-none focus:border-forest"
                placeholder="Your name"
              />
            </label>
            <label className="block text-sm">
              <span className="font-medium text-forest">Email</span>
              <input
                type="email"
                name="email"
                className="mt-1.5 w-full border border-stone-deep bg-paper px-3 py-2.5 outline-none focus:border-forest"
                placeholder="you@example.com"
              />
            </label>
            <label className="block text-sm">
              <span className="font-medium text-forest">Message</span>
              <textarea
                name="message"
                rows={5}
                className="mt-1.5 w-full resize-y border border-stone-deep bg-paper px-3 py-2.5 outline-none focus:border-forest"
                placeholder="How can we help?"
              />
            </label>
            <button type="submit" className="btn-primary">
              Send message
            </button>
          </form>
        </div>
      </section>
    </>
  );
}
